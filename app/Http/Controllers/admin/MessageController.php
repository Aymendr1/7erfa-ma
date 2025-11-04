<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage; // Eloquent model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /** Détermine la table et le mapping colonnes en fonction du schéma actuel. */
    private function resolveMapping(): array
    {
        // Table cible (fallback si contact_messages n'existe pas)
        $table = Schema::hasTable('contact_messages') ? 'contact_messages' : 'messages';

        // Colonnes (détection souple)
        $nameCol  = Schema::hasColumn($table, 'nom')          ? 'nom'
                  : (Schema::hasColumn($table, 'sender_name') ? 'sender_name' : 'name');

        $emailCol = Schema::hasColumn($table, 'email') ? 'email' : 'email'; // même nom sur les 2 schémas

        $bodyCol  = Schema::hasColumn($table, 'message') ? 'message'
                  : (Schema::hasColumn($table, 'content') ? 'content' : 'message');

        $phoneCol = Schema::hasColumn($table, 'telephone') ? 'telephone'
                  : (Schema::hasColumn($table, 'phone')     ? 'phone'     : null);

        // Flags de lecture (peuvent ne pas exister)
        $isReadCol = Schema::hasColumn($table, 'is_read') ? 'is_read' : null;
        $readAtCol = Schema::hasColumn($table, 'read_at') ? 'read_at' : null;

        return compact('table', 'nameCol', 'emailCol', 'bodyCol', 'phoneCol', 'isReadCol', 'readAtCol');
    }

    /**
     * Liste + recherche + filtre lu/non-lu.
     */
    public function index(Request $request)
    {
        extract($this->resolveMapping()); // $table, $nameCol, $emailCol, $bodyCol, $phoneCol, $isReadCol, $readAtCol

        $q    = trim((string) $request->get('q', ''));
        $only = $request->get('only'); // 'read' | 'unread' | null

        // IMPORTANT: forcer la table choisie avec ->from($table)
        $messages = ContactMessage::query()->from($table)
            // Filtre lu / non-lu selon colonnes existantes
            ->when($only === 'read' && ($isReadCol || $readAtCol), function ($qb) use ($isReadCol, $readAtCol) {
                if ($isReadCol)   $qb->where($isReadCol, 1);
                elseif ($readAtCol) $qb->whereNotNull($readAtCol);
            })
            ->when($only === 'unread' && ($isReadCol || $readAtCol), function ($qb) use ($isReadCol, $readAtCol) {
                if ($isReadCol)   $qb->where($isReadCol, 0);
                elseif ($readAtCol) $qb->whereNull($readAtCol);
            })
            // Recherche souple sur nom/email/message|content + id numérique
            ->when($q !== '', function ($qb) use ($q, $nameCol, $emailCol, $bodyCol) {
                $qb->where(function ($w) use ($q, $nameCol, $emailCol, $bodyCol) {
                    $w->where($nameCol,  'like', "%{$q}%")
                      ->orWhere($emailCol, 'like', "%{$q}%")
                      ->orWhere($bodyCol,  'like', "%{$q}%");
                    if (is_numeric($q)) {
                        $w->orWhere('id', (int) $q);
                    }
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages'   => $messages,
            'q'          => $q,
            'only'       => $only,

            // mapping pour la blade
            'nameCol'    => $nameCol,
            'emailCol'   => $emailCol,
            'phoneCol'   => $phoneCol,
            'subjectCol' => null,
            'bodyCol'    => $bodyCol,
            'isReadCol'  => $isReadCol,
            'readAtCol'  => $readAtCol,
        ]);
    }

    /**
     * Détail d’un message (+ marquage auto comme lu si colonnes dispo).
     */
    public function show($id)
    {
        extract($this->resolveMapping());

        // On lit via Query Builder pour respecter la table choisie
        $msg = DB::table($table)->where('id', $id)->first();
        abort_unless($msg, 404);

        // Marquer lu si possible
        $dirty = false;
        $updates = [];
        if ($isReadCol && ((int) ($msg->{$isReadCol} ?? 0)) !== 1) {
            $updates[$isReadCol] = 1;
            $dirty = true;
        }
        if ($readAtCol && is_null($msg->{$readAtCol} ?? null)) {
            $updates[$readAtCol] = now();
            $dirty = true;
        }
        if ($dirty) {
            DB::table($table)->where('id', $id)->update($updates);
            // recharger
            $msg = DB::table($table)->where('id', $id)->first();
        }

        return view('admin.messages.show', [
            'msg'        => $msg,
            'nameCol'    => $nameCol,
            'emailCol'   => $emailCol,
            'phoneCol'   => $phoneCol,
            'subjectCol' => null,
            'bodyCol'    => $bodyCol,
            'isReadCol'  => $isReadCol,
            'readAtCol'  => $readAtCol,
        ]);
    }

    /**
     * Toggle lu/non-lu (ajuste is_read/read_at si présents).
     */
    public function toggleRead($id)
    {
        extract($this->resolveMapping());

        if (!$isReadCol && !$readAtCol) {
            return back()->with('error', "Impossible : aucune colonne 'is_read' ni 'read_at' sur la table {$table}.");
        }

        $row = DB::table($table)->where('id', $id)->first();
        abort_unless($row, 404);

        // état actuel
        $isRead = false;
        if ($isReadCol)     $isRead = (int)($row->{$isReadCol}) === 1;
        elseif ($readAtCol) $isRead = !is_null($row->{$readAtCol});

        // Inverser
        $updates = [];
        if ($isRead) {
            if ($isReadCol) $updates[$isReadCol] = 0;
            if ($readAtCol) $updates[$readAtCol] = null;
            DB::table($table)->where('id', $id)->update($updates);
            return back()->with('success', 'Message marqué comme non lu.');
        } else {
            if ($isReadCol) $updates[$isReadCol] = 1;
            if ($readAtCol) $updates[$readAtCol] = now();
            DB::table($table)->where('id', $id)->update($updates);
            return back()->with('success', 'Message marqué comme lu.');
        }
    }

    /** Suppression. */
    public function destroy($id)
    {
        extract($this->resolveMapping());
        DB::table($table)->where('id', $id)->delete();
        return back()->with('success', 'Message supprimé.');
}
}