<?php

namespace App\Http\Controllers;

use App\Models\PhotoSpatie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaLibraryPlusController extends Controller
{
    public function index(): View
    {
        return view('demos.media-library-plus', [
            'galleries' => PhotoSpatie::query()
                ->whereHas('media', fn ($query) => $query->where('collection_name', 'gallery'))
                ->with('media')
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'max:8'],
            'photos.*' => ['required', 'image', 'max:10240'],
            'alt' => ['required', 'string', 'max:160'],
            'caption' => ['required', 'string', 'max:500'],
        ]);

        $gallery = PhotoSpatie::create();

        $gallery->addMultipleMediaFromRequest(['photos'])
            ->each(fn ($file) => $file
                ->withCustomProperties($request->only('alt', 'caption'))
                ->toMediaCollection('gallery'));

        return to_route('media-library-plus.index');
    }

    public function destroy(PhotoSpatie $gallery, Media $media): RedirectResponse
    {
        abort_unless($media->model->is($gallery) && $media->collection_name === 'gallery', 404);

        $media->delete();

        if ($gallery->getMedia('gallery')->isEmpty()) {
            $gallery->delete();
        }

        return to_route('media-library-plus.index');
    }
}
