<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Trip class removed; logic moved to Trek class above.
class Trek extends Model
{
    public function locations()
    {
        return $this->belongsToMany(\App\Models\Location::class, 'trek_location', 'trek_id', 'location_id');
    }
}
