<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::query()->get();

        if ($categories->isEmpty()) {
            return;
        }

        // Status yang disebar: tersedia, dipinjam, rusak.
        $statuses = ['tersedia', 'tersedia', 'tersedia', 'dipinjam', 'rusak'];

        $categories->each(function (Category $category, int $index) use ($statuses) {
            Item::factory()
                ->for($category)
                ->count(3)
                ->sequence(fn ($sequence) => ['status' => $statuses[($index + $sequence->index) % count($statuses)]])
                ->create();
        });

        // Beberapa barang eksplisit untuk demo.
        $first = $categories->first();

        Item::create([
            'category_id' => $first->id,
            'code' => 'PRJ-001',
            'name' => 'Proyektor Epson',
            'owner_name' => 'Lab Komputer',
            'location' => 'Ruang Lab A',
            'description' => 'Proyektor untuk presentasi.',
            'status' => 'tersedia',
        ]);

        Item::create([
            'category_id' => $first->id,
            'code' => 'MJ-001',
            'name' => 'Meja Lipat',
            'owner_name' => 'Perpustakaan',
            'location' => 'Gudang',
            'description' => 'Meja lipat portable.',
            'status' => 'tersedia',
        ]);
    }
}
