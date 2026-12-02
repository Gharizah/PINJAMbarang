<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik & aksesoris'],
            ['name' => 'Furniture', 'slug' => 'furniture', 'description' => 'Meja, kursi, lemari'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Peralatan olahraga'],
            ['name' => 'Laboratorium', 'slug' => 'laboratorium', 'description' => 'Peralatan praktikum'],
            ['name' => 'Audio Visual', 'slug' => 'audio-visual', 'description' => 'Proyektor, speaker, kamera'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        // Tambahan kategori dummy.
        Category::factory()->count(3)->create();
    }
}
