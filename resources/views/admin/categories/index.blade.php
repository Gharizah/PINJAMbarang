@extends('layouts.app')
@section('title', 'Pengaturan Kategori')
@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Pengaturan Kategori</h1>
            <p class="text-sm text-app-muted">Data master kategori barang. Khusus admin.</p>
        </div>
        <x-button :href="route('admin.categories.create')">+ Kategori Baru</x-button>
    </div>

    <x-card>
        {{-- Pencarian --}}
        <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-4 flex flex-col sm:flex-row gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama / slug / deskripsi..." class="form-input sm:max-w-xs">
            <div class="flex gap-2">
                <x-button type="submit" class="!justify-center">Cari</x-button>
                @if ($search)<x-button :href="route('admin.categories.index')" variant="outline">Reset</x-button>@endif
            </div>
        </form>

        @if ($categories->isEmpty())
            <x-empty-state title="Kategori tidak ditemukan" message="Coba kata kunci lain atau buat kategori baru." :action="route('admin.categories.create')" action-label="Buat Kategori" />
        @else
            <div class="table-wrapper">
<<<<<<< HEAD
                <table class="table" data-datatable>
                    <thead><tr><th>Nama</th><th>Slug</th><th>Barang</th><th>Deskripsi</th><th class="text-right" data-orderable="false">Aksi</th></tr></thead>
=======
                <table class="table">
                    <thead><tr><th>Nama</th><th>Slug</th><th>Barang</th><th>Deskripsi</th><th class="text-right">Aksi</th></tr></thead>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="font-semibold"><a href="{{ route('admin.categories.show', $category) }}" class="hover:underline">{{ $category->name }}</a></td>
                                <td><code class="text-xs bg-app-bg px-1.5 py-0.5 rounded">{{ $category->slug }}</code></td>
                                <td>{{ $category->items_count }}</td>
                                <td class="text-app-muted">{{ $category->description ? \Illuminate\Support\Str::limit($category->description, 50) : '-' }}</td>
                                <td class="text-right whitespace-nowrap">
                                    <x-button :href="route('admin.categories.show', $category)" variant="outline" size="sm">Lihat</x-button>
                                    <x-button :href="route('admin.categories.edit', $category)" variant="outline" size="sm">Edit</x-button>
                                    <button type="button" class="btn btn-danger btn-sm" data-dialog-open="delete-category-{{ $category->id }}">Hapus</button>

                                    <x-confirm-modal
                                        id="delete-category-{{ $category->id }}"
                                        title="Hapus kategori?"
                                        message="Kategori '{{ $category->name }}' akan dihapus permanen. Kategori yang masih dipakai barang tidak dapat dihapus."
                                        confirm-label="Ya, hapus"
                                        :action="route('admin.categories.destroy', $category)"
                                        method="DELETE"
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
<<<<<<< HEAD
=======
            {{-- Pagination --}}
            <div class="pagination">{{ $categories->links() }}</div>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        @endif
    </x-card>
@endsection
