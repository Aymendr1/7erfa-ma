<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = ['blog_post_id','user_id','parent_id','body'];
    public function post(){ return $this->belongsTo(BlogPost::class,'blog_post_id'); }
    public function user(){ return $this->belongsTo(User::class); }
    public function parent(){ return $this->belongsTo(self::class, 'parent_id'); }
public function children(){ return $this->hasMany(self::class, 'parent_id');}
}