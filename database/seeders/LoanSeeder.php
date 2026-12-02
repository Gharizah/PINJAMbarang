<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $items = Item::query()->get();
        $activeUsers = User::query()->where('role', User::ROLE_USER)->where('is_active', true)->get();

        if ($items->isEmpty() || $activeUsers->isEmpty()) {
            return;
        }

        $approvedBy = $admin?->id;

        // === Loan milik akun demo 'siswa' ===
        $siswa = User::query()->where('username', 'siswa')->first();

        if ($siswa !== null) {
            Loan::factory()
                ->for($siswa, 'user')
                ->for($items->first())
                ->pending()
                ->create([
                    'loan_code' => 'LN-SISWA-001',
                    'borrower_name' => $siswa->name,
                    'purpose' => 'Peminjaman untuk praktikum.',
                ]);

            Loan::factory()
                ->for($siswa, 'user')
                ->for($items->get(1) ?? $items->first())
                ->create([
                    'loan_code' => 'LN-SISWA-002',
                    'borrower_name' => $siswa->name,
                    'status' => 'dipinjam',
                    'approved_by' => $approvedBy,
                    'purpose' => 'Presentasi kelas.',
                ]);
        }

        // === Status menunggu ===
        Loan::factory()
            ->for($activeUsers->random(), 'user')
            ->for($items->random())
            ->pending()
            ->count(3)
            ->create();

        // === Status dipinjam (disetujui admin) ===
        Loan::factory()
            ->for($activeUsers->random(), 'user')
            ->for($items->random())
            ->count(3)
            ->state(fn () => ['status' => 'dipinjam', 'approved_by' => $approvedBy, 'returned_at' => null])
            ->create();

        // === Status selesai (sudah kembali) ===
        Loan::factory()
            ->for($activeUsers->random(), 'user')
            ->for($items->random())
            ->count(3)
            ->state(fn () => ['status' => 'selesai', 'approved_by' => $approvedBy, 'returned_at' => now()->subDay()])
            ->create();

        // === Status ditolak ===
        Loan::factory()
            ->for($activeUsers->random(), 'user')
            ->for($items->random())
            ->count(2)
            ->state(fn () => ['status' => 'ditolak', 'approved_by' => $approvedBy, 'returned_at' => null])
            ->create();
    }
}
