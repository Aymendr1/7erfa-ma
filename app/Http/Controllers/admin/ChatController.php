<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Events\ChatMessageSent;
use App\Events\ChatMessageUpdated;   // ➕
use App\Events\ChatMessageDeleted;   // ➕
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // ➕ (pour supprimer le fichier attaché si besoin)

class ChatController extends Controller
{
    /**
     * Liste des artisans + éventuel thread actif.
     */
    public function index(Request $request)
    {
        $admin = Auth::user();

        // Liste des artisans (tous les users avec role artisan)
        $artisans = User::where('role', 'artisan')->get();

        // Artisan sélectionné ? (query ?artisan=ID)
        $activeArtisan = null;
        $messages = collect();

        if ($request->has('artisan')) {
            $activeArtisan = User::find($request->artisan);

            if ($activeArtisan) {
                $messages = ChatMessage::where(function ($q) use ($activeArtisan, $admin) {
                        $q->where('sender_id', $admin->id)->where('receiver_id', $activeArtisan->id);
                    })->orWhere(function ($q) use ($activeArtisan, $admin) {
                        $q->where('sender_id', $activeArtisan->id)->where('receiver_id', $admin->id);
                    })
                    ->orderBy('created_at', 'asc')
                    ->get();

                // ✅ marquer "distribué" et "lu" pour les messages entrants (artisan → admin)
                ChatMessage::where('receiver_id', $admin->id)
                    ->where('sender_id', $activeArtisan->id)
                    ->whereNull('delivered_at')
                    ->update(['delivered_at' => now()]);

                ChatMessage::where('receiver_id', $admin->id)
                    ->where('sender_id', $activeArtisan->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }
        }

        return view('admin.chat.index', compact('artisans', 'activeArtisan', 'messages'));
    }

    /**
     * Thread direct (ex: /admin/chat/thread/{artisan})
     */
    public function thread(User $artisan)
    {
        $admin = Auth::user();

        $messages = ChatMessage::where(function ($q) use ($artisan, $admin) {
                $q->where('sender_id', $admin->id)->where('receiver_id', $artisan->id);
            })->orWhere(function ($q) use ($artisan, $admin) {
                $q->where('sender_id', $artisan->id)->where('receiver_id', $admin->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // ✅ delivered + read sur ouverture du thread
        ChatMessage::where('receiver_id', $admin->id)
            ->where('sender_id', $artisan->id)
            ->whereNull('delivered_at')
            ->update(['delivered_at' => now()]);

        ChatMessage::where('receiver_id', $admin->id)
            ->where('sender_id', $artisan->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('admin.chat.thread', compact('artisan', 'messages'));
    }

    /**
     * Envoi d’un message (supporte texte et/ou pièce jointe).
     */
    public function send(Request $request)
    {
        // ---- Validation souple : texte OU fichier (au moins un) ----
        $maxMb = (int) env('CHAT_UPLOAD_MAX_MB', 50); // défaut 50 MiB
        $maxKb = $maxMb * 1024;                       // "max" attend des Ko

        // Extensions autorisées
        $allowedExt = [
            'jpg','jpeg','png','webp','gif','pdf',
            'doc','docx','xls','xlsx','ppt','pptx',
            'zip','rar','7z',
        ];

        // MIMEs courants + octet-stream (certains navigateurs)
        $allowedMimeFamilies = [
            'image/jpeg','image/png','image/webp','image/gif',
            'application/pdf',
            'application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint','application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip','application/x-rar-compressed','application/x-7z-compressed',
            'application/octet-stream',
        ];

        $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'content'     => ['nullable', 'string', 'max:1000'],
            'file'        => [
                'nullable', 'file',
                'mimes:'.implode(',', $allowedExt),
                'mimetypes:'.implode(',', $allowedMimeFamilies),
                "max:$maxKb",
            ],
        ]);

        $content = trim((string) $request->input('content', ''));
        $hasFile = $request->hasFile('file') && $request->file('file')->isValid();

        if ($content === '' && !$hasFile) {
            return response()->json(['message' => 'Veuillez saisir un message ou joindre un fichier.'], 422);
        }
        // ------------------------------------------------------------

        // Métadonnées fichier si présent
        $filePath = $fileName = $fileType = null;
        $fileSize = null;

        if ($hasFile) {
            $f = $request->file('file');
            // Stockage dans storage/app/public/chat (penser à: php artisan storage:link)
            $stored  = $f->store('chat', 'public');

            $filePath = $stored;
            $fileName = $f->getClientOriginalName();

            // Tentative de détection MIME plus fiable
            $guessed  = $f->getMimeType();
            if (!$guessed || $guessed === 'application/octet-stream') {
                try {
                    $guessed = \Illuminate\Support\Facades\File::mimeType($f->getPathname()) ?: $guessed;
                } catch (\Throwable $e) { /* noop */ }
            }
            $fileType = $guessed ?: $f->getClientMimeType();

            $fileSize = $f->getSize();
        }

        $message = ChatMessage::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => (int) $request->receiver_id,
            'content'     => $content, // peut être vide si fichier seul

            // ✅ champs pièces jointes
            'file_path'   => $filePath,
            'file_name'   => $fileName,
            'file_type'   => $fileType,
            'file_size'   => $fileSize,
        ]);

        // 🔥 Diffusion temps réel
        broadcast(new ChatMessageSent($message))->toOthers();

        // ✅ payload front-friendly, inchangé + infos fichier
        return response()->json([
            'message' => [
                'id'           => $message->id,
                'sender_id'    => $message->sender_id,
                'receiver_id'  => $message->receiver_id,
                'content'      => $message->content,
                'created_at'   => $message->created_at->toISOString(),
                'delivered_at' => $message->delivered_at ? $message->delivered_at->toISOString() : null,
                'read_at'      => $message->read_at ? $message->read_at->toISOString() : null,

                // ✅ ajout pour affichage de la pièce jointe
                'file_url'     => $message->file_path ? asset('storage/'.$message->file_path) : null,
                'file_name'    => $message->file_name,
                'file_type'    => $message->file_type,
                'file_size'    => $message->file_size,
            ],
        ], 201);
    }

    /* ============================================================
     | ➕ AJOUTS LIÉS AU PROBLÈME : éditer & supprimer un message
     |============================================================ */

    /**
     * Modifier le contenu d’un message (seulement si je suis l’expéditeur).
     * PATCH/PUT: /admin/chat/messages/{message}
     */
    public function update(Request $request, ChatMessage $message)
    {
        abort_if($message->sender_id !== Auth::id(), 403);

        $data = $request->validate([
            'content' => ['required','string','max:1000'],
        ]);

        $message->update(['content' => trim($data['content'])]);

        // Diffusion temps réel
        broadcast(new ChatMessageUpdated($message))->toOthers();

        return response()->json([
            'message' => [
                'id'         => $message->id,
                'content'    => $message->content,
                'updated_at' => optional($message->updated_at)->toISOString(),
            ],
        ]);
    }

    /**
     * Supprimer un message (seulement si je suis l’expéditeur).
     * DELETE: /admin/chat/messages/{message}
     */
    public function destroy(ChatMessage $message)
    {
        abort_if($message->sender_id !== Auth::id(), 403);

        // Supprimer le fichier joint s'il existe
        if ($message->file_path) {
            try { Storage::disk('public')->delete($message->file_path); } catch (\Throwable $e) {}
        }

        // Conserver l'instance pour l'event puis delete
        $messageClone = $message->replicate();
        $message->delete();

        // Diffusion temps réel
        broadcast(new ChatMessageDeleted($messageClone))->toOthers();

        return response()->json(['ok' => true, 'id' => (int) $messageClone->id]);
}
}