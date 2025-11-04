<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Notifications\ContactMessageReceived; // ✅ notif utilisée ci-dessous
use Illuminate\Support\Facades\Log;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'user_client_id',   // client connecté (nullable si invité)
        'user_artisan_id',  // artisan propriétaire (users.id)
        'nom',
        'email',
        'telephone',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Client qui a envoyé le message
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_client_id');
    }

    /**
     * Artisan ciblé (propriétaire du service)
     */
    public function artisan()
    {
        return $this->belongsTo(User::class, 'user_artisan_id');
    }

    /**
     * Service concerné (optionnel)
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /* -----------------------------------------------------------------
     |  ✅ Notifications : à la création, on notifie les admins
     * -----------------------------------------------------------------*/
    protected static function booted(): void
    {
        static::created(function (ContactMessage $msg) {
            try {
                // envoie à tous les admins (adapte le filtre si besoin)
                $admins = User::where('role', 'admin')->get();

                foreach ($admins as $admin) {
                    // nécessite app/Notifications/ContactMessageReceived.php
                    $admin->notify(new ContactMessageReceived($msg));
                }
            } catch (\Throwable $e) {
                Log::error('ContactMessage notify failed: '.$e->getMessage());
            }
   });
}
}