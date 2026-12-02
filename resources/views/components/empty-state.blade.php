@props(['title' => 'Belum ada data', 'message' => null, 'icon' => null, 'action' => null, 'actionLabel' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6']) }}>
    <div class="w-12 h-12 rounded-full bg-app-bg flex items-center justify-center text-app-muted mb-3">
        @if ($icon)
            {{ $icon }}
        @else
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/></svg>
        @endif
    </div>
    <div class="font-semibold text-slate-700">{{ $title }}</div>
    @if ($message)<p class="text-sm text-app-muted mt-1 max-w-sm">{{ $message }}</p>@endif
    @if ($action && $actionLabel)
        <x-button :href="$action" class="mt-4">{{ $actionLabel }}</x-button>
    @endif
    {{ $slot }}
</div>
