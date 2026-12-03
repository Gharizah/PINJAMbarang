@extends('layouts.app')
@section('title', 'Peminjaman Saya')
@section('content')
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Peminjaman Saya</h1>
            <p class="text-sm text-app-muted">Hanya peminjaman milik Anda.</p>
        </div>
        <x-button :href="route('loans.create')">+ Ajukan Peminjaman</x-button>
    </div>

    <x-card>
        @if ($loans->isEmpty())
            <x-empty-state title="Belum ada peminjaman" message="Peminjaman Anda akan muncul di sini." :action="route('catalog.index')" action-label="Ke Katalog" />
        @else
            <div class="table-wrapper">
<<<<<<< HEAD
                <table class="table" data-datatable>
                    <thead><tr><th>Kode</th><th>Barang</th><th>Peminjam</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th data-orderable="false"></th></tr></thead>
=======
                <table class="table">
                    <thead><tr><th>Kode</th><th>Barang</th><th>Peminjam</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th></th></tr></thead>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td class="font-semibold">{{ $loan->loan_code }}</td>
                                <td>{{ $loan->item?->name }}</td>
                                <td>{{ $loan->borrower_name }}</td>
<<<<<<< HEAD
                                <td>{{ $loan->borrow_date?->format('d M Y') }}{{ $loan->borrow_time ? ' · '.substr($loan->borrow_time, 0, 5) : '' }}</td>
                                <td>{{ $loan->return_date?->format('d M Y') }}{{ $loan->return_time ? ' · '.substr($loan->return_time, 0, 5) : '' }}</td>
=======
                                <td>{{ $loan->borrow_date?->format('d M Y') }}</td>
                                <td>{{ $loan->return_date?->format('d M Y') }}</td>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                                <td><x-badge :status="$loan->status" /></td>
                                <td class="text-right whitespace-nowrap">
                                    <x-button :href="route('loans.show', $loan)" variant="link" size="sm">Lihat</x-button>
                                    @if ($loan->status === 'menunggu')
                                        <button type="button" class="btn btn-danger btn-sm" data-dialog-open="cancel-loan-{{ $loan->id }}">Batalkan</button>
                                        <x-confirm-modal
                                            id="cancel-loan-{{ $loan->id }}"
                                            title="Batalkan pengajuan?"
                                            message="Pengajuan '{{ $loan->loan_code }}' akan dibatalkan."
                                            confirm-label="Ya, batalkan"
                                            :action="route('loans.cancel', $loan)"
                                            method="POST"
                                            variant="danger"
                                        />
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
