<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Relations\HasMany; // ➕
use App\Models\ChatMessage;                           // ➕
use App\Models\Mission;                               // ➕ (missions)

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** === Roles (avoid typos) === */
    public const ROLE_ADMIN   = 'admin';
    public const ROLE_ARTISAN = 'artisan';
    public const ROLE_CLIENT  = 'client';

    /** === Mass assignment === */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'role',
        'badge_verifie',
        'zone_intervention',

        // ➕ préférences de notification
        'notify_email',
        'notify_sms',
        'notify_whatsapp',

        // ➕ social login (ajoutés)
        'google_id',
        'facebook_id',
        'provider',
        'provider_id',
        'avatar',
        'photo',

        'plan',               // 'free' | 'pro' | 'premium' (or null)
    'plan_expires_at',    // nullable datetime
    ];

    /** === Hidden === */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** === Casts === */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'badge_verifie'     => 'boolean',

        // ➕ cast booleans pour les 3 colonnes
        'notify_email'      => 'boolean',
        'notify_sms'        => 'boolean',
        'notify_whatsapp'   => 'boolean',

        'plan_expires_at' => 'datetime',
    ];

    /** === Appended virtual attributes (optional) === */
    protected $appends = [
        'name',               // you can call $user->name
        'profile_photo_url',  // fallback avatar url
        'telephone_e164',     // normalized phone for tel:/WhatsApp
        // (not appending whatsapp_number to avoid clutter; access via $user->whatsapp_number if needed)
    ];

    /* -----------------------------------------------------------------
     | Accessors
     |-----------------------------------------------------------------*/

    /** Unified name accessor so $user->name works */
    public function getNameAttribute(): string
    {
        $full = trim(($this->prenom ?? '') . ' ' . ($this->nom ?? ''));
        if ($full !== '') {
            return $full;
        }

        return $this->email ? explode('@', $this->email)[0] : 'Utilisateur';
    }

    /** Gravatar/placeholder fallback */
    public function getProfilePhotoUrlAttribute(): string
    {
        $email = strtolower(trim($this->email ?? ''));
        $hash  = md5($email);
        return "https://www.gravatar.com/avatar/{$hash}?s=96&d=identicon";
    }

    /** Auto-hash password when setting (unless it already looks hashed) */
    public function setPasswordAttribute($value): void
    {
        if (!$value) {
            $this->attributes['password'] = $value;
            return;
        }

        $this->attributes['password'] = str_starts_with((string) $value, '$2y$')
            ? $value
            : Hash::make($value);
    }

    /**
     * Normalized phone in E.164 (e.g. +2126XXXXXXXX) for Morocco and similar inputs.
     * Accepts DB values like: 06XXXXXXXX, +2126XXXXXXXX, 2126XXXXXXXX, "00 212 6 ...", etc.
     */
    public function getTelephoneE164Attribute(): ?string
    {
        return $this->normalizeTelephoneToE164($this->telephone);
    }

    /**
     * WhatsApp number form (digits only, no '+'), derived from telephone_e164.
     * Handy for wa.me links. Example: 2126XXXXXXXX
     */
    public function getWhatsappNumberAttribute(): ?string
    {
        $e164 = $this->telephone_e164;
        return $e164 ? ltrim($e164, '+') : null;
    }

    /**
     * Internal normalizer to E.164. You can adapt country logic if you support more than MA.
     */
    protected function normalizeTelephoneToE164(?string $raw): ?string
    {
        if (!$raw) return null;

        // Keep digits only
        $d = preg_replace('/\D+/', '', $raw ?? '');
        if ($d === '') return null;

        // Strip "00" prefix if present (international dial prefix)
        if (str_starts_with($d, '00')) {
            $d = substr($d, 2); // e.g. 00212... -> 212...
        }

        // If already starts with country code 212 (Morocco), keep as is
        if (str_starts_with($d, '212')) {
            // ok
        }
        // If starts with local 0, convert to 212 + local part
        elseif (str_starts_with($d, '0')) {
            $d = '212' . substr($d, 1);
        }
        // If looks like a bare 9-digit local number (e.g. 6XXXXXXXX or 5XXXXXXXX), prefix 212
        elseif (strlen($d) === 9) {
            $d = '212' . $d;
        }

        return '+' . $d;
    }

    /* -----------------------------------------------------------------
     | Scopes (for dashboard counts & filters)
     |-----------------------------------------------------------------*/

    public function scopeAdmins($q)
    {
        return $q->where('role', self::ROLE_ADMIN);
    }

    public function scopeArtisans($q)
    {
        return $q->where('role', self::ROLE_ARTISAN);
    }

    public function scopeClients($q)
    {
        return $q->where('role', self::ROLE_CLIENT);
    }

    /** Verified = badge_verifie = true */
    public function scopeVerified($q)
    {
        return $q->where('badge_verifie', true);
    }

    /** Has at least one related service */
    public function scopeHasServices($q)
    {
        return $q->whereHas('services');
    }

    /**
     * Active artisans = role artisan + verified + at least one service
     * Usage: User::activeArtisans()->count();
     */
    public function scopeActiveArtisans($q)
    {
        return $q->artisans()->verified()->hasServices();
    }

    /**
     * ➕ NEW: sélection pratique pour les <select> clients
     * Crée un alias virtuel "name" (prenom + nom ou email) et trie dessus.
     * Évite toute dépendance à une colonne "name" inexistante.
     *
     * Usage:
     *   $clients = User::clientsSelectForForm()->get(); // id, name
     */
    public function scopeClientsSelectForForm($q)
    {
        return $q->where('role', self::ROLE_CLIENT)
            ->selectRaw("
                id,
                COALESCE(
                    NULLIF(CONCAT_WS(' ', prenom, nom), ''),
                    email
                ) AS name
            ")
            ->orderBy('name', 'asc');
    }

    /* -----------------------------------------------------------------
     | Relationships
     |-----------------------------------------------------------------*/

    public function reservationsClient()
    {
        return $this->hasMany(Reservation::class, 'user_client_id');
    }

    public function reservationsArtisan()
    {
        return $this->hasMany(Reservation::class, 'user_artisan_id');
    }

    public function avisClient()
    {
        return $this->hasMany(Avis::class, 'user_client_id');
    }

    public function avisArtisan()
    {
        return $this->hasMany(Avis::class, 'user_artisan_id');
    }

    public function getRatingAttribute()
    {
        return round($this->avisArtisan()->avg('note'), 1);
    }

    public function likesClient()
    {
        return $this->hasMany(Like::class, 'user_client_id');
    }

    public function likesArtisan()
    {
        return $this->hasMany(Like::class, 'user_artisan_id');
    }

    public function artisanProfile()
    {
        return $this->hasOne(Artisan::class);
    }

    public function services()
{
    return $this->hasManyThrough(
        \App\Models\Service::class,   // final
        \App\Models\Artisan::class,   // through
        'user_id',                    // Artisan.user_id
        'artisan_id',                 // Service.artisan_id
        'id',                         // User.id
        'id'                          // Artisan.id
    );
}


    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class, 'user_admin_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function chatbotMessages()
    {
        return $this->hasMany(ChatbotMessage::class);
    }

    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

    /* ========= 🔽 AJOUTS LIÉS AU CHAT SEULEMENT 🔽 ========= */

    /** Messages envoyés par cet utilisateur. */
    public function chatMessagesSent(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'sender_id');
    }

    /** Messages reçus par cet utilisateur. */
    public function chatMessagesReceived(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'receiver_id');
    }

    /* ========= 🔽 AJOUTS MISSIONS (artisan / client) 🔽 ========= */

    /** Missions où l'utilisateur est le client. */
    public function missionsAsClient(): HasMany
    {
        return $this->hasMany(Mission::class, 'client_id');
    }

    /** Missions où l'utilisateur est l'artisan. */
    public function missionsAsArtisan(): HasMany
    {
        return $this->hasMany(Mission::class, 'artisan_id');
    }


    // ---- helpers ----
// helpers
// app/Models/User.php

public function planActive(): bool
{
    if (!$this->plan) return false;
    if (!$this->plan_expires_at) return true;
    return $this->plan_expires_at->isFuture();
}

public function serviceQuota(): ?int
{
    if (in_array($this->plan, ['pro','premium'], true) && $this->planActive()) {
        return null; // unlimited
    }
    return 3; // free or expired plan
}

// Active & paid (not 'free')
public function hasActivePaidPlan(): bool
{
    return in_array($this->plan, ['pro','premium'], true) && $this->planActive();
}

// Pending transfers relation (handy check)
public function pendingTransfers()
{
    return $this->hasMany(\App\Models\BankTransfer::class, 'user_id')
                ->where('status', 'pending');
}



    /* ========= 🔼 FIN DES AJOUTS 🔼 ========= */
}