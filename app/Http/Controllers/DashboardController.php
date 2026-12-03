<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman dashboard user.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $loans = $user->loans()
            ->with(['item.category', 'approver'])
            ->latest()
            ->get();

        return view('dashboard', [
            'user' => $user,

            // Barang tersedia (eager loading kategori)
            'itemsAvailableCount' => Item::query()->where('status', 'tersedia')->count(),

            // Peminjaman aktif milik user
            'activeLoanCount' => $user->loans()->where('status', 'dipinjam')->count(),

            // Riwayat peminjaman
            'loanHistory' => $loans,
            'loanHistoryCount' => $loans->count(),

        ]);
    }
}
