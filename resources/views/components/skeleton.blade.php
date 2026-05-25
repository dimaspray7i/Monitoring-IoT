@props([
    'width' => 'w-full',
    'height' => 'h-6',
    'rounded' => 'rounded-md'
])

<div {{ $attributes->merge(['class' => "$width $height bg-white/5 animate-pulse $rounded"] ) }}></div>
