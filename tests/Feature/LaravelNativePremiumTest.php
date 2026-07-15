<?php

use App\Models\LaravelNativeAsset;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

it('renders the Laravel Native++ page', function () {
    $this->get(route('laravel-native-plus.index'))
        ->assertSuccessful()
        ->assertSee('Laravel Native++');
});

it('branches one upload into a complete native image asset set', function (string $driver) {
    Storage::fake('public');

    $this->post(route('laravel-native-plus.store'), [
        'photo' => UploadedFile::fake()->image('editorial.jpg', 1800, 1200),
        'driver' => $driver,
        'grayscale' => '1',
    ])->assertRedirectToRoute('laravel-native-plus.index');

    $asset = LaravelNativeAsset::firstOrFail();

    Storage::disk('public')->assertExists([
        $asset->original_path,
        $asset->hero_path,
        $asset->hero_small_path,
        $asset->card_path,
        $asset->contain_path,
        $asset->thumbnail_path,
        $asset->fallback_path,
    ]);

    expect(getimagesize(Storage::disk('public')->path($asset->hero_path)))
        ->toMatchArray([0 => 1600, 1 => 900, 'mime' => 'image/webp'])
        ->and(getimagesize(Storage::disk('public')->path($asset->hero_small_path)))
        ->toMatchArray([0 => 800, 1 => 450, 'mime' => 'image/webp'])
        ->and(getimagesize(Storage::disk('public')->path($asset->card_path)))
        ->toMatchArray([0 => 800, 1 => 600, 'mime' => 'image/webp'])
        ->and(getimagesize(Storage::disk('public')->path($asset->contain_path)))
        ->toMatchArray([0 => 800, 1 => 600, 'mime' => 'image/webp'])
        ->and(getimagesize(Storage::disk('public')->path($asset->thumbnail_path)))
        ->toMatchArray([0 => 400, 1 => 400, 'mime' => 'image/webp'])
        ->and(getimagesize(Storage::disk('public')->path($asset->fallback_path)))
        ->toMatchArray([0 => 1600, 1 => 900, 'mime' => 'image/jpeg'])
        ->and($asset->placeholder_data_uri)->toStartWith('data:image/webp;base64,')
        ->and($asset->is_grayscale)->toBeTrue()
        ->and($asset->driver)->toBe($driver);

    $this->get(route('laravel-native-plus.index'))
        ->assertSuccessful()
        ->assertSee('<picture>', false)
        ->assertSee('800w', false)
        ->assertSee('1600w', false)
        ->assertSee('data:image/webp;base64,', false);
})->with([
    'GD driver' => 'gd',
    'Imagick driver' => 'imagick',
]);

it('regenerates derivatives from the stored original', function () {
    Storage::fake('public');

    $this->post(route('laravel-native-plus.store'), [
        'photo' => UploadedFile::fake()->image('regenerate.jpg', 1800, 1200),
        'driver' => 'gd',
    ])->assertRedirectToRoute('laravel-native-plus.index');

    $asset = LaravelNativeAsset::firstOrFail();
    Storage::disk('public')->delete($asset->hero_path);

    $this->artisan('images:regenerate-native', ['--id' => $asset->id])
        ->expectsOutput("Regenerated asset #{$asset->id}")
        ->assertSuccessful();

    Storage::disk('public')->assertExists($asset->hero_path);
});
