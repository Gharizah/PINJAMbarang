@props(['name' => null, 'required' => false])

<label @if ($name) for="{{ $name }}" @endif {{ $attributes->merge(['class' => 'form-label']) }}>
    {{ $slot }}@if ($required)<span class="required">*</span>@endif
</label>
