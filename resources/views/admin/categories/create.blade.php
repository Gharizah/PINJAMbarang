@extends('layouts.app')
@section('title', 'Kategori Baru')
@section('content')
    <div class="max-w-2xl">
        <x-card title="Kategori Baru" subtitle="Tambah kategori barang">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                @include('admin.categories._form', ['category' => null])
                <div class="flex gap-2">
                    <x-button type="submit">Simpan</x-button>
                    <x-button :href="route('admin.categories.index')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
