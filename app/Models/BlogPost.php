<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class BlogPost extends Model
{
    protected $table = 'blog_posts';

    protected $fillable = [
        'titre',
        'contenu',
        'date_publication',
        'user_admin_id',
        'image_path',
        'category',
    ];

    protected $casts = [
        'date_publication' => 'date',
    ];

    // Publié = date_publication <= aujourd'hui
    public function scopePublished(Builder $q): Builder
    {
        return $q->whereDate('date_publication', '<=', now()->toDateString());
    }

    public function admin()   { return $this->belongsTo(User::class, 'user_admin_id'); }
    public function likes()   { return $this->hasMany(BlogLike::class); }
    public function comments(){ return $this->hasMany(BlogComment::class)->latest();}

    public function tags() {
    return $this->belongsToMany(Tag::class, 'blog_post_tag');
}
}