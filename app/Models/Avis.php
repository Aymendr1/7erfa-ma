<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_client_id',
        'user_artisan_id',
        'service_id',
        'note',
        'commentaire',
        'photos',
        'date',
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
    return $this->belongsTo(Artisan::class, 'user_artisan_id', 'user_id');
}

    public function service()
{
    return $this->belongsTo(Service::class);
}
public function user()
{
    return $this->belongsTo(User::class, 'user_client_id');
}

public function votes() { return $this->hasMany(\App\Models\AvisVote::class);}

}