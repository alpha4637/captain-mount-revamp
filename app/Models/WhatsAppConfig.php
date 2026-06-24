<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppConfig extends Model
{
    protected $fillable = [
        'trek_id',
        'phone_number',
        'default_message',
        'custom_message',
        'is_active',
        'is_navbar',
    ];

    public function trek()
    {
        return $this->belongsTo(Trek::class);
    }
}
