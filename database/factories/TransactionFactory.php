<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'transaction_date' => fake()->dateTimeBetween('-5 months')->format('Y-m-d'),
            'type' => 'expense',
            'category' => 'Operasional',
            'description' => fake()->randomElement(['Pembelian alat tulis', 'Konsumsi rapat', 'Cetak spanduk']),
            'amount' => fake()->numberBetween(2, 10) * 5000,
        ];
    }
}
