<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title',
        'caption',
        'image_path',
        'link_url',
        'order',
        'is_active',
    ];

    protected $casts = [
        'image_path' => 'string',
    ];

    public function getImagePathAttribute($value)
    {
        return basename($value);
    }

    public static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            $disk = 'sliders';
            $file = basename($model->image_path);
            $diskRoot = \Storage::disk($disk)->path('');
            \Log::debug("Slider saving: disk=$disk, diskRoot=$diskRoot, file=$file, image_path={$model->image_path}");
            if ($file && !\Storage::disk($disk)->exists($file)) {
                \Log::error("Slider image not found on disk: $file (diskRoot: $diskRoot)");
            } else {
                \Log::debug("Slider image found on disk: $file (diskRoot: $diskRoot)");
            }
        });
    }
}
