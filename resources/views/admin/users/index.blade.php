<<<<<<< HEAD
@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Kelola Pengguna</h1>
        <p class="text-sm text-app-muted">Daftar akun pengguna. Akun dengan riwayat peminjaman tidak dapat dihapus.</p>
    </div>

    <x-card>
        @if ($users->isEmpty())
            <x-empty-state title="Belum ada pengguna" message="Akun yang terdaftar akan muncul di halaman ini." />
        @else
            <div class="table-wrapper">
                <table class="table" data-datatable>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Tipe</th>
                            <th>Role</th>
                            <th>Peminjaman</th>
                            <th>Status</th>
                            <th class="text-right" data-orderable="false">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="font-semibold">{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->user_type ? ucfirst($user->user_type) : '-' }}</td>
                                <td>{{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}</td>
                                <td>{{ $user->loans_count }}</td>
                                <td>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="text-right whitespace-nowrap">
                                    @if ((int) auth()->id() !== (int) $user->id)
                                        <button type="button" class="btn btn-danger btn-sm" data-dialog-open="delete-user-{{ $user->id }}">Hapus</button>

                                        <x-confirm-modal
                                            id="delete-user-{{ $user->id }}"
                                            title="Hapus pengguna?"
                                            message="Akun '{{ $user->name }}' akan dihapus permanen. Akun yang memiliki riwayat peminjaman tidak dapat dihapus."
                                            confirm-label="Ya, hapus"
                                            :action="route('admin.users.destroy', $user)"
                                            method="DELETE"
                                        />
                                    @else
                                        <span class="text-xs text-app-muted">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
@endsection
=======
@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Kelola Pengguna</h1>
        <p class="text-sm text-app-muted">Daftar akun pengguna. Akun dengan riwayat peminjaman tidak dapat dihapus.</p>
    </div>

    <x-card>
        @if ($users->isEmpty())
            <x-empty-state title="Belum ada pengguna" message="Akun yang terdaftar akan muncul di halaman ini." />
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Tipe</th>
                            <th>Role</th>
                            <th>Peminjaman</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="font-semibold">{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->user_type ? ucfirst($user->user_type) : '-' }}</td>
                                <td>{{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}</td>
                                <td>{{ $user->loans_count }}</td>
                                <td>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="text-right whitespace-nowrap">
                                    @if ((int) auth()->id() !== (int) $user->id)
                                        <button type="button" class="btn btn-danger btn-sm" data-dialog-open="delete-user-{{ $user->id }}">Hapus</button>

                                        <x-confirm-modal
                                            id="delete-user-{{ $user->id }}"
                                            title="Hapus pengguna?"
                                            message="Akun '{{ $user->name }}' akan dihapus permanen. Akun yang memiliki riwayat peminjaman tidak dapat dihapus."
                                            confirm-label="Ya, hapus"
                                            :action="route('admin.users.destroy', $user)"
                                            method="DELETE"
                                        />
                                    @else
                                        <span class="text-xs text-app-muted">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $users->links() }}</div>
        @endif
    </x-card>
@endsection
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
