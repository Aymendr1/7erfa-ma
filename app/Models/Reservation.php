<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_client_id',
        'user_artisan_id',
        'date',
        'heure',
        'statut',
        'description',
        'photos',
    ];

    protected $casts = [
        'photos' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_client_id');
    }

    public function artisan()
    {
        return $this->belongsTo(User::class, 'user_artisan_id');
    }
}
