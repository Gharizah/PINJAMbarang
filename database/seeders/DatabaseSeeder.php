<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Urutan penting karena foreign key:
     * users -> categories -> items -> announcements -> loans -> activity_logs -> notifications
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ItemSeeder::class,
            AnnouncementSeeder::class,
            LoanSeeder::class,
            ActivityLogSeeder::class,
            NotificationSeeder::class,
        ]);

        $this->command?->info('Seed selesai.');
        $this->command?->info('Admin demo : username=admin  password='.UserSeeder::DEMO_PASSWORD);
        $this->command?->info('User demo  : username=siswa  password='.UserSeeder::DEMO_PASSWORD);
    }
}
