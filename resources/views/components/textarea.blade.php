@props([
    'name',
    'label' => null,
    'id' => null,
    'required' => false,
    'placeholder' => null,
    'hint' => null,
    'rows' => 3,
    'value' => null,
])

@php
    $id = $id ?? $name;
    $errorMessage = $name ? $errors->first($name) : null;
@endphp

<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    @if ($label)
        <x-label :name="$id" :required="$required">{{ $label }}</x-label>
    @endif

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        class="form-textarea @error($name) border-red-500 ring-1 ring-red-500 @enderror"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
    >{{ old($name, $value ?? $slot) }}</textarea>

    @if ($errorMessage)
        <p class="form-error">{{ $errorMessage }}</p>
    @elseif ($hint)
        <p class="form-hint">{{ $hint }}</p>
    @endif
</div>
