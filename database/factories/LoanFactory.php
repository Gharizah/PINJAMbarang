<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'loan_code' => 'LN-'.Str::upper(Str::random(8)),
            'item_id' => Item::factory(),
            'user_id' => User::factory(),
            'borrower_name' => fake()->name(),
            'borrow_date' => fake()->dateTimeBetween('-1 week', 'now')->format('Y-m-d'),
<<<<<<< HEAD
            'borrow_time' => '09:00:00',
            'return_date' => fake()->dateTimeBetween('now', '+2 weeks')->format('Y-m-d'),
            'return_time' => '17:00:00',
=======
            'return_date' => fake()->dateTimeBetween('now', '+2 weeks')->format('Y-m-d'),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'returned_at' => null,
            'purpose' => fake()->sentence(),
            'notes' => fake()->optional()->sentence(),
            'responsibility' => fake()->boolean(),
            'status' => fake()->randomElement(['menunggu', 'dipinjam', 'selesai', 'ditolak']),
            'approved_by' => null,
        ];
    }

    /**
     * Indicate that the loan is awaiting approval.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'menunggu',
            'approved_by' => null,
        ]);
    }

    /**
     * Indicate that the loan has been approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dipinjam',
            'approved_by' => User::factory(),
        ]);
    }
}
