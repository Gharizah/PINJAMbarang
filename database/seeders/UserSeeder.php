<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Password demo yang bisa dicatat.
     */
    public const DEMO_PASSWORD = 'password';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // === Akun demonstrasi ===

        // Admin demo. username: admin | password: password
        User::factory()->guru()->admin()->active()->create([
            'username' => 'admin',
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'nis' => null,
            'class_unit' => null,
            'password' => self::DEMO_PASSWORD,
        ]);

        // Siswa demo. username: siswa | password: password
        User::factory()->siswa()->active()->create([
            'username' => 'siswa',
            'name' => 'Siswa Demo',
            'email' => 'siswa@example.com',
            'class_unit' => 'XII-1',
            'nis' => '2026000001',
            'password' => self::DEMO_PASSWORD,
        ]);

        // === Admin tambahan ===
        User::factory()->guru()->admin()->active()->count(1)->create();

        // === Siswa ===
        User::factory()->siswa()->active()->count(5)->create();

        // === Guru ===
        User::factory()->guru()->active()->count(3)->create();

        // === Satu contoh user nonaktif ===
        User::factory()->siswa()->inactive()->create([
            'username' => 'siswa_nonaktif',
            'email' => 'siswa_nonaktif@example.com',
        ]);
    }
}
