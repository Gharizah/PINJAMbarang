<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Loan;
<<<<<<< HEAD
=======
use App\Notifications\LoanNotification;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Admin loan management. Hanya admin.
 */
class LoanController extends Controller
{
    /**
<<<<<<< HEAD
     * Semua pengajuan + filter status + pencarian.
     */
    public function index(Request $request): View
    {
=======
     * Semua pengajuan + filter status + pencarian + pagination.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $status = $request->string('status')->value();
        $status = in_array($status, ['menunggu', 'dipinjam', 'selesai', 'ditolak'], true) ? $status : null;
        $search = $request->string('search')->trim()->value();

        $loans = Loan::query()
            ->with(['user', 'item.category', 'approver'])
            ->when($status, fn (Builder $query, string $value) => $query->where('status', $value))
            ->when($search, function (Builder $query, string $term) {
                $query->where(function (Builder $query) use ($term) {
                    $query->where('loan_code', 'like', "%{$term}%")
                        ->orWhere('borrower_name', 'like', "%{$term}%")
                        ->orWhereHas('item', fn (Builder $q) => $q->where('name', 'like', "%{$term}%")->orWhere('code', 'like', "%{$term}%"))
                        ->orWhereHas('user', fn (Builder $q) => $q->where('name', 'like', "%{$term}%")->orWhere('username', 'like', "%{$term}%"));
                });
            })
            ->latest()
<<<<<<< HEAD
            ->get();
=======
            ->paginate(15)
            ->withQueryString();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        return view('admin.loans.index', [
            'loans' => $loans,
            'status' => $status,
            'search' => $search,
            'counts' => [
                'menunggu' => Loan::where('status', 'menunggu')->count(),
                'dipinjam' => Loan::where('status', 'dipinjam')->count(),
                'selesai' => Loan::where('status', 'selesai')->count(),
                'ditolak' => Loan::where('status', 'ditolak')->count(),
            ],
        ]);
    }

    /**
     * Setujui peminjaman (menunggu -> dipinjam) dalam SATU database transaction.
     *
<<<<<<< HEAD
     * Atomic: loan->dipinjam + approved_by + item->dipinjam + activity log.
=======
     * Atomic: loan->dipinjam + approved_by + item->dipinjam + activity log + notification.
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
     * Jika proses kedua/langkah berikutnya gagal, SEMUA perubahan dibatalkan (rollback).
     */
    public function approve(Request $request, Loan $loan): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('approve', $loan);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        if ($loan->status !== 'menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus menunggu yang dapat disetujui.');
        }

        DB::transaction(function () use ($request, $loan): void {
            // 1. ubah status loan menjadi dipinjam + simpan approved_by
            $loan->update([
                'status' => 'dipinjam',
                'approved_by' => $request->user()->id,
            ]);

            // 2. ubah status item menjadi dipinjam
            $item = $loan->item()->first();
            $item?->update(['status' => 'dipinjam']);

            // 3. buat activity log
            ActivityLog::create([
                'user_id' => $request->user()->id,
                'title' => 'Peminjaman disetujui',
                'message' => "Peminjaman {$loan->loan_code} disetujui; barang ".($item?->name ?? '').' jadi dipinjam.',
            ]);

<<<<<<< HEAD
=======
            // 4. buat notification (synchronous database channel, ikut transaction)
            $loan->user?->notifyNow(new LoanNotification(
                $loan->fresh() ?? $loan,
                'loan.approved',
                "Peminjaman {$loan->loan_code} Anda disetujui.",
            ));
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        });

        return back()->with('status', "Peminjaman {$loan->loan_code} disetujui.");
    }

    /**
     * Proses pengembalian (dipinjam -> selesai) dalam SATU database transaction.
     *
<<<<<<< HEAD
     * Atomic: loan->selesai + returned_at + item->tersedia + activity log.
=======
     * Atomic: loan->selesai + returned_at + item->tersedia + activity log + notification.
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
     * Jika proses kedua/langkah berikutnya gagal, SEMUA perubahan dibatalkan (rollback).
     */
    public function returnLoan(Request $request, Loan $loan): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('processReturn', $loan);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        if ($loan->status !== 'dipinjam') {
            return back()->with('error', 'Hanya peminjaman berstatus dipinjam yang dapat diproses pengembaliannya.');
        }

        DB::transaction(function () use ($request, $loan): void {
            // 1. ubah status loan menjadi selesai + isi returned_at
            $loan->update([
                'status' => 'selesai',
                'returned_at' => now(),
            ]);

            // 2. ubah status item menjadi tersedia
            $item = $loan->item()->first();
            $item?->update(['status' => 'tersedia']);

            // 3. buat activity log
            ActivityLog::create([
                'user_id' => $request->user()->id,
                'title' => 'Pengembalian diproses',
                'message' => "Pengembalian {$loan->loan_code} diproses; barang ".($item?->name ?? '').' kembali tersedia.',
            ]);

<<<<<<< HEAD
=======
            // 4. buat notification (synchronous database channel, ikut transaction)
            $loan->user?->notifyNow(new LoanNotification(
                $loan->fresh() ?? $loan,
                'loan.returned',
                "Pengembalian {$loan->loan_code} Anda diproses.",
            ));
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        });

        return back()->with('status', "Pengembalian {$loan->loan_code} diproses.");
    }

    /**
     * Tolak peminjaman: menunggu -> ditolak; barang tetap tersedia; approved_by admin.
     */
    public function reject(Request $request, Loan $loan): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('reject', $loan);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        if ($loan->status !== 'menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus menunggu yang dapat ditolak.');
        }

        $loan->update([
            'status' => 'ditolak',
            'approved_by' => $request->user()->id,
        ]);

        return back()->with('status', "Peminjaman {$loan->loan_code} ditolak.");
    }
}
