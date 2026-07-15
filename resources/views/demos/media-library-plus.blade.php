@extends('layouts.app')

@section('title', 'Media Library++')

@section('content')
    <section class="page-intro plus-intro">
        <p class="eyebrow">Demo 04 / Beyond a resize pipeline</p>
        <div class="intro-grid">
            <h1>Media<br>Library++</h1>
            <div class="intro-copy">
                <p>Upload a gallery once; receive named conversions, responsive srcsets, metadata, and lifecycle cleanup across every file.</p>
                <span class="loc-badge">18 lines in store()</span>
            </div>
        </div>
    </section>

    <section class="upload-workbench gallery-workbench">
        <div>
            <p class="section-number">01</p>
            <h2>Build a gallery</h2>
            <p>Select up to eight images. Alt text and caption become queryable custom properties on every media record.</p>
        </div>

        <form action="{{ route('media-library-plus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="file-field">
                <span>Choose multiple images</span>
                <small>Up to 8 files · 10 MB each</small>
                <input type="file" name="photos[]" accept="image/*" multiple required>
            </label>
            @error('photos')<p class="form-error">{{ $message }}</p>@enderror
            @error('photos.*')<p class="form-error">{{ $message }}</p>@enderror

            <div class="text-fields">
                <label><span>Alt text</span><input type="text" name="alt" value="{{ old('alt') }}" maxlength="160" required></label>
                <label><span>Caption</span><textarea name="caption" rows="2" maxlength="500" required>{{ old('caption') }}</textarea></label>
            </div>
            @error('alt')<p class="form-error">{{ $message }}</p>@enderror
            @error('caption')<p class="form-error">{{ $message }}</p>@enderror

            <button type="submit">Generate the gallery <span>→</span></button>
        </form>
    </section>

    <section class="feature-strip" aria-label="Media Library features">
        <span>Multiple uploads</span><span>3 named conversions</span><span>Responsive srcset</span><span>Custom properties</span><span>Automatic cleanup</span>
    </section>

    <section class="results-section gallery-results">
        <header class="section-heading">
            <div><p class="section-number">02</p><h2>Generated media</h2></div>
            <span>{{ $galleries->sum(fn ($gallery) => $gallery->getMedia('gallery')->count()) }} files</span>
        </header>

        @forelse ($galleries as $gallery)
            <article class="gallery-group">
                <p class="result-id">Gallery #{{ str_pad((string) $gallery->id, 2, '0', STR_PAD_LEFT) }}</p>

                @foreach ($gallery->getMedia('gallery') as $media)
                    <section class="media-item">
                        <div class="responsive-stage">
                            {{ $media->img()->attributes(['alt' => $media->getCustomProperty('alt'), 'class' => 'responsive-preview']) }}
                            <span class="responsive-flag">responsive image</span>
                        </div>

                        <div class="media-copy">
                            <p class="eyebrow">{{ $media->file_name }}</p>
                            <h3>{{ $media->getCustomProperty('caption') }}</h3>
                            <p><strong>Alt:</strong> {{ $media->getCustomProperty('alt') }}</p>
                            <p class="source-note">Inspect the page source: this image includes Media Library’s generated <code>srcset</code>.</p>

                            {{-- Deleting this Media model removes its original, conversions, and responsive images from disk. --}}
                            <form action="{{ route('media-library-plus.destroy', [$gallery, $media]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="delete-button" type="submit">Delete media + every generated file</button>
                            </form>
                        </div>

                        <div class="conversion-grid">
                            <x-image-frame label="Original" :url="$media->getUrl()" :path="$media->getPath()" :alt="$media->getCustomProperty('alt')" />
                            <x-image-frame label="Thumb · 400 crop" :url="$media->getUrl('thumb')" :path="$media->getPath('thumb')" :alt="$media->getCustomProperty('alt')" />
                            <x-image-frame label="Medium · 1200 wide" :url="$media->getUrl('medium')" :path="$media->getPath('medium')" :alt="$media->getCustomProperty('alt')" />
                            <x-image-frame label="Blurred placeholder" :url="$media->getUrl('blurred-placeholder')" :path="$media->getPath('blurred-placeholder')" alt="Blurred placeholder" />
                        </div>
                    </section>
                @endforeach
            </article>
        @empty
            <p class="empty-state">Your first multi-image gallery will appear here.</p>
        @endforelse
    </section>
@endsection
