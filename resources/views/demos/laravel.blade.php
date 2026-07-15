@extends('layouts.app')

@section('title', 'Laravel Native Image')

@section('content')
    <section class="page-intro">
        <p class="eyebrow">Demo 02 / First-party API</p>
        <div class="intro-grid">
            <h1>Laravel<br>Native</h1>
            <div class="intro-copy">
                <p>Laravel 13 turns the same thumbnail pipeline into one fluent chain, including EXIF orientation for photos straight from a phone.</p>
                <span class="loc-badge">22 lines in store()</span>
            </div>
        </div>
    </section>

    <section class="upload-workbench">
        <div>
            <p class="section-number">01</p>
            <h2>Upload one photo</h2>
            <p>The request itself becomes the image pipeline. No manager, encoded bytes, or filename plumbing.</p>
        </div>

        <form action="{{ route('laravel.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="file-field">
                <span>Choose an image</span>
                <small>JPG, PNG, GIF or WebP · up to 10 MB</small>
                <input type="file" name="photo" accept="image/*" required>
            </label>
            @error('photo')<p class="form-error">{{ $message }}</p>@enderror
            <button type="submit">Process with Laravel <span>→</span></button>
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
