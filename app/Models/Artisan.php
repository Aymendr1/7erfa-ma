<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;   // ← add

class Artisan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'description',
        'ville',
        'image',
        'services_proposes',
        'perimetre',
        'company_name',
        'price_min',
        'price_max',
        'address',
    ];

    protected $casts = [
        'services_proposes' => 'array',
        'perimetre'         => 'array',
        'price_min'         => 'integer',
        'price_max'         => 'integer',
    ];

    // Optional: expose "is_recommended" on the model/JSON
    protected $appends = ['is_recommended'];   // ← add

    public function getCategorieAttribute()
    {
        return $this->attributes['category'] ?? null;
    }
    public function setCategorieAttribute($value)
    {
        $this->attributes['category'] = $value;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'artisan_id');
    }

    public function avis()
    {
        return $this->hasMany(\App\Models\Avis::class, 'user_artisan_id', 'user_id'); // ✅
    }

    public function getRatingAttribute()
    {
        return round((float) $this->avis()->avg('note'), 1);
    }

    /* ===================== RECOMMENDED ===================== */

    /** Premium subscription that is still active */
    public function scopePremiumActive(Builder $q): Builder
    {
        return $q->whereHas('user', function ($u) {
            $u->where('plan', 'premium')
              ->where(function ($w) {
                  $w->whereNull('plan_expires_at')
                    ->orWhere('plan_expires_at', '>', now());
              });
        });
    }

    /**
     * Recommended = Premium & rating >= threshold.
     * Uses a subquery to filter by the average note.
     */
    public function scopeRecommended(Builder $q, float $min = 4.0): Builder
    {
        return $q->premiumActive()
                 // compute avg rating from avis.note (relation uses user_id ↔ user_artisan_id)
                 ->withAvg('avis as avis_avg_note', 'note')
                 ->having('avis_avg_note', '>=', $min)
                 ->orderByDesc('avis_avg_note');
    }

    /** Convenient flag for blade: $artisan->is_recommended */
    public function getIsRecommendedAttribute(): bool
    {
        $min = (float) config('plans.recommended_min_rating', 4.0);
        $u   = $this->user;

        $premiumActive = $u
            && $u->subscription_plan === 'premium'
            && (is_null($u->subscription_expires_at) || $u->subscription_expires_at->isFuture());

        // use loaded relation if present; else DB avg
        $avg = $this->relationLoaded('avis')
            ? (float) $this->avis->avg('note')
            : (float) $this->avis()->avg('note');

        return $premiumActive && $avg>=$min;
}
}