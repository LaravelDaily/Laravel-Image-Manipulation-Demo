<?php

namespace App\Console\Commands;

use App\Models\LaravelNativeAsset;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Image\Image as LaravelImage;
use Illuminate\Support\Facades\Image;

#[Signature('images:regenerate-native {--id= : Only regenerate a specific asset ID}')]
#[Description('Rebuild every Laravel Native++ derivative from its stored original')]
class RegenerateLaravelNativeImages extends Command
{
    public function handle(): int
    {
        $assets = LaravelNativeAsset::query()
            ->when(
                $this->option('id'),
                fn (Builder $query, mixed $id): Builder => $query->whereKey($id),
            )
            ->get();

        foreach ($assets as $asset) {
            $source = Image::fromStorage($asset->original_path, 'public')
                ->orient()
                ->using($asset->driver)
                ->when(
                    $asset->is_grayscale,
                    fn (LaravelImage $image) => $image->grayscale(),
                )
                ->sharpen(8);

            [$originalWidth, $originalHeight] = $source->dimensions();

            $asset->update([
                'hero_path' => $source->cover(1600, 900)->toWebp()->quality(82)
                    ->storePubliclyAs(dirname($asset->hero_path), basename($asset->hero_path), 'public'),
                'hero_small_path' => $source->cover(800, 450)->toWebp()->quality(78)
                    ->storePubliclyAs(dirname($asset->hero_small_path), basename($asset->hero_small_path), 'public'),
                'card_path' => $source->cover(800, 600)->toWebp()->quality(80)
                    ->storePubliclyAs(dirname($asset->card_path), basename($asset->card_path), 'public'),
                'contain_path' => $source->contain(800, 600, '#f5f2ea')->toWebp()->quality(80)
                    ->storePubliclyAs(dirname($asset->contain_path), basename($asset->contain_path), 'public'),
                'thumbnail_path' => $source->cover(400, 400)->toWebp()->quality(75)
                    ->storePubliclyAs(dirname($asset->thumbnail_path), basename($asset->thumbnail_path), 'public'),
                'fallback_path' => $source->cover(1600, 900)->toJpeg()->quality(82)
                    ->storePubliclyAs(dirname($asset->fallback_path), basename($asset->fallback_path), 'public'),
                'placeholder_data_uri' => $source->scale(width: 32)->blur(12)->toWebp()->quality(30)->toDataUri(),
                'original_width' => $originalWidth,
                'original_height' => $originalHeight,
                'original_mime' => $source->mimeType(),
            ]);

            $this->line("Regenerated asset #{$asset->id}");
        }

        $this->components->info("Regenerated {$assets->count()} native image asset(s).");

        return self::SUCCESS;
    }
}
