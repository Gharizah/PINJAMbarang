@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
    <div class="mb-4"><x-button :href="route('loans.index')" variant="outline" size="sm">← Kembali</x-button></div>

    <x-card title="Peminjaman {{ $loan->loan_code }}" :subtitle="$loan->item?->name">
        <div class="flex items-center gap-2 mb-4"><x-badge :status="$loan->status" /></div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div><dt class="text-app-muted">Barang</dt><dd class="font-semibold">{{ $loan->item?->name }}</dd></div>
            <div><dt class="text-app-muted">Peminjam</dt><dd class="font-semibold">{{ $loan->borrower_name }}</dd></div>
<<<<<<< HEAD
            <div><dt class="text-app-muted">Tanggal dan Jam Pinjam</dt><dd class="font-semibold">{{ $loan->borrow_date?->format('d M Y') }}{{ $loan->borrow_time ? ' · '.substr($loan->borrow_time, 0, 5) : '' }}</dd></div>
            <div><dt class="text-app-muted">Tanggal dan Jam Kembali</dt><dd class="font-semibold">{{ $loan->return_date?->format('d M Y') }}{{ $loan->return_time ? ' · '.substr($loan->return_time, 0, 5) : '' }}</dd></div>
=======
            <div><dt class="text-app-muted">Tanggal Pinjam</dt><dd class="font-semibold">{{ $loan->borrow_date?->format('d M Y') }}</dd></div>
            <div><dt class="text-app-muted">Tanggal Kembali</dt><dd class="font-semibold">{{ $loan->return_date?->format('d M Y') }}</dd></div>
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            <div><dt class="text-app-muted">Dikembalikan</dt><dd class="font-semibold">{{ $loan->returned_at?->format('d M Y H:i') ?? '-' }}</dd></div>
            <div><dt class="text-app-muted">Disetujui oleh</dt><dd class="font-semibold">{{ $loan->approver?->name ?? '-' }}</dd></div>
            <div><dt class="text-app-muted">Tanggung Jawab</dt><dd class="font-semibold">{{ $loan->responsibility ? 'Ya' : 'Tidak' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-app-muted">Tujuan</dt><dd class="font-semibold">{{ $loan->purpose }}</dd></div>
            @if ($loan->notes)<div class="sm:col-span-2"><dt class="text-app-muted">Catatan</dt><dd class="font-semibold">{{ $loan->notes }}</dd></div>@endif
        </dl>
    </x-card>
@endsection
