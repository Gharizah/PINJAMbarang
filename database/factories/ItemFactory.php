<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'code' => 'ITM-'.Str::upper(Str::random(8)),
            'name' => fake()->words(3, true),
            'owner_name' => fake()->name(),
            'location' => fake()->optional()->word(),
            'description' => fake()->optional()->sentence(),
            'photo' => null,
            'status' => fake()->randomElement(['tersedia', 'dipinjam', 'rusak']),
        ];
    }

    /**
     * Indicate that the item is available.
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'tersedia',
        ]);
    }
}
