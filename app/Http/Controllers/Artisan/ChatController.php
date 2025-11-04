<?php

namespace App\Http\Controllers\Artisan;

use App\Events\ChatMessageSent;
use App\Events\ChatMessageUpdated;   // ➕ ajouté
use App\Events\ChatMessageDeleted;   // ➕ ajouté
use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // ➕ pour gérer la suppression d’un éventuel fichier joint

class ChatController extends Controller
{
    /**
     * Page principale de messagerie (affiche un thread avec un admin par défaut).
     * /artisan/messages[?admin=ID]
     */
    public function index()
    {
        $user = Auth::user();

        // 1) Liste des admins
        $admins = User::admins()->get(['id', 'prenom', 'nom', 'email']);
        if ($admins->isEmpty()) {
            $admins = User::where('id', 1)->get(['id', 'prenom', 'nom', 'email']);
        }

        // 2) Admin sélectionné
        $receiverId = request('admin', optional($admins->first())->id);
        $receiver   = User::findOrFail($receiverId);

        // 3) Charger le thread
        $messages = ChatMessage::where(function($q) use ($receiver, $user){
                $q->where('sender_id', $user->id)->where('receiver_id', $receiver->id);
            })->orWhere(function($q) use ($receiver, $user){
                $q->where('sender_id', $receiver->id)->where('receiver_id', $user->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // ✅ delivered pour les messages entrants
        ChatMessage::whereNull('delivered_at')
            ->where('receiver_id', $user->id)
            ->where('sender_id', $receiver->id)
            ->update(['delivered_at' => now()]);

        // ✅ read (simple : ouverture du thread)
        ChatMessage::whereNull('read_at')
            ->where('receiver_id', $user->id)
            ->where('sender_id', $receiver->id)
            ->update(['read_at' => now()]);

        // 5) Vue
        return view('artisan.chat.index', [
            'messages' => $messages,
            'receiver' => $receiver,
            'admins'   => $admins,
        ]);
    }

    /**
     * API JSON pour récupérer un thread (si besoin côté AJAX).
     * /artisan/messages/thread/{admin}
     */
    public function thread(User $admin)
    {
        $userId = Auth::id();

        $messages = ChatMessage::where(function($q) use ($userId, $admin){
                $q->where('sender_id', $userId)->where('receiver_id', $admin->id);
            })->orWhere(function($q) use ($userId, $admin){
                $q->where('sender_id', $admin->id)->where('receiver_id', $userId);
            })
            ->orderBy('created_at','asc')
            ->get();

        // ✅ delivered_at pour les messages entrants (admin → artisan)
        ChatMessage::where('receiver_id', $userId)
            ->where('sender_id', $admin->id)
            ->whereNull('delivered_at')
            ->update(['delivered_at' => now()]);

        // ✅ read_at (simple : à l’ouverture du thread)
        ChatMessage::where('receiver_id', $userId)
            ->where('sender_id', $admin->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    /**
     * Envoi d’un message (supporte texte et/ou pièce jointe).
     * Retourne immédiatement le message créé au format attendu par le JS.
     */
    public function send(Request $request)
    {
        // ---- Validation souple : texte OU fichier (au moins un) ----
        $maxMb = (int) env('CHAT_UPLOAD_MAX_MB', 50); // défaut 50 MiB
        $maxKb = $maxMb * 1024;                       // "max" attend des Ko

        // Extensions autorisées (pour 'mimes')
        $allowedExt = [
            'jpg','jpeg','png','webp','gif','pdf',
            'doc','docx','xls','xlsx','ppt','pptx',
            'zip','rar','7z',
        ];

        // Familles de MIME fréquentes + octet-stream (certains navigateurs)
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
            'receiver_id' => ['required','exists:users,id'],
            'content'     => ['nullable','string','max:5000'],
            'file'        => [
                'nullable','file',
                'mimes:'.implode(',', $allowedExt),
                'mimetypes:'.implode(',', $allowedMimeFamilies),
                "max:$maxKb",
            ],
        ]);

        // Au moins texte (non vide après trim) OU fichier présent et valide
        $content = trim((string) $request->input('content', ''));
        $hasFile = $request->hasFile('file') && $request->file('file')->isValid();

        if ($content === '' && !$hasFile) {
            return response()->json([
                'message' => 'Veuillez saisir un message ou joindre un fichier.'
            ], 422);
        }
        // ------------------------------------------------------------

        // Métadonnées fichier (si présent)
        $filePath = $fileName = $fileType = null;
        $fileSize = null;

        if ($hasFile) {
            $f = $request->file('file');

            // Stockage dans storage/app/public/chat  (→ php artisan storage:link)
            $stored  = $f->store('chat', 'public');

            $filePath = $stored;
            $fileName = $f->getClientOriginalName();

            // getClientMimeType peut renvoyer application/octet-stream — on tente un guess
            $guessed  = $f->getMimeType();
            if (!$guessed || $guessed === 'application/octet-stream') {
                try {
                    $guessed = \Illuminate\Support\Facades\File::mimeType($f->getPathname()) ?: $guessed;
                } catch (\Throwable $e) { /* ignore */ }
            }
            $fileType = $guessed ?: $f->getClientMimeType();

            $fileSize = $f->getSize();
        }

        $msg = ChatMessage::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => (int) $request->receiver_id,
            'content'     => $content, // peut être vide si envoi de fichier seul

            // ✅ champs pièces jointes
            'file_path'   => $filePath,
            'file_name'   => $fileName,
            'file_type'   => $fileType,
            'file_size'   => $fileSize,
        ]);

        // Diffuse au destinataire (temps réel)
        broadcast(new ChatMessageSent($msg))->toOthers();

        // Payload consommé par le front
        return response()->json([
            'message' => [
                'id'           => $msg->id,
                'sender_id'    => $msg->sender_id,
                'receiver_id'  => $msg->receiver_id,
                'content'      => $msg->content,
                'created_at'   => $msg->created_at->toISOString(),
                'delivered_at' => $msg->delivered_at ? $msg->delivered_at->toISOString() : null,
                'read_at'      => $msg->read_at ? $msg->read_at->toISOString() : null,

                // ✅ infos fichier pour affichage immédiat
                'file_url'     => $msg->file_path ? asset('storage/'.$msg->file_path) : null,
                'file_name'    => $msg->file_name,
                'file_type'    => $msg->file_type,
                'file_size'    => $msg->file_size,
            ],
        ], 201);
    }

    /**
     * ➕ Mise à jour d’un message (texte uniquement).
     * PATCH/PUT: /artisan/messages/{message}
     */
    public function update(Request $request, ChatMessage $message)
    {
        abort_if($message->sender_id !== Auth::id(), 403);

        $data = $request->validate([
            'content' => ['required','string','max:5000'],
        ]);

        $message->update(['content' => trim($data['content'])]);

        // Diffusion en temps réel
        broadcast(new ChatMessageUpdated($message))->toOthers();

        // ➜ JSON harmonisé (id, content, updated_at)
        return response()->json([
            'message' => [
                'id'         => $message->id,
                'content'    => $message->content,
                'updated_at' => optional($message->updated_at)->toISOString(),
            ],
        ]);
    }

    /**
     * ➕ Suppression d’un message.
     * DELETE: /artisan/messages/{message}
     */
    public function destroy(ChatMessage $message)
    {
        abort_if($message->sender_id !== Auth::id(), 403);

        // Supprimer un éventuel fichier joint
        if ($message->file_path) {
            try { Storage::disk('public')->delete($message->file_path); } catch (\Throwable $e) {}
        }

        // Cloner pour l’event puis supprimer
        $messageClone = $message->replicate();
        $message->delete();

        // Diffusion en temps réel
        broadcast(new ChatMessageDeleted($messageClone))->toOthers();

        // ➜ JSON harmonisé
        return response()->json(['ok' => true, 'id' => (int) $messageClone->id]);
}
}