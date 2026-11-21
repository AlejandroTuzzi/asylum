@props([
    'path' => null,
    'alt' => '',
    'sizes' => '100vw',
    'eager' => false,
    'width' => null,
    'height' => null,
])
@php
    $src = media_url($path);
    $srcset = \App\Support\ImageOptimizer::srcset($path);
@endphp
@if ($src)
    <img src="{{ $src }}"
         @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
         alt="{{ $alt }}"
         @if ($width) width="{{ $width }}" @endif
         @if ($height) height="{{ $height }}" @endif
         loading="{{ $eager ? 'eager' : 'lazy' }}"
         decoding="{{ $eager ? 'sync' : 'async' }}"
         @if ($eager) fetchpriority="high" @endif
         {{ $attributes }}>
@else
    <div {{ $attributes->merge(['class' => 'bg-gradient-to-br from-paper-2 to-[#d9d2c6]']) }} role="img" aria-label="{{ $alt }}"></div>
@endif
