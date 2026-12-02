@extends('layouts.app')
@section('title', 'Detail Barang')
@section('content')
    <div class="max-w-3xl">
        <div class="mb-4"><x-button :href="route('admin.items.index')" variant="outline" size="sm">← Kembali</x-button></div>
        <x-card>
            <div class="flex flex-col sm:flex-row gap-5">
                <div class="sm:w-56">
                    @if ($item->photo)
                        <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-full rounded-lg border border-app-border" onerror="this.style.display='none'">
                    @else
                        <div class="w-full aspect-square rounded-lg bg-app-bg flex items-center justify-center text-app-muted">Tidak ada foto</div>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div><div class="item-card-code">{{ $item->code }}</div><h1 class="text-2xl font-extrabold text-slate-900">{{ $item->name }}</h1></div>
                        <x-badge :status="$item->status" />
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mt-4 text-sm">
                        <div><dt class="text-app-muted">Kategori</dt><dd class="font-semibold">{{ $item->category?->name }}</dd></div>
                        <div><dt class="text-app-muted">Kode</dt><dd class="font-semibold">{{ $item->code }}</dd></div>
                        <div><dt class="text-app-muted">Pemilik</dt><dd class="font-semibold">{{ $item->owner_name }}</dd></div>
                        <div><dt class="text-app-muted">Lokasi</dt><dd class="font-semibold">{{ $item->location ?? '-' }}</dd></div>
                        <div><dt class="text-app-muted">Total Peminjaman</dt><dd class="font-semibold">{{ $item->loans_count }}</dd></div>
                        <div><dt class="text-app-muted">Peminjaman Aktif</dt><dd class="font-semibold">{{ $item->active_loans_count }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-app-muted">Deskripsi</dt><dd class="font-semibold">{{ $item->description ?? '-' }}</dd></div>
                    </dl>
                    <div class="flex gap-2 mt-5 pt-4 border-t border-app-border">
                        <x-button :href="route('admin.items.edit', $item)" variant="outline" size="sm">Edit</x-button>
                        <a href="{{ route('catalog.show', $item) }}" class="btn btn-outline btn-sm">Lihat di Katalog</a>
                    </div>
                </div>
            </div>

            <h3 class="font-semibold text-slate-900 mt-6 mb-2">Riwayat Peminjaman</h3>
            @forelse ($item->loans as $loan)
                <div class="activity-item">
                    <span class="activity-dot activity-dot-blue"></span>
                    <div class="flex-1"><div class="activity-label">{{ $loan->borrower_name }}</div><div class="activity-meta">{{ $loan->loan_code }} · {{ $loan->user?->name }}</div></div>
                    <x-badge :status="$loan->status" />
                </div>
            @empty
                <x-empty-state title="Belum ada peminjaman" />
            @endforelse
        </x-card>
    </div>
@endsection
