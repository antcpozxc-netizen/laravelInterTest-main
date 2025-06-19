<?php

namespace Database\Factories;

use App\Models\HrAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class InternProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'hr_account_id' => HrAccount::factory(), // หรือ random id ถ้ามีอยู่แล้ว
            'title' => $this->faker->jobTitle,
            'description' => $this->faker->paragraph,
            'location' => $this->faker->city,
            'open_date' => now()->subDays(rand(1, 5)),
            'close_date' => now()->addDays(rand(10, 30)),
            'total_positions' => rand(1, 5),
            'category' => $this->faker->randomElement(['IT', 'Marketing', 'Finance', 'Design']),
            'status' => 'open',
        ];
    }
}

