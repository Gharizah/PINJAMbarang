@extends('layouts.app')
@section('title', 'Manajemen Peminjaman')
@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Manajemen Peminjaman</h1>
        <p class="text-sm text-app-muted">Semua pengajuan. Setujui, tolak, proses pengembalian. Khusus admin.</p>
    </div>

    <div class="mb-5 flex justify-end">
        <x-button :href="route('admin.loans.report')" variant="outline" size="sm">Laporan / Ekspor</x-button>
    </div>

    {{-- Status filter --}}
    <div class="filter-pills mb-5">
        <a href="{{ route('admin.loans.index', array_filter(['search' => $search])) }}" class="filter-pill {{ ! $status ? 'active' : '' }}">Semua</a>
        <a href="{{ route('admin.loans.index', array_filter(['search' => $search, 'status' => 'menunggu'])) }}" class="filter-pill {{ $status === 'menunggu' ? 'active' : '' }}">Menunggu ({{ $counts['menunggu'] }})</a>
        <a href="{{ route('admin.loans.index', array_filter(['search' => $search, 'status' => 'dipinjam'])) }}" class="filter-pill {{ $status === 'dipinjam' ? 'active' : '' }}">Dipinjam ({{ $counts['dipinjam'] }})</a>
        <a href="{{ route('admin.loans.index', array_filter(['search' => $search, 'status' => 'selesai'])) }}" class="filter-pill {{ $status === 'selesai' ? 'active' : '' }}">Selesai ({{ $counts['selesai'] }})</a>
        <a href="{{ route('admin.loans.index', array_filter(['search' => $search, 'status' => 'ditolak'])) }}" class="filter-pill {{ $status === 'ditolak' ? 'active' : '' }}">Ditolak ({{ $counts['ditolak'] }})</a>
    </div>

    <x-card>
        <form method="GET" action="{{ route('admin.loans.index') }}" class="mb-4">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari kode / peminjam / barang..." class="form-input sm:max-w-xs">
                <x-button type="submit" class="!justify-center">Cari</x-button>
            </div>
        </form>

        @if ($loans->isEmpty())
            <x-empty-state title="Tidak ada peminjaman" message="Belum ada pengajuan sesuai filter." />
        @else
            <div class="table-wrapper">
<<<<<<< HEAD
                <table class="table" data-datatable>
                    <thead><tr><th>Kode</th><th>Peminjam</th><th>Barang</th><th>Kategori</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th class="text-right" data-orderable="false">Aksi</th></tr></thead>
=======
                <table class="table">
                    <thead><tr><th>Kode</th><th>Peminjam</th><th>Barang</th><th>Kategori</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td class="font-semibold">{{ $loan->loan_code }}</td>
                                <td>{{ $loan->user?->name }}<div class="text-xs text-app-muted">{{ $loan->borrower_name }}</div></td>
                                <td>{{ $loan->item?->name }}</td>
                                <td>{{ $loan->item?->category?->name ?? '-' }}</td>
<<<<<<< HEAD
                                <td class="whitespace-nowrap">{{ $loan->borrow_date?->format('d M Y') }}{{ $loan->borrow_time ? ' · '.substr($loan->borrow_time, 0, 5) : '' }}</td>
                                <td class="whitespace-nowrap">{{ $loan->return_date?->format('d M Y') }}{{ $loan->return_time ? ' · '.substr($loan->return_time, 0, 5) : '' }}</td>
=======
                                <td class="whitespace-nowrap">{{ $loan->borrow_date?->format('d M Y') }}</td>
                                <td class="whitespace-nowrap">{{ $loan->return_date?->format('d M Y') }}</td>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                                <td><x-badge :status="$loan->status" /></td>
                                <td class="text-right whitespace-nowrap">
                                    @if ($loan->status === 'menunggu')
                                        <form method="POST" action="{{ route('admin.loans.approve', $loan) }}" style="display:inline">
                                            @csrf <x-button size="sm" variant="success" type="submit">Setujui</x-button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" style="display:inline">
                                            @csrf <x-button size="sm" variant="danger" type="submit">Tolak</x-button>
                                        </form>
                                    @elseif ($loan->status === 'dipinjam')
                                        <form method="POST" action="{{ route('admin.loans.return', $loan) }}" style="display:inline">
                                            @csrf <x-button size="sm" variant="navy" type="submit">Proses Pengembalian</x-button>
                                        </form>
                                    @else
                                        <span class="text-xs text-app-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
<<<<<<< HEAD
=======
            <div class="pagination">{{ $loans->links() }}</div>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        @endif
    </x-card>
@endsection
