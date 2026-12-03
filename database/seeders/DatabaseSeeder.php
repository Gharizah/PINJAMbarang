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
<<<<<<< HEAD
     * users -> categories -> items -> loans -> activity_logs
=======
     * users -> categories -> items -> announcements -> loans -> activity_logs -> notifications
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ItemSeeder::class,
<<<<<<< HEAD
            LoanSeeder::class,
            ActivityLogSeeder::class,
=======
            AnnouncementSeeder::class,
            LoanSeeder::class,
            ActivityLogSeeder::class,
            NotificationSeeder::class,
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        ]);

        $this->command?->info('Seed selesai.');
        $this->command?->info('Admin demo : username=admin  password='.UserSeeder::DEMO_PASSWORD);
        $this->command?->info('User demo  : username=siswa  password='.UserSeeder::DEMO_PASSWORD);
    }
}
