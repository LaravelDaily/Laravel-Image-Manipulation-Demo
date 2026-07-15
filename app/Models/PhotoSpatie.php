<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PhotoSpatie extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = ['id'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photos')
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection('gallery')
            ->useDisk('public')
            ->withResponsiveImages();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 400, 400)
            ->format('webp')
            ->quality(80)
            ->nonQueued();

        $this->addMediaConversion('medium')
            ->width(1200)
            ->format('webp')
            ->quality(80)
            ->performOnCollections('gallery')
            ->nonQueued();

        $this->addMediaConversion('blurred-placeholder')
            ->width(32)
            ->blur(20)
            ->format('webp')
            ->quality(50)
            ->performOnCollections('gallery')
            ->nonQueued();

        // If the designer changes these sizes: php artisan media-library:regenerate
    }
}
