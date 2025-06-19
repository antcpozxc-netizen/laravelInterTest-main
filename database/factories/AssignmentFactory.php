<?php

namespace Database\Factories;

use App\Models\Intern;
use App\Models\HrAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'intern_id' => Intern::factory(),
            'hr_account_id' => HrAccount::factory(),
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'due_date' => now()->addDays(rand(1, 14)),
            'status' => 'Completed',
            'comment' => null,
        ];
    }
}
