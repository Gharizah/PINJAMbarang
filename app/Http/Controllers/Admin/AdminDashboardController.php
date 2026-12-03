<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
=======
use App\Models\Announcement;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Halaman dashboard admin. Hanya admin (middleware + route) yang bisa masuk.
     */
    public function __invoke(Request $request): View
    {
        $itemCounts = Item::query()
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw("SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) AS tersedia")
            ->selectRaw("SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS dipinjam")
            ->selectRaw("SUM(CASE WHEN status = 'rusak' THEN 1 ELSE 0 END) AS rusak")
            ->first();

        $loanCounts = Loan::query()
            ->selectRaw("SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) AS menunggu")
            ->selectRaw("SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS dipinjam")
            ->selectRaw("SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) AS selesai")
            ->selectRaw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) AS ditolak")
            ->first();

        return view('admin.dashboard', [
            'user' => $request->user(),

            // Pengguna
            'userCount' => User::count(),

            // Kategori
            'categoryCount' => Category::count(),

            // Barang
            'itemCount' => (int) ($itemCounts->total ?? 0),
            'itemAvailableCount' => (int) ($itemCounts->tersedia ?? 0),
            'itemBorrowedCount' => (int) ($itemCounts->dipinjam ?? 0),
            'itemDamagedCount' => (int) ($itemCounts->rusak ?? 0),

            // Peminjaman
            'loanPendingCount' => (int) ($loanCounts->menunggu ?? 0),
            'loanActiveCount' => (int) ($loanCounts->dipinjam ?? 0),
            'loanCompletedCount' => (int) ($loanCounts->selesai ?? 0),
            'loanRejectedCount' => (int) ($loanCounts->ditolak ?? 0),
            'loanCount' => Loan::count(),

<<<<<<< HEAD
=======
            // Pengumuman
            'announcementCount' => Announcement::count(),

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            // Chart.js data
            'loanStatusLabels' => ['menunggu', 'dipinjam', 'selesai', 'ditolak'],
            'loanStatusValues' => [
                (int) ($loanCounts->menunggu ?? 0),
                (int) ($loanCounts->dipinjam ?? 0),
                (int) ($loanCounts->selesai ?? 0),
                (int) ($loanCounts->ditolak ?? 0),
            ],
            'itemStatusLabels' => ['tersedia', 'dipinjam', 'rusak'],
            'itemStatusValues' => [
                (int) ($itemCounts->tersedia ?? 0),
                (int) ($itemCounts->dipinjam ?? 0),
                (int) ($itemCounts->rusak ?? 0),
            ],

            // Pengajuan terbaru (eager loading user, item, approver + kategori barang)
            'recentLoans' => Loan::query()
                ->with(['user', 'item.category', 'approver'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
