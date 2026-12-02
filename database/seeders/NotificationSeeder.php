<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotificationSeeder extends Seeder
{
    /**
     * Seed notifications (channel 'database', tabel `notifications`, Notifiable).
     * Tidak menambah folder app/Notifications; `type` menunjuk kelas notification konseptual.
     */
    public function run(): void
    {
        $now = now();

        $users = User::query()->where('is_active', true)->get();

        if ($users->isEmpty()) {
            return;
        }

        $rows = [];

        $users->each(function (User $user) use (&$rows, $now) {
            $rows[] = [
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\LoanNotification',
                'notifiable_type' => $user->getMorphClass(),
                'notifiable_id' => $user->id,
                'data' => json_encode([
                    'title' => 'Selamat datang',
                    'message' => "Halo {$user->name}, akun Anda sudah aktif.",
                ]),
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        });

        // Notifikasi peminjaman untuk pemilik loan.
        Loan::query()->with('user')->get()->each(function (Loan $loan) use (&$rows, $now) {
            if ($loan->user === null) {
                return;
            }

            $rows[] = [
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\LoanNotification',
                'notifiable_type' => $loan->user->getMorphClass(),
                'notifiable_id' => $loan->user->id,
                'data' => json_encode([
                    'title' => 'Status peminjaman',
                    'loan_code' => $loan->loan_code,
                    'status' => $loan->status,
                    'message' => "Peminjaman {$loan->loan_code} berstatus {$loan->status}.",
                ]),
                'read_at' => $loan->status === 'selesai' ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        });

        DB::table('notifications')->insert($rows);
    }
}
