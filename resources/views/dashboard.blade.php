@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    {{-- Hero --}}
    <div class="hero-banner mb-6">
        <div class="hero-banner-eyebrow">PINJAMbarang</div>
        <h1 class="hero-banner-title">Halo Selamat Datang, {{ $user->name }}</h1>
        <p class="hero-banner-subtitle">Kelola peminjaman barang Anda dengan mudah.</p>
    </div>

    {{-- KPI user --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Barang Tersedia" :value="$itemsAvailableCount" description="dapat dipinjam" />
        <x-stat-card label="Peminjaman Aktif" :value="$activeLoanCount" description="sedang dipinjam" />
        <x-stat-card label="Riwayat Peminjaman" :value="$loanHistoryCount" description="total pengajuan Anda" />
    </div>

<<<<<<< HEAD
    <div>
        {{-- Riwayat peminjaman --}}
        <x-card title="Riwayat Peminjaman" subtitle="Peminjaman milik Anda">
            @forelse ($loanHistory->take(6) as $loan)
                <div class="activity-item">
                    <span class="activity-dot activity-dot-blue"></span>
                    <div class="flex-1">
                        <div class="activity-label">{{ $loan->item?->name }}</div>
                        <div class="activity-meta">{{ $loan->loan_code }} · {{ $loan->item?->category?->name }} · {{ $loan->borrow_date?->format('d M Y') }}{{ $loan->borrow_time ? ' '.substr($loan->borrow_time, 0, 5) : '' }}</div>
                    </div>
                    <x-badge :status="$loan->status" />
                </div>
            @empty
                <x-empty-state title="Belum ada peminjaman" message="Ajukan peminjaman dari katalog barang." :action="route('catalog.index')" action-label="Ke Katalog" />
            @endforelse
            @if ($loanHistory->isNotEmpty())
                <div class="mt-3"><x-button :href="route('loans.index')" variant="outline" size="sm">Lihat semua</x-button></div>
            @endif
=======
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Riwayat peminjaman --}}
        <div class="lg:col-span-2">
            <x-card title="Riwayat Peminjaman" subtitle="Peminjaman milik Anda">
                @forelse ($loanHistory->take(6) as $loan)
                    <div class="activity-item">
                        <span class="activity-dot activity-dot-blue"></span>
                        <div class="flex-1">
                            <div class="activity-label">{{ $loan->item?->name }}</div>
                            <div class="activity-meta">{{ $loan->loan_code }} · {{ $loan->item?->category?->name }} · {{ $loan->borrow_date?->format('d M Y') }}</div>
                        </div>
                        <x-badge :status="$loan->status" />
                    </div>
                @empty
                    <x-empty-state title="Belum ada peminjaman" message="Ajukan peminjaman dari katalog barang." :action="route('catalog.index')" action-label="Ke Katalog" />
                @endforelse
                @if ($loanHistory->isNotEmpty())
                    <div class="mt-3"><x-button :href="route('loans.index')" variant="outline" size="sm">Lihat semua</x-button></div>
                @endif
            </x-card>
        </div>

        {{-- Pengumuman --}}
        <x-card title="Pengumuman" subtitle="Info terbaru">
            @forelse ($announcements as $announcement)
                <div class="announcement-strip mb-2">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l18-5v12L3 14v-3z"/></svg>
                    <span class="line-clamp-1">{{ $announcement->title }}</span>
                </div>
            @empty
                <x-empty-state title="Belum ada pengumuman" />
            @endforelse
            <div class="mt-3"><x-button :href="route('announcements.index')" variant="outline" size="sm">Lihat semua</x-button></div>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        </x-card>
    </div>

    <div class="mt-4">
        <x-button :href="route('loans.create')" variant="navy">+ Ajukan Peminjaman</x-button>
    </div>
@endsection
