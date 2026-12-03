@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
    <div class="hero-banner mb-6">
        <div class="hero-banner-eyebrow">Administrasi</div>
        <h1 class="hero-banner-title">Dashboard Admin</h1>
        <p class="hero-banner-subtitle">Ringkasan kategori, inventaris, dan peminjaman.</p>
    </div>

    {{-- Barang + Kategori --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-4">
        <x-stat-card label="Jumlah Kategori" :value="$categoryCount" description="kategori barang" />
        <x-stat-card label="Jumlah Barang" :value="$itemCount" description="total inventaris" />
        <x-stat-card label="Barang Tersedia" :value="$itemAvailableCount" description="status tersedia" />
        <x-stat-card label="Barang Dipinjam" :value="$itemBorrowedCount" description="status dipinjam" />
    </div>

    {{-- Peminjaman --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Peminjaman Menunggu" :value="$loanPendingCount" description="menunggu persetujuan" />
        <x-stat-card label="Peminjaman Aktif" :value="$loanActiveCount" description="sedang dipinjam" />
        <x-stat-card label="Peminjaman Selesai" :value="$loanCompletedCount" description="sudah kembali" />
    </div>

    {{-- Pengajuan terbaru --}}
    <x-card title="Pengajuan Terbaru" subtitle="Peminjaman terakhir yang masuk" class="mb-6">
        @if ($recentLoans->isEmpty())
            <x-empty-state title="Belum ada pengajuan peminjaman" />
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr><th>Kode</th><th>Peminjam</th><th>Barang</th><th>Kategori</th><th>Tanggal</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($recentLoans as $loan)
                            <tr>
                                <td class="font-semibold">{{ $loan->loan_code }}</td>
                                <td>{{ $loan->user?->name }} <span class="text-xs text-app-muted">({{ $loan->borrower_name }})</span></td>
                                <td>{{ $loan->item?->name }}</td>
                                <td>{{ $loan->item?->category?->name ?? '-' }}</td>
                                <td class="whitespace-nowrap">{{ $loan->created_at?->format('d M Y H:i') }}</td>
                                <td><x-badge :status="$loan->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    {{-- Shortcut --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-card title="Kelola Barang" subtitle="CRUD inventaris">
            <x-button :href="route('admin.items.index')" class="w-full !justify-center">Buka Barang</x-button>
        </x-card>
        <x-card title="Pengaturan Kategori" subtitle="Atur kategori barang">
            <x-button :href="route('admin.categories.index')" class="w-full !justify-center" variant="navy">Buka Kategori</x-button>
        </x-card>
    </div>
@endsection
