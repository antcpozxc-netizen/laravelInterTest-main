<?php

namespace Database\Factories;

use App\Models\Leave;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class LeaveFactory extends Factory
{
    protected $model = Leave::class;

    public function definition(): array
    {
        $from = Carbon::now()->addDays(rand(1, 3));
        $to = (clone $from)->addDays(rand(1, 5));

        return [
            'intern_id'      => 1, // ✅ override ใน seeder
            'hr_account_id'  => 1, // ✅ override ใน seeder
            'date_from'      => $from->toDateString(),
            'date_to'        => $to->toDateString(),
            'reason'         => $this->faker->sentence,
            'status'         => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'leave_type'     => $this->faker->randomElement(['Sick Leave', 'Business', 'Vacation', 'Other']),
            'created_at'     => now(),
            'updated_at'     => now(),
        ];
    }
}
