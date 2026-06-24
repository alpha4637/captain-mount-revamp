<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trek extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'featured_image',
        'gallery',
        'price',
        'difficulty_level',
        'duration_days',
        'max_participants',
        'seo_title',
        'seo_description',
        'status',
        'youtube_iframes',
        'trek_distance',
        'max_altitude',
        'region',
    ];

    protected $casts = [
        'gallery' => 'array',
        'youtube_iframes' => 'array',
    ];

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'trek_location', 'trek_id', 'location_id');
    }
}
