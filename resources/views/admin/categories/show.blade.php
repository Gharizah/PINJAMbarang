@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('content')
    <div class="max-w-3xl">
        <div class="mb-4"><x-button :href="route('admin.categories.index')" variant="outline" size="sm">← Kembali</x-button></div>

        <x-card :title="$category->name" :subtitle="$category->slug">
            <p class="text-sm text-slate-600 mb-4">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
            <p class="text-sm mb-4">Jumlah barang: <strong>{{ $category->items_count }}</strong></p>

            <h3 class="font-semibold text-slate-900 mb-2">Barang di kategori ini</h3>
            @forelse ($category->items as $item)
                <div class="activity-item">
                    <span class="activity-dot activity-dot-blue"></span>
                    <div class="flex-1"><div class="activity-label">{{ $item->name }}</div><div class="activity-meta">{{ $item->code }}</div></div>
                    <x-badge :status="$item->status" />
                </div>
            @empty
                <x-empty-state title="Belum ada barang" />
            @endforelse

            <div class="flex gap-2 mt-5 pt-4 border-t border-app-border">
                <x-button :href="route('admin.categories.edit', $category)" variant="outline" size="sm">Edit</x-button>
            </div>
        </x-card>
    </div>
@endsection
