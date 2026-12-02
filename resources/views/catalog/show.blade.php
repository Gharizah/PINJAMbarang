@extends('layouts.app')
@section('title', 'Detail Barang')
@section('content')
    <div class="mb-4">
        <x-button :href="route('catalog.index')" variant="outline" size="sm">← Kembali ke Katalog</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <x-card>
            @if ($item->photo)
                <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-full rounded-lg" onerror="this.style.display='none'">
            @else
                <div class="item-card-img-placeholder !aspect-square !rounded-lg">
                    <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg>
                </div>
            @endif
        </x-card>

        <div class="lg:col-span-2 space-y-5">
            <x-card>
                <div class="flex items-start justify-between gap-3 mb-2">
                    <div>
                        <div class="item-card-code">{{ $item->code }}</div>
                        <h1 class="text-2xl font-extrabold text-slate-900">{{ $item->name }}</h1>
                    </div>
                    <x-badge :status="$item->status" />
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mt-4 text-sm">
                    <div><dt class="text-app-muted">Kategori</dt><dd class="font-semibold">{{ $item->category?->name ?? '-' }}</dd></div>
                    <div><dt class="text-app-muted">Kode</dt><dd class="font-semibold">{{ $item->code }}</dd></div>
                    <div><dt class="text-app-muted">Pemilik</dt><dd class="font-semibold">{{ $item->owner_name }}</dd></div>
                    <div><dt class="text-app-muted">Lokasi</dt><dd class="font-semibold">{{ $item->location ?? '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-app-muted">Deskripsi</dt><dd class="font-semibold">{{ $item->description ?? '-' }}</dd></div>
                </dl>

                {{-- Tombol ajukan peminjaman; aman untuk status tidak tersedia --}}
                <div class="flex flex-wrap items-center gap-3 mt-5 pt-4 border-t border-app-border">
                    @if ($canBorrow)
                        <x-button :href="route('loans.create', ['item' => $item->id])">Ajukan Peminjaman</x-button>
                    @else
                        <button type="button" class="btn btn-outline" disabled aria-disabled="true">Ajukan Peminjaman</button>
                        <span class="text-sm text-app-muted">Barang {{ $item->status }} — tidak dapat diajukan.</span>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <x-button :href="route('admin.items.edit', $item)" variant="outline" size="sm">Edit</x-button>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
@endsection
