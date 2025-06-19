<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OnboardingAgenda;

class OnboardingAgendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $scheduleId = 1; // ปรับตาม ID ที่คุณต้องการเชื่อมกับ onboarding_schedules

        OnboardingAgenda::insert([
            [
                'schedule_id' => $scheduleId,
                'start_time' => '08:00:00',
                'end_time' => '08:30:00',
                'activity' => '1st Day Orientation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'schedule_id' => $scheduleId,
                'start_time' => '08:30:00',
                'end_time' => '12:30:00',
                'activity' => 'On the job training',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'schedule_id' => $scheduleId,
                'start_time' => '12:30:00',
                'end_time' => '13:30:00',
                'activity' => 'Lunch',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'schedule_id' => $scheduleId,
                'start_time' => '13:30:00',
                'end_time' => '17:30:00',
                'activity' => 'On the job training',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'schedule_id' => $scheduleId,
                'start_time' => '17:30:00',
                'end_time' => '18:00:00',
                'activity' => 'Daily Update',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
