<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $appends = ['full_label'];

    public function treks()
    {
        return $this->belongsToMany(Trek::class, 'trek_location', 'location_id', 'trek_id');
    }
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function getFullLabelAttribute()
    {
        // Always return City, State, Country (with missing parts omitted, but always in order)
        $city = $this->name;
        $state = $this->parent ? $this->parent->name : null;
        $country = $this->parent && $this->parent->parent ? $this->parent->parent->name : null;
        $parts = array_filter([$city, $state, $country]);
        return implode(', ', $parts);
    }
}
