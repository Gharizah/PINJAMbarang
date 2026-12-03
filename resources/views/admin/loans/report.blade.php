@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Laporan Peminjaman</h1>
            <p class="text-sm text-app-muted">Filter sama untuk web & ekspor. Khusus admin.</p>
        </div>
        <div class="flex gap-2">
            {{-- Ekspor membawa filter aktif --}}
            <x-button :href="route('admin.loans.report.excel', request()->query())" variant="success">Ekspor Excel</x-button>
            <x-button :href="route('admin.loans.report.pdf', request()->query())" variant="danger">Ekspor PDF</x-button>
        </div>
    </div>

    {{-- Filter --}}
    <x-card class="mb-4">
        <form method="GET" action="{{ route('admin.loans.report') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <x-label name="status">Status</x-label>
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $s)<option value="{{ $s }}" {{ $filters['status'] === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div><x-label name="from">Dari tanggal</x-label><input type="date" name="from" value="{{ $filters['from'] }}" class="form-input"></div>
            <div><x-label name="to">Sampai tanggal</x-label><input type="date" name="to" value="{{ $filters['to'] }}" class="form-input"></div>
            <div>
                <x-label name="category">Kategori barang</x-label>
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)<option value="{{ $category->id }}" {{ $filters['category'] === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>@endforeach
                </select>
            </div>
            <div><x-label name="search">Pencarian</x-label><input type="search" name="search" value="{{ $filters['search'] }}" placeholder="kode/peminjam/barang..." class="form-input"></div>
            <div class="sm:col-span-2 lg:col-span-5 flex gap-2">
                <x-button type="submit" class="!justify-center">Terapkan</x-button>
                <x-button :href="route('admin.loans.report')" variant="outline">Reset</x-button>
            </div>
        </form>
    </x-card>

    <x-card>
        @if ($loans->isEmpty())
            <x-empty-state title="Tidak ada data peminjaman" message="Sesuaikan filter." />
        @else
            <div class="table-wrapper">
<<<<<<< HEAD
                <table class="table" data-datatable>
=======
                <table class="table">
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                    <thead><tr>@foreach ($headings as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>@foreach ($row as $value)<td>{{ $value ?? '-' }}</td>@endforeach</tr>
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
