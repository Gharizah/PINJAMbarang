@props([
    'name',
    'label' => null,
    'id' => null,
    'required' => false,
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'hint' => null,
])

@php
    $id = $id ?? $name;
    $errorMessage = $name ? $errors->first($name) : null;
    $selected = old($name, $value);
@endphp

<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    @if ($label)
        <x-label :name="$id" :required="$required">{{ $label }}</x-label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}" class="form-select @error($name) border-red-500 ring-1 ring-red-500 @enderror" @if ($required) required @endif>
        @if ($placeholder)<option value="" disabled {{ $selected === null ? 'selected' : '' }}>{{ $placeholder }}</option>@endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" {{ (string) $selected === (string) $optionValue ? 'selected' : '' }}>{{ $optionLabel }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if ($errorMessage)
        <p class="form-error">{{ $errorMessage }}</p>
    @elseif ($hint)
        <p class="form-hint">{{ $hint }}</p>
    @endif
</div>
