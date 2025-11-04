<?php

// app/Models/AvisVote.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AvisVote extends Model
{
    protected $fillable = ['avis_id','user_id','vote'];
}