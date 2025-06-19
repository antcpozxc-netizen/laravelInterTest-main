<?php

namespace Database\Factories;

use App\Models\HrAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackagePlanFactory extends Factory
{
    public function definition(): array
    {
        $duration = $this->faker->randomElement([1, 3, 6, 12]);

        return [
            'hr_account_id' => HrAccount::factory(),
            'plan_type' => $this->faker->randomElement(['free', 'standard', 'premium']),
            'price' => $this->faker->randomElement([0, 199, 599]),
            'duration_months' => $duration,
            'start_date' => now(),
            'end_date' => now()->addMonths($duration),
            'status' => 'active',
        ];
    }
}

