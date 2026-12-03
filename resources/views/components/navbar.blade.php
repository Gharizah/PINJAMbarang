@props(['title' => 'Dashboard', 'searchable' => false, 'searchRoute' => null, 'searchValue' => null])

@php
    $user = auth()->user();
@endphp

<header class="topbar">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button" class="md:hidden w-9 h-9 rounded-lg border border-app-border bg-app-bg flex items-center justify-center" data-sidebar-toggle aria-label="Buka menu">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>
        <div class="topbar-title truncate">{{ $title }}</div>
    </div>

    <div class="topbar-right">
        @if ($searchable)
            <form method="GET" action="{{ $searchRoute ?? request()->url() }}" class="topbar-search hidden sm:flex">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                <input type="search" name="search" value="{{ $searchValue }}" placeholder="Cari...">
            </form>
        @endif

        <a href="{{ route('profile.show') }}" class="flex items-center gap-2">
            <span class="sidebar-user-avatar !w-8 !h-8">{{ $user ? strtoupper(substr($user->name, 0, 1)) : '?' }}</span>
            <span class="hidden sm:block text-sm font-semibold text-slate-700">{{ $user->name ?? 'Pengguna' }}</span>
        </a>
    </div>
</header>
