<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'member_number' => fake()->unique()->numerify('AGT-#####'),
            'nim' => fake()->numerify('2402####'),
            'class_or_division' => fake()->randomElement(['TI 3A', 'TI 3B', 'Divisi Humas', 'Divisi Acara']),
            'whatsapp' => fake()->numerify('08##########'),
            'join_date' => fake()->dateTimeBetween('-1 year', '-6 months')->format('Y-m-d'),
            'status' => 'active',
        ];
    }
}
