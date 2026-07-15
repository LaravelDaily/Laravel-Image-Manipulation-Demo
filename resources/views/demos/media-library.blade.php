@extends('layouts.app')

@section('title', 'Spatie Media Library')

@section('content')
    <section class="page-intro">
        <p class="eyebrow">Demo 03 / Model-driven media</p>
        <div class="intro-grid">
            <h1>Media<br>Library</h1>
            <div class="intro-copy">
                <p>The controller only attaches an upload. The model owns the collection, storage disk, conversion recipe, and generated file records.</p>
                <span class="loc-badge">11 lines in store()</span>
            </div>
        </div>
    </section>

    <section class="upload-workbench">
        <div>
            <p class="section-number">01</p>
            <h2>Upload one photo</h2>
            <p>One media attachment creates both the original and the non-queued 400 × 400 conversion.</p>
        </div>

        <form action="{{ route('media-library.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="file-field">
                <span>Choose an image</span>
                <small>JPG, PNG, GIF or WebP · up to 10 MB</small>
                <input type="file" name="photo" accept="image/*" required>
            </label>
            @error('photo')<p class="form-error">{{ $message }}</p>@enderror
            <button type="submit">Add to Media Library <span>→</span></button>
        </form>
    </section>

    <section class="results-section">
        <header class="section-heading">
            <div><p class="section-number">02</p><h2>Original vs thumbnail</h2></div>
            <span>{{ $photos->count() }} {{ Str::plural('result', $photos->count()) }}</span>
        </header>

        @forelse ($photos as $photo)
            @php($media = $photo->getFirstMedia('photos'))
            <article class="comparison-row">
                <p class="result-id">Media #{{ str_pad((string) $media->id, 2, '0', STR_PAD_LEFT) }}</p>
                <div class="comparison-grid">
                    <x-image-frame label="Original" :url="$photo->getFirstMediaUrl('photos')" :path="$media->getPath()" alt="Uploaded original" />
                    <x-image-frame label="WebP thumbnail" :url="$photo->getFirstMediaUrl('photos', 'thumb')" :path="$media->getPath('thumb')" alt="Generated thumbnail" />
                </div>
            </article>
        @empty
            <p class="empty-state">Your first comparison will appear here.</p>
        @endforelse
    </section>
@endsection
