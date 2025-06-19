<?php

namespace Database\Factories;

use App\Models\Intern;
use Illuminate\Database\Eloquent\Factories\Factory;

class TimesheetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'intern_id' => Intern::factory(),
            'date' => $this->faker->dateTimeBetween('-10 days', 'now')->format('Y-m-d'),
            'check_in' => '09:00',
            'check_out' => '17:00',
            'work_type' => $this->faker->randomElement(['onsite', 'remote']),
            'comment' => $this->faker->optional()->sentence,
        ];
    }
}

