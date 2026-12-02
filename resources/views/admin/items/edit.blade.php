@extends('layouts.app')
@section('title', 'Edit Barang')
@section('content')
    <div class="max-w-2xl">
        <x-card title="Edit Barang" :subtitle="$item->name">
            <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.items._form', ['item' => $item])
                <div class="flex gap-2">
                    <x-button type="submit">Update</x-button>
                    <x-button :href="route('admin.items.index')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
