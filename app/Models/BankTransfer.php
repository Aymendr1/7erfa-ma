<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankTransfer extends Model
{
    protected $fillable = [
        'user_id','plan','period','amount','reference','status','paid_at','admin_id','proof_path','meta'
    ];
    protected $casts = [
        'paid_at' => 'datetime',
        'meta'    => 'array',
    ];
    public function user(){ return $this->belongsTo(User::class); }
    public function admin(){ return $this->belongsTo(User::class, 'admin_id'); }
}
