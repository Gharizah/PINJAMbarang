@props(['title' => 'Dashboard', 'searchable' => false, 'searchRoute' => null, 'searchValue' => null])

@php
    $user = auth()->user();
<<<<<<< HEAD
=======
    $unread = $user ? $user->unreadNotifications->count() : 0;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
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

<<<<<<< HEAD
=======
        <div class="relative">
            <button type="button" class="topbar-bell" data-notif-toggle aria-label="Notifikasi">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                @if ($unread > 0)
                    <span class="topbar-bell-badge">{{ $unread > 99 ? '99+' : $unread }}</span>
                @endif
            </button>
            <div class="notif-dropdown" data-notif-menu hidden>
                <div class="notif-dropdown-header">
                    <div class="notif-dropdown-title">Notifikasi</div>
                    <span class="notif-dropdown-mark">{{ $unread }} belum dibaca</span>
                </div>
                <div class="max-h-72 overflow-y-auto">
                    @forelse ($user?->notifications->take(5) ?? [] as $notification)
                        <x-notification :notification="$notification" />
                    @empty
                        <div class="p-4 text-center text-sm text-app-muted">Belum ada notifikasi.</div>
                    @endforelse
                </div>
            </div>
        </div>

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        <a href="{{ route('profile.show') }}" class="flex items-center gap-2">
            <span class="sidebar-user-avatar !w-8 !h-8">{{ $user ? strtoupper(substr($user->name, 0, 1)) : '?' }}</span>
            <span class="hidden sm:block text-sm font-semibold text-slate-700">{{ $user->name ?? 'Pengguna' }}</span>
        </a>
    </div>
</header>
