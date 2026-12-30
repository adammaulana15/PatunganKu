<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Member;

class DuesBillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'month' => now()->month,
            'year' => now()->year,
            'amount' => 20000,
            'due_date' => now()->endOfMonth()->toDateString(),
        ];
    }
}
