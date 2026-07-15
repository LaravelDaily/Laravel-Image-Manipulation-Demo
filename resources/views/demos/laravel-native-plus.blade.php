@extends('layouts.app')

@section('title', 'Laravel Native++')

@section('content')
    <section class="page-intro premium-intro">
        <p class="eyebrow">Premium Block / Production pipeline</p>
        <div class="intro-grid">
            <h1>Laravel<br>Native++</h1>
            <div class="intro-copy">
                <p>One oriented source branches into a responsive hero, editorial card, thumbnail, JPEG fallback, contain comparison, and inline blurred placeholder.</p>
                <span class="loc-badge">84 lines in store() · seven outputs</span>
            </div>
        </div>
    </section>

    <section class="upload-workbench premium-workbench">
        <div>
            <p class="section-number">01</p>
            <h2>Build an asset set</h2>
            <p>Choose the processing driver and optionally add grayscale. Every branch starts from the same immutable Laravel image pipeline.</p>
        </div>

        <form action="{{ route('laravel-native-plus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="file-field">
                <span>Choose one high-resolution image</span>
                <small>Landscape images work best · up to 10 MB</small>
                <input type="file" name="photo" accept="image/*" required>
            </label>
            @error('photo')<p class="form-error">{{ $message }}</p>@enderror

            <fieldset class="pipeline-options">
                <legend>Pipeline options</legend>
                <label>
                    <span>Image driver</span>
                    <select name="driver">
                        <option value="gd" @selected(old('driver', 'gd') === 'gd')>GD — portable default</option>
                        <option value="imagick" @selected(old('driver') === 'imagick')>Imagick — production option</option>
                    </select>
                </label>
                <label class="check-option">
                    <input type="hidden" name="grayscale" value="0">
                    <input type="checkbox" name="grayscale" value="1" @checked(old('grayscale'))>
                    <span>Apply grayscale conditionally</span>
                </label>
            </fieldset>
            @error('driver')<p class="form-error">{{ $message }}</p>@enderror
            @error('grayscale')<p class="form-error">{{ $message }}</p>@enderror

            <button type="submit">Build the production set <span>→</span></button>
        </form>
    </section>

    <section class="feature-strip" aria-label="Laravel Native++ features">
        <span>Immutable branches</span><span>Manual srcset</span><span>WebP + JPEG</span><span>Blurred data URI</span><span>GD / Imagick</span><span>Regeneration</span>
    </section>

    <section class="results-section premium-results">
        <header class="section-heading">
            <div><p class="section-number">02</p><h2>Publishing preview</h2></div>
            <span>{{ $assets->count() }} {{ Str::plural('asset set', $assets->count()) }}</span>
        </header>

        @forelse ($assets as $asset)
            <article class="premium-asset">
                <header class="asset-header">
                    <div>
                        <p class="result-id">Asset set #{{ str_pad((string) $asset->id, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3>{{ $asset->original_width }} × {{ $asset->original_height }} source</h3>
                    </div>
                    <dl class="asset-facts">
                        <div><dt>Driver</dt><dd>{{ strtoupper($asset->driver) }}</dd></div>
                        <div><dt>Effect</dt><dd>{{ $asset->is_grayscale ? 'Grayscale' : 'Full color' }}</dd></div>
                        <div><dt>MIME</dt><dd>{{ $asset->original_mime }}</dd></div>
                    </dl>
                </header>

                <div class="publishing-preview">
                    <img class="preview-placeholder" src="{{ $asset->placeholder_data_uri }}" alt="" aria-hidden="true">
                    <picture>
                        <source
                            type="image/webp"
                            srcset="{{ Storage::disk('public')->url($asset->hero_small_path) }} 800w, {{ Storage::disk('public')->url($asset->hero_path) }} 1600w"
                            sizes="(max-width: 900px) 100vw, 1400px"
                        >
                        <img src="{{ Storage::disk('public')->url($asset->fallback_path) }}" alt="Responsive publishing preview" loading="lazy">
                    </picture>
                    <div class="preview-caption">
                        <span>Responsive &lt;picture&gt;</span>
                        <span>800w / 1600w WebP · JPEG fallback</span>
                    </div>
                </div>

                <div class="pipeline-map" aria-label="Generated image pipeline">
                    <span>one oriented source</span><i>→</i><span>seven independent branches</span><i>→</i><span>public disk + database manifest</span>
                </div>

                <div class="premium-conversion-grid">
                    <x-image-frame label="Original" :url="Storage::disk('public')->url($asset->original_path)" :path="Storage::disk('public')->path($asset->original_path)" alt="Original upload" />
                    <x-image-frame label="Hero · cover" :url="Storage::disk('public')->url($asset->hero_path)" :path="Storage::disk('public')->path($asset->hero_path)" alt="1600 by 900 hero" />
                    <x-image-frame label="Hero small · cover" :url="Storage::disk('public')->url($asset->hero_small_path)" :path="Storage::disk('public')->path($asset->hero_small_path)" alt="800 by 450 hero" />
                    <x-image-frame label="Card · cover" :url="Storage::disk('public')->url($asset->card_path)" :path="Storage::disk('public')->path($asset->card_path)" alt="800 by 600 cover crop" />
                    <x-image-frame label="Same frame · contain" :url="Storage::disk('public')->url($asset->contain_path)" :path="Storage::disk('public')->path($asset->contain_path)" alt="800 by 600 contained image" />
                    <x-image-frame label="Thumbnail · cover" :url="Storage::disk('public')->url($asset->thumbnail_path)" :path="Storage::disk('public')->path($asset->thumbnail_path)" alt="400 by 400 thumbnail" />
                    <x-image-frame label="JPEG fallback" :url="Storage::disk('public')->url($asset->fallback_path)" :path="Storage::disk('public')->path($asset->fallback_path)" alt="JPEG fallback" />
                    <figure class="image-frame placeholder-frame">
                        <div class="image-stage"><img src="{{ $asset->placeholder_data_uri }}" alt="Blurred inline placeholder"></div>
                        <figcaption><strong>Inline placeholder</strong><span>32 px · data URI</span></figcaption>
                    </figure>
                </div>

                <div class="regeneration-note">
                    <div><p class="section-number">Reprocessing</p><h4>The original is enough.</h4></div>
                    <p>The command loads the original through <code>Image::fromStorage()</code> and overwrites every named derivative without another upload.</p>
                    <code>php artisan images:regenerate-native --id={{ $asset->id }}</code>
                </div>
            </article>
        @empty
            <p class="empty-state">Your first production image set will appear here.</p>
        @endforelse
    </section>
@endsection
