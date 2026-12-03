@extends('layouts.app')
@section('title', 'Kelola Barang')
@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Kelola Barang</h1>
            <p class="text-sm text-app-muted">CRUD inventaris (khusus admin).</p>
        </div>
        <x-button :href="route('admin.items.create')">+ Tambah Barang</x-button>
    </div>

    <x-card class="mb-4">
        <form method="GET" action="{{ route('admin.items.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <x-label name="search">Cari nama/kode</x-label>
                <input type="search" name="search" value="{{ $search }}" class="form-input" placeholder="Nama atau kode...">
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
                <x-button :href="route('admin.items.index')" variant="outline">Reset</x-button>
            </div>
        </form>
    </x-card>

    <x-card>
        @if ($items->isEmpty())
            <x-empty-state title="Belum ada barang" :action="route('admin.items.create')" action-label="Tambah Barang" />
        @else
            <div class="table-wrapper">
<<<<<<< HEAD
                <table class="table" data-datatable>
                    <thead><tr><th data-orderable="false">Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Pemilik</th><th>Status</th><th>Peminjaman</th><th class="text-right" data-orderable="false">Aksi</th></tr></thead>
=======
                <table class="table">
                    <thead><tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Pemilik</th><th>Status</th><th>Peminjaman</th><th class="text-right">Aksi</th></tr></thead>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    @if ($item->photo)
                                        <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-10 h-10 rounded object-cover border border-app-border" onerror="this.style.display='none'">
                                    @else
                                        <span class="w-10 h-10 rounded bg-app-bg inline-flex items-center justify-center text-app-muted text-xs">—</span>
                                    @endif
                                </td>
                                <td><code class="text-xs bg-app-bg px-1.5 py-0.5 rounded">{{ $item->code }}</code></td>
                                <td class="font-semibold">{{ $item->name }}</td>
                                <td>{{ $item->category?->name }}</td>
                                <td>{{ $item->owner_name }}</td>
                                <td><x-badge :status="$item->status" /></td>
                                <td class="text-xs text-app-muted">{{ $item->loans_count }} total / {{ $item->active_loans_count }} aktif</td>
                                <td class="text-right whitespace-nowrap">
                                    <x-button :href="route('admin.items.show', $item)" variant="outline" size="sm">Lihat</x-button>
                                    <x-button :href="route('admin.items.edit', $item)" variant="outline" size="sm">Edit</x-button>
                                    <button type="button" class="btn btn-danger btn-sm" data-dialog-open="delete-item-{{ $item->id }}">Hapus</button>

                                    <x-confirm-modal
                                        id="delete-item-{{ $item->id }}"
                                        title="Hapus barang?"
<<<<<<< HEAD
                                        message="Barang '{{ $item->name }}' akan dikeluarkan dari katalog. Riwayat peminjaman tetap disimpan. Barang dengan pengajuan menunggu atau peminjaman aktif tidak dapat dihapus."
=======
                                        message="Barang '{{ $item->name }}' akan dihapus permanen. Barang yang masih dipinjam tidak dapat dihapus."
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                                        confirm-label="Ya, hapus"
                                        :action="route('admin.items.destroy', $item)"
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
            <div class="pagination">{{ $items->links() }}</div>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        @endif
    </x-card>
@endsection
