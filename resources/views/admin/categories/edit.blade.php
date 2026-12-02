@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
    <div class="max-w-2xl">
        <x-card title="Edit Kategori" :subtitle="$category->name">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('admin.categories._form', ['category' => $category])
                <div class="flex gap-2">
                    <x-button type="submit">Update</x-button>
                    <x-button :href="route('admin.categories.index')" variant="outline">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
