<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_client_id',
        'user_artisan_id',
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
