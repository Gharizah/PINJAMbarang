@extends('layouts.app')
@section('title', 'Katalog Barang')
@section('content')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Katalog Barang</h1>
            <p class="text-sm text-app-muted">Jelajahi barang yang tersedia untuk dipinjam.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <x-button :href="route('admin.items.create')">+ Tambah Barang</x-button>
        @endif
    </div>

    {{-- Filter + search + sort --}}
    <x-card class="mb-5">
        <form method="GET" action="{{ route('catalog.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <x-label name="search">Cari nama atau kode</x-label>
                <input type="search" name="search" value="{{ $search }}" placeholder="Nama barang atau kode..." class="form-input">
            </div>
            <div>
                <x-label name="category">Kategori</x-label>
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-label name="status">Status</x-label>
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-label name="sort">Pengurutan</x-label>
                <select name="sort" class="form-select">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" {{ $sort === $value ? 'selected' : '' }}>{{ ucfirst($label) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 lg:col-span-4 flex gap-2">
                <x-button type="submit" class="!justify-center">Terapkan</x-button>
                <x-button :href="route('catalog.index')" variant="outline">Reset</x-button>
            </div>
        </form>
    </x-card>

    {{-- Kategori pills --}}
    <div class="filter-pills mb-5">
        <a href="{{ route('catalog.index', array_filter(['search' => $search, 'status' => $status, 'sort' => $sort])) }}" class="filter-pill {{ ! $categoryId ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('catalog.index', array_filter(['search' => $search, 'status' => $status, 'sort' => $sort, 'category' => $category->id])) }}" class="filter-pill {{ $categoryId === $category->id ? 'active' : '' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    @if ($items->isEmpty())
        <x-card><x-empty-state title="Barang tidak ditemukan" message="Coba kata kunci, kategori, atau status lain." /></x-card>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach ($items as $item)
                <div class="item-card">
                    <a href="{{ route('catalog.show', $item) }}" class="block no-underline">
                        @if ($item->photo)
                            <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="item-card-img" onerror="this.style.display='none'">
                        @else
                            <div class="item-card-img-placeholder">
                                <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg>
                            </div>
                        @endif
                        <div class="item-card-body pb-0">
                            <div class="item-card-code">{{ $item->code }}</div>
                            <div class="item-card-name">{{ $item->name }}</div>
                            <div class="item-card-meta">{{ $item->category?->name }} · {{ $item->owner_name }}</div>
                        </div>
                    </a>
                    <div class="item-card-body pt-0">
                        <div class="item-card-footer">
                            <x-badge :status="$item->status" />
                            @if ($item->status === 'tersedia')
                                <x-button :href="route('loans.create', ['item' => $item->id])" size="sm">Ajukan</x-button>
                            @else
                                <span class="btn btn-outline btn-sm opacity-45 cursor-not-allowed" aria-disabled="true" title="Barang tidak tersedia">Tidak tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5">{{ $items->links() }}</div>
    @endif
@endsection
