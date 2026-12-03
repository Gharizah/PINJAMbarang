@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('content')
    <div class="max-w-2xl">
        <div class="mb-4"><x-button :href="route('catalog.index')" variant="outline" size="sm">← Katalog</x-button></div>

        <x-card title="Ajukan Peminjaman" subtitle="Pengajuan akan berstatus menunggu persetujuan admin.">
            <x-flash />

            <form method="POST" action="{{ route('loans.store') }}">
                @csrf

                @if ($item)
                    {{-- Barang dari katalog --}}
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                    <div class="rounded-lg bg-app-bg p-3 mb-4 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $item->name }}</div>
                            <div class="text-xs text-app-muted">{{ $item->code }} · {{ $item->category?->name }}</div>
                        </div>
                        <x-badge :status="$item->status" />
                    </div>
                    @error('item_id')<p class="form-error mb-4">{{ $message }}</p>@enderror
                @else
                    <x-select
                        name="item_id"
                        label="Barang"
                        :options="$items->mapWithKeys(fn ($i) => [$i->id => $i->name.' ('.$i->code.')'])->toArray()"
                        required
                        placeholder="Pilih barang..."
                    />
                @endif

                @php $unavailable = $item && $item->status !== 'tersedia'; @endphp
                @if ($unavailable)
                    <div class="alert alert-warning mb-4">Barang ini tidak tersedia ({{ $item->status }}). Pengajuan tidak dapat dilanjutkan.</div>
                @endif

                <x-input name="borrower_name" label="Nama Peminjam" :value="old('borrower_name', $user->name)" required maxlength="100" />

                <x-textarea name="purpose" label="Tujuan Peminjaman" required rows="3" placeholder="Jelaskan tujuan..." />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4">
<<<<<<< HEAD
                    <div>
                        <x-input name="borrow_date" type="date" label="Tanggal Pinjam" :value="old('borrow_date', now()->toDateString())" required />
                        <x-input name="borrow_time" type="time" label="Jam Pinjam" :value="old('borrow_time', now()->format('H:i'))" required />
                    </div>
                    <div>
                        <x-input name="return_date" type="date" label="Tanggal Kembali" :value="old('return_date', now()->addWeek()->toDateString())" required />
                        <x-input name="return_time" type="time" label="Jam Kembali" :value="old('return_time', now()->addWeek()->format('H:i'))" required />
                    </div>
=======
                    <x-input name="borrow_date" type="date" label="Tanggal Pinjam" :value="old('borrow_date', now()->toDateString())" required />
                    <x-input name="return_date" type="date" label="Tanggal Kembali" :value="old('return_date', now()->addWeek()->toDateString())" required />
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                </div>

                <x-textarea name="notes" label="Catatan" rows="2" />

                <label class="flex items-start gap-2 mb-5 text-sm text-slate-600">
                    <input type="hidden" name="responsibility" value="0">
                    <input type="checkbox" name="responsibility" value="1" class="mt-0.5 rounded border-app-border" {{ old('responsibility', '1') == '1' ? 'checked' : '' }}>
                    Saya bertanggung jawab atas barang ini dan akan mengembalikannya dalam kondisi baik.
                </label>

                <div class="flex gap-2">
                    <x-button type="submit" :disabled="$unavailable">Ajukan Peminjaman</x-button>
                    <x-button :href="route('catalog.index')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
