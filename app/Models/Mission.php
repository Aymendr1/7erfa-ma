<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id', 'artisan_id', 'service_id', 'demande_id',
        'title', 'description',
        'status', 'priority',
        'scheduled_at', 'starts_at', 'due_at', 'completed_at',
        'city', 'address', 'lat', 'lng',
        'price_quote', 'price_final', 'currency',
        'meta',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'starts_at'    => 'datetime',
        'due_at'       => 'datetime',
        'completed_at' => 'datetime',
        'lat'          => 'decimal:7',
        'lng'          => 'decimal:7',
        'meta'         => 'array',
    ];

    // Statuts/priorités suggérés (réutilisables côté contrôleur/Blade)
    public const STATUSES  = ['pending','accepted','in_progress','paused','completed','cancelled'];
    public const PRIORITY  = ['low','normal','high','urgent'];

    /* ----------------- Relations ----------------- */

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function artisan()
    {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    // (Étape 2) on ajoutera tasks/files/comments plus tard
}