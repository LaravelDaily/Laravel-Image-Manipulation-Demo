<?php

namespace App\Http\Controllers;

use App\Models\PhotoIntervention;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class PhotoInterventionController extends Controller
{
    public function index(): View
    {
        return view('demos.intervention', [
            'photos' => PhotoIntervention::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:10240'],
        ]);

        $uploadedPhoto = $request->file('photo');
        $originalPath = $uploadedPhoto->store('intervention/originals', 'public');

        $manager = new ImageManager(new Driver);
        $thumbnail = $manager->decodePath($uploadedPhoto->getRealPath())
            ->cover(400, 400)
            ->encode(new WebpEncoder(quality: 80));

        $thumbnailPath = 'intervention/thumbs/'.Str::random(40).'.webp';
        Storage::disk('public')->put($thumbnailPath, (string) $thumbnail);

        PhotoIntervention::create([
            'original_path' => $originalPath,
            'thumbnail_path' => $thumbnailPath,
        ]);

        return to_route('intervention.index');
    }
}
