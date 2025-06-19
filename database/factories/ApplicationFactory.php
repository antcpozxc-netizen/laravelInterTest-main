<?php

namespace Database\Factories;

use App\Models\Intern;
use App\Models\InternProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'intern_id' => Intern::factory(),
            'program_id' => InternProgram::factory(),
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(30),
            'internship_type' => $this->faker->randomElement(['onsite', 'remote', 'hybrid']),
            'resume_file' => 'resumes/demo.pdf',
            'portfolio_file' => null,
            'status' => 'pending',
            'application_id' => $this->faker->unique()->numerify('#########'),
            'submitted_at' => now(),
        ];
    }
}

