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
        </x-card>
    </div>

    <div class="mt-4">
        <x-button :href="route('loans.create')" variant="navy">+ Ajukan Peminjaman</x-button>
    </div>
@endsection
