<?php

namespace App\Http\Controllers;

use App\Models\LaravelNativeAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Image\Image;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PhotoLaravelPremiumController extends Controller
{
    public function index(): View
    {
        return view('demos.laravel-native-plus', [
            'assets' => LaravelNativeAsset::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:10240'],
            'driver' => ['required', Rule::in(['gd', 'imagick'])],
            'grayscale' => ['nullable', 'boolean'],
        ]);

        $driver = $request->string('driver')->toString();
        $originalPath = $request->file('photo')->store('laravel-native-plus/originals', 'public');
        $assetDirectory = 'laravel-native-plus/'.Str::beforeLast(basename($originalPath), '.');

        $source = $request->image('photo')
            ->orient()
            ->using($driver)
            ->when(
                $request->boolean('grayscale'),
                fn (Image $image) => $image->grayscale(),
            )
            ->sharpen(8);

        [$originalWidth, $originalHeight] = $source->dimensions();

        $heroPath = $source
            ->cover(1600, 900)
            ->toWebp()
            ->quality(82)
            ->storePubliclyAs($assetDirectory, 'hero.webp', 'public');

        $heroSmallPath = $source
            ->cover(800, 450)
            ->toWebp()
            ->quality(78)
            ->storePubliclyAs($assetDirectory, 'hero-small.webp', 'public');

        $cardPath = $source
            ->cover(800, 600)
            ->toWebp()
            ->quality(80)
            ->storePubliclyAs($assetDirectory, 'card.webp', 'public');

        $containPath = $source
            ->contain(800, 600, '#f5f2ea')
            ->toWebp()
            ->quality(80)
            ->storePubliclyAs($assetDirectory, 'contain.webp', 'public');

        $thumbnailPath = $source
            ->cover(400, 400)
            ->toWebp()
            ->quality(75)
            ->storePubliclyAs($assetDirectory, 'thumbnail.webp', 'public');

        $fallbackPath = $source
            ->cover(1600, 900)
            ->toJpeg()
            ->quality(82)
            ->storePubliclyAs($assetDirectory, 'fallback.jpg', 'public');

        $placeholderDataUri = $source
            ->scale(width: 32)
            ->blur(12)
            ->toWebp()
            ->quality(30)
            ->toDataUri();

        LaravelNativeAsset::create([
            'original_path' => $originalPath,
            'hero_path' => $heroPath,
            'hero_small_path' => $heroSmallPath,
            'card_path' => $cardPath,
            'contain_path' => $containPath,
            'thumbnail_path' => $thumbnailPath,
            'fallback_path' => $fallbackPath,
            'placeholder_data_uri' => $placeholderDataUri,
            'original_width' => $originalWidth,
            'original_height' => $originalHeight,
            'original_mime' => $source->mimeType(),
            'driver' => $driver,
            'is_grayscale' => $request->boolean('grayscale'),
        ]);

        return to_route('laravel-native-plus.index');
    }
}
