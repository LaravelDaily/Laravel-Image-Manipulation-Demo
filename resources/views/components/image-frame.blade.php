@props(['url', 'path', 'label', 'alt' => ''])

@php
    [$width, $height] = getimagesize($path);
    $kilobytes = number_format(filesize($path) / 1024, 1);
@endphp

<figure class="image-frame">
    <div class="image-stage">
        <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy">
    </div>
    <figcaption>
        <strong>{{ $label }}</strong>
        <span>{{ $width }} × {{ $height }} px · {{ $kilobytes }} KB</span>
    </figcaption>
</figure>
