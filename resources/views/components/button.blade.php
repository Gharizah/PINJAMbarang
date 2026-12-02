@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => null,
    'href' => null,
    'tag' => null,
    'name' => null,
    'value' => null,
])

@php
    $variantClass = match ($variant) {
        'primary' => 'btn-primary',
        'navy' => 'btn-navy',
        'success' => 'btn-success',
        'danger' => 'btn-danger',
        'outline' => 'btn-outline',
        'link' => 'btn-link',
        'link-red' => 'btn-link-red',
        default => 'btn-primary',
    };

    $sizeClass = $size === 'sm' ? 'btn-sm' : '';
    $classes = 'btn '.$variantClass.' '.$sizeClass;
    $tag = $tag ?? ($href ? 'a' : 'button');
@endphp

@if ($tag === 'a')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @if ($name) name="{{ $name }}" @endif @if ($value !== null) value="{{ $value }}" @endif {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
