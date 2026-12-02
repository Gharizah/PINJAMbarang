<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Admin user management. Hanya admin (middleware 'admin').
 */
class UserController extends Controller
{
    /**
     * Daftar user + peminjaman count + pagination.
     */
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()
                ->withCount('loans')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    /**
     * Hapus user. Admin tidak boleh menghapus akun sendiri; user dengan riwayat peminjaman tidak dapat dihapus
     * (dan datanya tidak dihapus; tidak ada CASCADE/pemangkasan transaksi).
     */
    public function destroy(User $user): RedirectResponse
    {
        // Admin tidak boleh menghapus akunnya sendiri.
        if ((int) auth()->id() === (int) $user->getKey()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        // User::loans() -> jangan hapus user maupun data pinjamannya kalau ada riwayat peminjaman.
        if ($user->loans()->exists()) {
            return back()->with('error', 'User tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            // Fallback integritas DB (mis. restrictOnDelete / FK lain / trigger).
            return back()->with('error', 'User tidak dapat dihapus karena masih memiliki data terkait.');
        }

        return redirect()->route('admin.users.index')->with('status', 'User berhasil dihapus.');
    }
}
