<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoanRequest;
use App\Models\Item;
use App\Models\Loan;
<<<<<<< HEAD
=======
use App\Models\User;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * User hanya dapat mengakses peminjaman miliknya sendiri.
 */
class LoanController extends Controller
{
    /**
     * Daftar peminjaman milik user yang sedang login.
     */
    public function index(Request $request): View
    {
<<<<<<< HEAD
=======
        $this->authorize('viewAny', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $loans = $request->user()
            ->loans()
            ->with(['item.category', 'approver'])
            ->latest()
<<<<<<< HEAD
            ->get();
=======
            ->paginate(15);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        return view('loans.index', ['loans' => $loans]);
    }

    /**
     * Form ajukan peminjaman. Hanya barang 'tersedia' yang ditampilkan; tetap aman untuk item lain.
     */
    public function create(Request $request): View
    {
<<<<<<< HEAD
=======
        $this->authorize('create', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $selectedItem = null;

        if ($request->filled('item')) {
            $selectedItem = Item::query()->with('category')->findOrFail($request->integer('item'));
        }

        return view('loans.create', [
            'item' => $selectedItem,
            'items' => Item::query()
                ->with('category')
                ->where('status', 'tersedia')
                ->orderBy('name')
                ->get(),
            'user' => $request->user(),
        ]);
    }

    /**
     * Simpan pengajuan peminjaman. Aman untuk status barang yang tidak tersedia.
     */
    public function store(LoanRequest $request): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('create', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $item = Item::query()->findOrFail($request->integer('item_id'));

        // Barang harus 'tersedia'; cegah pengajuan untuk barang dipinjam/rusak.
        if ($item->status !== 'tersedia') {
            return back()->with('error', 'Barang tidak tersedia untuk dipinjam.')->withInput();
        }

<<<<<<< HEAD
        $user = $request->user();
=======
        /** @var User $user */
        $user = $request->user();

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $loan = Loan::create([
            'loan_code' => $this->generateLoanCode(),
            'item_id' => $item->id,
            'user_id' => $user->id,
            'borrower_name' => $request->string('borrower_name')->value() ?: $user->name,
            'borrow_date' => $request->date('borrow_date'),
<<<<<<< HEAD
            'borrow_time' => $request->string('borrow_time')->value(),
            'return_date' => $request->date('return_date'),
            'return_time' => $request->string('return_time')->value(),
=======
            'return_date' => $request->date('return_date'),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'returned_at' => null,
            'purpose' => $request->string('purpose')->value(),
            'notes' => $request->string('notes')->value() ?: null,
            'responsibility' => $request->boolean('responsibility'),
            'status' => 'menunggu',
            'approved_by' => null,
        ]);

        return redirect()->route('loans.show', $loan)
            ->with('status', 'Pengajuan peminjaman dibuat, menunggu persetujuan admin.');
    }

    /**
     * Membatalkan peminjaman yang masih menunggu. Hanya pemilik (atau admin).
     */
<<<<<<< HEAD
    public function cancel(Request $request, Loan $loan): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && $loan->user_id !== $user->id) {
            abort(403);
        }
=======
    public function cancel(Loan $loan): RedirectResponse
    {
        $this->authorize('cancel', $loan);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        // Hanya peminjaman menunggu yang bisa dibatalkan.
        if ($loan->status !== 'menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus menunggu yang dapat dibatalkan.');
        }

        // Batalkan pengajuan; barang tidak berubah (masih tersedia).
        $loan->delete();

        return redirect()->route('loans.index')->with('status', 'Pengajuan peminjaman dibatalkan.');
    }

    /**
<<<<<<< HEAD
     * Detail peminjaman hanya untuk pemilik atau admin.
     */
    public function show(Request $request, Loan $loan): View
    {
        $user = $request->user();

        if (! $user->isAdmin() && $loan->user_id !== $user->id) {
            abort(403);
        }
=======
     * Detail satu peminjaman. Policy memastikan hanya pemilik (atau admin).
     */
    public function show(Loan $loan): View
    {
        $this->authorize('view', $loan);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        return view('loans.show', ['loan' => $loan->load(['item.category', 'approver', 'user'])]);
    }

    /**
     * Generate loan_code unik.
     */
    private function generateLoanCode(): string
    {
        do {
            $code = 'LN-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Loan::query()->where('loan_code', $code)->exists());

        return $code;
    }
}
