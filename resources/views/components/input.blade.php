@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'id' => null,
    'required' => false,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
    'autofocus' => false,
])

@php
    $id = $id ?? $name;
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $oldValue = old($name, $value);
@endphp

<div class="mb-4">
    @if ($label)
        <x-label :name="$id" :required="$required">{{ $label }}</x-label>
    @endif

    <input
        id="{{ $id }}"
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $oldValue }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        @if ($autofocus) autofocus @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
        {{ $attributes->merge(['class' => 'form-input'.($errors->has($name) ? ' border-red-500 ring-1 ring-red-500' : '')]) }}
    >

    @if ($errorMessage)
        <p class="form-error" id="{{ $id }}-error">{{ $errorMessage }}</p>
    @elseif ($hint)
        <p class="form-hint">{{ $hint }}</p>
    @endif
</div>
