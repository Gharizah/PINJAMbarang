@extends('layouts.app')
@section('title', 'Profil')
@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Info akun --}}
        <x-card>
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-brand-accent text-white flex items-center justify-center text-2xl font-bold mb-3">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="font-bold text-slate-900">{{ $user->name }}</div>
                <div class="text-sm text-app-muted">{{ '@'.$user->username }}</div>
                <div class="flex gap-2 mt-3">
                    <x-badge :status="$user->role" />
                    <x-badge :status="$user->user_type" />
                </div>
                <div class="mt-2"><x-badge :status="$user->is_active ? 'aktif' : 'nonaktif'" /></div>
                <div class="mt-4 grid grid-cols-2 gap-3 w-full text-sm">
                    <div class="rounded-lg bg-app-bg p-3"><div class="text-app-muted text-xs">Peminjaman</div><div class="font-bold">{{ $loanCount }}</div></div>
                    <div class="rounded-lg bg-app-bg p-3"><div class="text-app-muted text-xs">Role</div><div class="font-bold">{{ $user->role }}</div></div>
                </div>
            </div>
        </x-card>

        {{-- Form edit --}}
        <div class="lg:col-span-2">
            <x-card title="Informasi Profil" subtitle="Perbarui data akun Anda">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4">
                        <x-input name="name" label="Nama" :value="$user->name" required />
                        <x-input name="email" type="email" label="Email" :value="$user->email" required />
                        <x-input name="phone" label="Telepon" :value="$user->phone" />
                        <x-input name="class_unit" label="Rombel" :value="$user->class_unit" />
                        <x-input name="nis" label="NIS" :value="$user->nis" />
                    </div>

                    {{-- readonly info --}}
                    <div class="rounded-lg bg-app-bg p-3 text-sm text-app-muted mb-4">
                        Username: <strong class="text-slate-700">{{ $user->username }}</strong> ·
                        Role: <strong class="text-slate-700">{{ $user->role }}</strong> ·
                        Status: <strong class="text-slate-700">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</strong>
                    </div>

                    <x-button type="submit">Simpan Perubahan</x-button>
                </form>
            </x-card>
        </div>
    </div>
@endsection
