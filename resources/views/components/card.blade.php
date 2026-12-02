@props(['title' => null, 'subtitle' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title || $subtitle || isset($header))
        <div class="card-header">
            @isset($header)
                {{ $header }}
            @else
                @if ($title)<div class="card-title">{{ $title }}</div>@endif
                @if ($subtitle)<div class="card-subtitle">{{ $subtitle }}</div>@endif
            @endisset
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @if ($footer || isset($footerSlot))
        <div class="px-5 py-3 border-t border-app-border">{{ $footer ?? $footerSlot }}</div>
    @endif
</div>
