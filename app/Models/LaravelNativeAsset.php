<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaravelNativeAsset extends Model
{
    protected $fillable = [
        'original_path',
        'hero_path',
        'hero_small_path',
        'card_path',
        'contain_path',
        'thumbnail_path',
        'fallback_path',
        'placeholder_data_uri',
        'original_width',
        'original_height',
        'original_mime',
        'driver',
        'is_grayscale',
    ];

    protected function casts(): array
    {
        return [
            'is_grayscale' => 'boolean',
        ];
    }
}
