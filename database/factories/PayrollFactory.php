<?php

namespace Database\Factories;

use App\Models\Intern;
use App\Models\HrAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class PayrollFactory extends Factory
{
    public function definition(): array
    {
        $remote = rand(0, 10);
        $onsite = rand(0, 10);
        $total = ($remote + $onsite) * 200;

        return [
            'intern_id' => Intern::factory(),
            'hr_account_id' => HrAccount::factory(),
            'work_days_remote' => $remote,
            'work_days_onsite' => $onsite,
            'total_amount' => $total,
            'payment_status' => 'unpaid',
            'payment_date' => null,
        ];
    }
}

