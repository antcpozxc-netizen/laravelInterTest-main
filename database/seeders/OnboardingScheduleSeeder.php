<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OnboardingSchedule;
use Illuminate\Support\Carbon;

class OnboardingScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        OnboardingSchedule::create([
            'hr_account_id'     => 2,
            'application_id'    => 9,
            'title'             => 'Internship Orientation Day',
            'description'       => 'Welcome session for all new interns. Please arrive on time.',
            'type'              => 'onsite',
            'venue'             => 'Company HQ, Meeting Room A',
            'onboarding_date'   => Carbon::now()->addDays(3)->toDateString(),  // 2025-06-05
            'time'              => Carbon::createFromTime(9, 0, 0)->toTimeString(),  // 09:00:00
            'dress_code'        => 'Business Casual',
            'contact_person'    => 'HR Dept. (hr@example.com)',
            'status'            => 'pending',
            'is_confirmed'      => false,
            'confirmed_at'      => null,
        ]);
    }
}
