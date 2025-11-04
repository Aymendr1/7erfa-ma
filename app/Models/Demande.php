<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Demande extends Model
{
    use HasFactory;

    protected $table = 'demandes';

    // Statuts conseillés (alignés avec ta DB)
    public const STATUS_NOUVELLE  = 'nouvelle';
    public const STATUS_EN_COURS  = 'en_cours';
    public const STATUS_TERMINEE  = 'terminee';
    public const STATUS_ANNULEE   = 'annulee';

    /**
     * Colonnes modifiables (alignées avec ta table actuelle).
     * ⚠️ 'service_id' retiré car la colonne n'existe pas dans la table.
     */
    protected $fillable = [
        'user_id',       // client (users.id)
        'artisan_id',    // artisan (users.id)
        'service',       // nom/titre du service (string)
        'description',   // détail de la demande
        'status',        // 'nouvelle' | 'en_cours' | 'terminee' | 'annulee'
        // 'service_id',  // <- supprimé (pas de colonne)
        // facultatifs si présents dans ta table:
        'etat',
        'is_completed',
    ];

    protected $casts = [
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
        'is_completed' => 'boolean',
    ];

    // Pour pouvoir utiliser directement $demande->service_title et $demande->status_label en Blade
    protected $appends = ['service_title', 'status_label'];

    /* -----------------------------------------------------------------
     |  Relations
     | -----------------------------------------------------------------*/

    /**
     * Relation vers Service SI une colonne service_id existe.
     * S’il n’y a pas de FK, la relation restera simplement null.
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /** Client (utilisateur) qui a créé la demande */
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Artisan (utilisateur artisan) visé par la demande (users.id) */
    public function artisan()
    {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    /** Alias conservé si certaines vues appellent encore serviceRef() */
    public function serviceRef()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /* -----------------------------------------------------------------
     |  Accessors
     | -----------------------------------------------------------------*/

    /** Libellé humain du statut (ex: "En cours") */
    public function getStatusLabelAttribute(): string
    {
        // 1) Statut via status
        $raw = $this->attributes['status'] ?? null;
        if ($raw) {
            return match ($raw) {
                self::STATUS_NOUVELLE  => 'Nouvelle',
                self::STATUS_EN_COURS  => 'En cours',
                self::STATUS_TERMINEE  => 'Terminée',
                self::STATUS_ANNULEE   => 'Annulée',
                default                => ucfirst((string) $raw),
            };
        }

        // 2) Statut via etat (ex: "en cours")
        $etat = $this->attributes['etat'] ?? null;
        if ($etat) {
            $etat = strtolower($etat);
            return match ($etat) {
                'nouvelle'  => 'Nouvelle',
                'en cours'  => 'En cours',
                'terminee'  => 'Terminée',
                'annulee'   => 'Annulée',
                default     => ucfirst((string) $etat),
            };
        }

        // 3) Statut via is_completed (bool)
        if (array_key_exists('is_completed', $this->attributes)) {
            return $this->is_completed ? 'Terminée' : 'En cours';
        }

        return '—';
    }

    /**
     * Titre de service “robuste” : essaie la relation (service_id),
     * sinon retombe sur la colonne string `service`.
     */
    public function getServiceTitleAttribute(): string
    {
        // Relation service()->titre ou ->title si chargée
        if ($this->relationLoaded('service') && $this->service) {
            return $this->service->titre
                ?? $this->service->title
                ?? (string) ($this->attributes['service'] ?? '');
        }

        // Si la relation n'est pas chargée, essaie de façon "paresseuse" seulement si la colonne existe
        if (Schema::hasColumn('demandes', 'service_id') && !empty($this->attributes['service_id'])) {
            $s = $this->service()->first(['titre', 'title']);
            if ($s) {
                return $s->titre ?? $s->title ?? (string) ($this->attributes['service'] ?? '');
            }
        }

        // Fallback: colonne string
        return (string) ($this->attributes['service'] ?? '');
    }

    /* -----------------------------------------------------------------
     |  Scopes utiles
     | -----------------------------------------------------------------*/

    /** Filtrer par artisan (si `artisan_id` existe) */
    public function scopeForArtisan($query, int $artisanId)
    {
        if (Schema::hasColumn($this->getTable(), 'artisan_id')) {
            $query->where('artisan_id', $artisanId);
        }
        return $query;
    }

    /** Filtrer par statut (helper générique) si `status` existe */
    public function scopeStatus($query, string $status)
    {
        if (Schema::hasColumn($this->getTable(), 'status')) {
            $query->where('status', $status);
        }
        return $query;
    }

    /** Nouvelles */
    public function scopeNew($query)
    {
        return $this->scopeStatus($query, self::STATUS_NOUVELLE);
    }

    /** En cours */
    public function scopeInProgress($query)
    {
        return $this->scopeStatus($query, self::STATUS_EN_COURS);
    }

    /** Terminées */
    public function scopeDone($query)
    {
        return $this->scopeStatus($query, self::STATUS_TERMINEE);
    }

    /** Les plus récentes en premier */
    public function scopeRecent($query)
    {
        return $query->orderByDesc('created_at');
    }

    /** Agrégat mensuel (counts par mois pour une année donnée) */
    public function scopeMonthlyCounts($query, int $year)
    {
        return $query->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
                     ->whereYear('created_at', $year)
                     ->groupBy('month')
                     ->orderBy('month');
    }
}
