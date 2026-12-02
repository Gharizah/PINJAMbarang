@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('content')
    <div class="max-w-2xl">
        <x-card title="Tambah Barang" subtitle="Barang baru (khusus admin)">
            {{-- enctype untuk upload foto --}}
            <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.items._form', ['item' => null])
                <div class="flex gap-2">
                    <x-button type="submit">Simpan</x-button>
                    <x-button :href="route('admin.items.index')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
