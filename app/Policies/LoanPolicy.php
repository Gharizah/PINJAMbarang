<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    /**
     * Admin dapat mengakses semua peminjaman.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /**
     * Determine whether the user can view any models.
     * Hasil query tetap di-scope hanya peminjaman milik user.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * User hanya boleh melihat peminjaman miliknya sendiri.
     */
    public function view(User $user, Loan $loan): bool
    {
        return $loan->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Loan $loan): bool
    {
        return $loan->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Loan $loan): bool
    {
        return $loan->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Loan $loan): bool
    {
        return $loan->user_id === $user->id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Loan $loan): bool
    {
        return false;
    }

    /**
     * Membatalkan peminjaman yang masih menunggu. Pemilik (atau admin); hanya status menunggu.
     */
    public function cancel(User $user, Loan $loan): bool
    {
        return $loan->user_id === $user->id && $loan->status === 'menunggu';
    }

    /**
     * Setujui peminjaman (admin). Hanya via before admin; non-admin false.
     */
    public function approve(User $user, Loan $loan): bool
    {
        return false;
    }

    /**
     * Tolak peminjaman (admin).
     */
    public function reject(User $user, Loan $loan): bool
    {
        return false;
    }

    /**
     * Proses pengembalian (admin).
     */
    public function processReturn(User $user, Loan $loan): bool
    {
        return false;
    }
}
