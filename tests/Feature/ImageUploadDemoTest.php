<?php

use App\Models\PhotoIntervention;
use App\Models\PhotoLaravel;
use App\Models\PhotoSpatie;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

it('renders every demo page', function (string $route) {
    $this->get(route($route))->assertSuccessful();
})->with([
    'Intervention' => 'intervention.index',
    'Laravel native' => 'laravel.index',
    'Media Library' => 'media-library.index',
    'Media Library++' => 'media-library-plus.index',
]);

it('stores an original and a 400 by 400 WebP with Intervention', function () {
    Storage::fake('public');

    $this->post(route('intervention.store'), [
        'photo' => UploadedFile::fake()->image('landscape.jpg', 1200, 800),
    ])->assertRedirectToRoute('intervention.index');

    $photo = PhotoIntervention::firstOrFail();

    Storage::disk('public')->assertExists([$photo->original_path, $photo->thumbnail_path]);
    expect(getimagesize(Storage::disk('public')->path($photo->thumbnail_path)))
        ->toMatchArray([0 => 400, 1 => 400, 'mime' => 'image/webp']);
});

it('stores an original and a 400 by 400 WebP with the Laravel Image API', function () {
    Storage::fake('public');

    $this->post(route('laravel.store'), [
        'photo' => UploadedFile::fake()->image('landscape.jpg', 1200, 800),
    ])->assertRedirectToRoute('laravel.index');

    $photo = PhotoLaravel::firstOrFail();

    Storage::disk('public')->assertExists([$photo->original_path, $photo->thumbnail_path]);
    expect(getimagesize(Storage::disk('public')->path($photo->thumbnail_path)))
        ->toMatchArray([0 => 400, 1 => 400, 'mime' => 'image/webp']);
});

it('stores the same result through a Media Library conversion', function () {
    Storage::fake('public');

    $this->post(route('media-library.store'), [
        'photo' => UploadedFile::fake()->image('landscape.jpg', 1200, 800),
    ])->assertRedirectToRoute('media-library.index');

    $photo = PhotoSpatie::firstOrFail();
    $media = $photo->getFirstMedia('photos');

    expect($media)->not->toBeNull()
        ->and($media->hasGeneratedConversion('thumb'))->toBeTrue()
        ->and(getimagesize($media->getPath('thumb')))
        ->toMatchArray([0 => 400, 1 => 400, 'mime' => 'image/webp']);
});

it('creates multiple converted responsive media with custom properties', function () {
    Storage::fake('public');

    $this->post(route('media-library-plus.store'), [
        'photos' => [
            UploadedFile::fake()->image('first.jpg', 1600, 1000),
            UploadedFile::fake()->image('second.jpg', 1400, 900),
        ],
        'alt' => 'Mountain lake at sunrise',
        'caption' => 'A gallery created in one request.',
    ])->assertRedirectToRoute('media-library-plus.index');

    $gallery = PhotoSpatie::firstOrFail();
    $mediaItems = $gallery->getMedia('gallery');

    expect($mediaItems)->toHaveCount(2);

    $mediaItems->each(function ($media): void {
        expect($media->getCustomProperty('alt'))->toBe('Mountain lake at sunrise')
            ->and($media->getCustomProperty('caption'))->toBe('A gallery created in one request.')
            ->and($media->hasGeneratedConversion('thumb'))->toBeTrue()
            ->and($media->hasGeneratedConversion('medium'))->toBeTrue()
            ->and($media->hasGeneratedConversion('blurred-placeholder'))->toBeTrue()
            ->and($media->getResponsiveImageUrls())->not->toBeEmpty();
    });

    $mediaToDelete = $mediaItems->first();
    $originalPath = $mediaToDelete->getPathRelativeToRoot();

    $this->delete(route('media-library-plus.destroy', [$gallery, $mediaToDelete]))
        ->assertRedirectToRoute('media-library-plus.index');

    Storage::disk('public')->assertMissing($originalPath);
});
