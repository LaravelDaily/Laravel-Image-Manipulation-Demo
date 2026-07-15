<?php

namespace App\Http\Controllers;

use App\Models\PhotoSpatie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhotoSpatieController extends Controller
{
    public function index(): View
    {
        return view('demos.media-library', [
            'photos' => PhotoSpatie::query()
                ->whereHas('media', fn ($query) => $query->where('collection_name', 'photos'))
                ->with('media')
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:10240'],
        ]);

        $photo = PhotoSpatie::create();
        $photo->addMediaFromRequest('photo')->toMediaCollection('photos');

        return to_route('media-library.index');
    }
}
