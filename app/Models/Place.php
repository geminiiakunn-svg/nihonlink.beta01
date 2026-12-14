<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Place extends Model
{
    public function reviews(): HasMany
    {
        return $this->hasMany(PlaceReview::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(PlaceLike::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $fillable = [
        'name',
        'category',
        'description',
        'latitude',
        'longitude',
        'image',
        'user_id',
        'status',
    ];
    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return 'https://placehold.co/600x400?text=No+Image';
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        return '/storage/' . ltrim($this->image, '/');
    }
}
