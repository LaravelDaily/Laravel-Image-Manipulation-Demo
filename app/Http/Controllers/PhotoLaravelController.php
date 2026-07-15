<?php

namespace App\Http\Controllers;

use App\Models\PhotoLaravel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhotoLaravelController extends Controller
{
    public function index(): View
    {
        return view('demos.laravel', [
            'photos' => PhotoLaravel::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:10240'],
        ]);

        $originalPath = $request->file('photo')->store('laravel/originals', 'public');

        $thumbnailPath = $request->image('photo')
            ->orient() // Fixes EXIF-rotated phone photos before cropping.
            ->cover(400, 400)
            ->toWebp()
            ->quality(80)
            ->storePublicly('laravel/thumbs', 'public');

        PhotoLaravel::create([
            'original_path' => $originalPath,
            'thumbnail_path' => $thumbnailPath,
        ]);

        return to_route('laravel.index');
    }
}
