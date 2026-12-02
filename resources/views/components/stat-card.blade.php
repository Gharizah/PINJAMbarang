@props(['label', 'value', 'description' => null, 'icon' => null, 'color' => 'navy'])

<div {{ $attributes->merge(['class' => 'kpi-card']) }}>
    <div class="flex items-center justify-between">
        <div class="kpi-card-label">{{ $label }}</div>
        @if ($icon)
            <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-app-bg text-app-muted">
                {{ $icon }}
            </span>
        @endif
    </div>
    <div class="kpi-card-value">{{ $value }}</div>
    @if ($description)<div class="kpi-card-desc">{{ $description }}</div>@endif
    {{ $slot }}
</div>
