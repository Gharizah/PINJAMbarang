<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\LoanReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
<<<<<<< HEAD
=======
use App\Http\Controllers\AnnouncementController;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // Dashboard user
    Route::get('dashboard', DashboardController::class)->name('dashboard');

<<<<<<< HEAD
    // User hanya melihat peminjaman miliknya melalui query yang di-scope.
=======
    // User hanya peminjaman miliknya (Policy LoanPolicy + scope query)
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    Route::get('loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('loans', [LoanController::class, 'store'])->name('loans.store');
    Route::post('loans/{loan}/cancel', [LoanController::class, 'cancel'])->name('loans.cancel');
    Route::get('loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

    // Katalog barang (lihat; CRUD admin)
    Route::get('katalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('katalog/{item}', [CatalogController::class, 'show'])->name('catalog.show');

<<<<<<< HEAD
=======
    // Pengumuman
    Route::get('announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    // Profil
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        // CRUD barang (Item) milik admin
        Route::resource('items', ItemController::class);

        // Data master kategori (admin) — route resource penuh
        Route::resource('categories', CategoryController::class);

        // Manajemen pengguna
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Manajemen peminjaman (admin): semua pengajuan, setujui, tolak, proses pengembalian, riwayat
        Route::get('loans', [AdminLoanController::class, 'index'])->name('loans.index');

        // Laporan peminjaman + ekspor Excel/PDF (hanya admin, filter identik)
        Route::get('loans/report', [LoanReportController::class, 'index'])->name('loans.report');
        Route::get('loans/report/excel', [LoanReportController::class, 'exportExcel'])->name('loans.report.excel');
        Route::get('loans/report/pdf', [LoanReportController::class, 'exportPdf'])->name('loans.report.pdf');
        Route::post('loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');
        Route::post('loans/{loan}/return', [AdminLoanController::class, 'returnLoan'])->name('loans.return');
    });
});
