<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'prix',
        'category_id',
        'artisan_id',   // pointe normalement vers artisans.id
        'image',
    ];

    /** Casts légers et sûrs */
    protected $casts = [
        'prix'       => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* --------------------------------
     | Relations
     |---------------------------------*/

    /** Catégorie du service */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * L’artisan qui propose le service (table artisans).
     * NB: le user (nom, téléphone, ville, …) est accessible via $service->artisan->user
     */
    public function artisan(): BelongsTo
    {
        return $this->belongsTo(Artisan::class, 'artisan_id');
    }

    /** Avis du service */
    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class, 'service_id', 'id');
    }

    /** Images additionnelles */
    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class);
    }

    /** Likes */
    public function likes(): HasMany
    {
        return $this->hasMany(\App\Models\ServiceLike::class);
    }

    public function isLikedBy(?\App\Models\User $user): bool
    {
        if (!$user) return false;
        return $this->likes->contains('user_id', $user->id);
    }

    /* --------------------------------
     | Helpers / Accessors utiles
     |---------------------------------*/

    /**
     * users.id du propriétaire du service.
     * - Cas normal : services.artisan_id -> artisans.id -> artisans.user_id
     * - Fallback legacy : services.artisan_id contient déjà un users.id
     */
    public function getArtisanUserIdAttribute(): ?int
    {
        // voie normale via la relation artisan -> user_id
        $fromRelation = optional($this->artisan)->user_id;
        if ($fromRelation) {
            return (int) $fromRelation;
        }

        // fallback legacy : artisan_id était déjà un users.id
        if (\App\Models\User::where('id', $this->artisan_id)->exists()) {
            return (int) $this->artisan_id;
        }

        return null;
    }

    /**
     * Ville affichée : préfère l’adresse directe de l’artisan,
     * sinon zone d’intervention du user lié.
     */
    public function getVilleAttribute(): ?string
    {
        $direct = optional($this->artisan)->ville;
        if (!empty($direct)) {
            return $direct;
        }
        return optional(optional($this->artisan)->user)->zone_intervention;
    }

    /** Téléphone du propriétaire, ou null si inconnu */
    public function getArtisanPhoneAttribute(): ?string
    {
        return optional(optional($this->artisan)->user)->telephone;
    }

    /**
     * URL utilisable pour l’image principale (si stockée sur disk "public").
     * Retourne null si aucune image définie.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) return null;

        // Si déjà une URL absolue ou commence par storage/ on renvoie tel quel / via asset
        if (preg_match('~^https?://~i', (string) $this->image)) {
            return (string) $this->image;
        }

        return asset('storage/'.ltrim((string) $this->image, '/'));
    }

    /**
     * Nombre total de photos (image principale + images de la galerie).
     * Fonctionne même si la relation "images" n'est pas préchargée.
     */
    public function getPhotoCountAttribute(): int
    {
        $main = !empty($this->image) ? 1 : 0;

        if ($this->relationLoaded('images')) {
            return $main + $this->images->count();
        }

        try {
            return $main + (int) $this->images()->count();
        } catch (\Throwable $e) {
            return $main; // fallback silencieux si table manquante/etc.
        }
    }
}
