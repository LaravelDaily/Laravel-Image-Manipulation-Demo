@extends('layouts.app')

@section('title', 'Intervention Image')

@section('content')
    <section class="page-intro">
        <p class="eyebrow">Demo 01 / Manual pipeline</p>
        <div class="intro-grid">
            <h1>Intervention<br>Image</h1>
            <div class="intro-copy">
                <p>Direct image manipulation with every moving part visible: create a GD manager, decode, crop, encode, name, store, then save both paths.</p>
                <span class="loc-badge">24 lines in store()</span>
            </div>
        </div>
    </section>

    <section class="upload-workbench">
        <div>
            <p class="section-number">01</p>
            <h2>Upload one photo</h2>
            <p>The original stays untouched. The derivative becomes a 400 × 400 WebP at quality 80.</p>
        </div>

        <form action="{{ route('intervention.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="file-field">
                <span>Choose an image</span>
                <small>JPG, PNG, GIF or WebP · up to 10 MB</small>
                <input type="file" name="photo" accept="image/*" required>
            </label>
            @error('photo')<p class="form-error">{{ $message }}</p>@enderror
            <button type="submit">Process with Intervention <span>→</span></button>
        </form>
    </section>

    <section class="results-section">
        <header class="section-heading">
            <div><p class="section-number">02</p><h2>Original vs thumbnail</h2></div>
            <span>{{ $photos->count() }} {{ Str::plural('result', $photos->count()) }}</span>
        </header>

        @forelse ($photos as $photo)
            <article class="comparison-row">
                <p class="result-id">Upload #{{ str_pad((string) $photo->id, 2, '0', STR_PAD_LEFT) }}</p>
                <div class="comparison-grid">
                    <x-image-frame label="Original" :url="Storage::disk('public')->url($photo->original_path)" :path="Storage::disk('public')->path($photo->original_path)" alt="Uploaded original" />
                    <x-image-frame label="WebP thumbnail" :url="Storage::disk('public')->url($photo->thumbnail_path)" :path="Storage::disk('public')->path($photo->thumbnail_path)" alt="Generated thumbnail" />
                </div>
            </article>
        @empty
            <p class="empty-state">Your first comparison will appear here.</p>
        @endforelse
    </section>
@endsection
