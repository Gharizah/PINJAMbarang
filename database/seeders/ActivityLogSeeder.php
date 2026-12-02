<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()->get();

        if ($users->isEmpty()) {
            return;
        }

        $users->each(function (User $user) {
            ActivityLog::factory()->for($user)->count(2)->create();
        });

        // Log contoh aktivitas spesifik.
        $first = $users->first();

        ActivityLog::create([
            'user_id' => $first->id,
            'title' => 'Login',
            'message' => "{$first->name} login ke aplikasi.",
        ]);
    }
}
