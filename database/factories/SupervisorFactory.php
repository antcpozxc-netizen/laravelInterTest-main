<?php

namespace Database\Factories;

use App\Models\HrAccount;
use App\Models\Intern;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class SupervisorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'hr_account_id' => HrAccount::factory(), // or override in Seeder
            'intern_id'     => Intern::factory(),     // or override in Seeder

            'first_name'    => $this->faker->firstName,
            'last_name'     => $this->faker->lastName,
            'position'      => $this->faker->jobTitle,
            'team'          => $this->faker->word,
            'phone_number'  => $this->faker->phoneNumber,
            'line_id'       => $this->faker->userName,
            'email'         => $this->faker->unique()->safeEmail,
            'password'      => bcrypt('password'), // default hash for login testing
            'provider'      => null,
            'provider_id'   => null,
            'avatar_url'    => $this->faker->imageUrl(200, 200, 'people'),
            'created_at'    => now(),
            'updated_at'    => now(),
        ];
    }
}
