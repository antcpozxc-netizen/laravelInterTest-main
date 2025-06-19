<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CalendarSeeder2025 extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            // ✅ January
            ['date' => '2025-01-01', 'type' => 'Holiday', 'description' => "New Year's Day"],
            ['date' => '2025-01-08', 'type' => 'Internship Onboard', 'description' => "Internship onboarding - Batch A"],
            ['date' => '2025-01-31', 'type' => 'Internship Offboard', 'description' => "Internship offboarding - Batch Dec 2024"],

            // ✅ February
            ['date' => '2025-02-14', 'type' => 'Holiday', 'description' => "Valentine's Day"],
            ['date' => '2025-02-17', 'type' => 'Internship Onboard', 'description' => "Internship onboarding - Batch B"],

            // ✅ March
            ['date' => '2025-03-06', 'type' => 'Holiday', 'description' => "Makha Bucha Day"],
            ['date' => '2025-03-28', 'type' => 'Internship Offboard', 'description' => "Internship offboarding - Batch A"],

            // ✅ April
            ['date' => '2025-04-06', 'type' => 'Holiday', 'description' => "Chakri Memorial Day"],
            ['date' => '2025-04-13', 'type' => 'Holiday', 'description' => "Songkran Festival"],
            ['date' => '2025-04-15', 'type' => 'Internship Onboard', 'description' => "Internship onboarding - Batch C"],

            // ✅ May
            ['date' => '2025-05-01', 'type' => 'Holiday', 'description' => "Labour Day"],
            ['date' => '2025-05-22', 'type' => 'Holiday', 'description' => "Visakha Bucha Day"],
            ['date' => '2025-05-30', 'type' => 'Internship Offboard', 'description' => "Internship offboarding - Batch B"],

            // ✅ June
            ['date' => '2025-06-05', 'type' => 'Holiday', 'description' => "HM Queen Suthida’s Birthday"],
            ['date' => '2025-06-13', 'type' => 'Holiday', 'description' => "Asalha Bucha Day"],
            ['date' => '2025-06-10', 'type' => 'Internship Onboard', 'description' => "Internship onboarding - Batch D"],
        ];

        // ✅ เพิ่ม weekend จาก 2025-01-01 ถึง 2025-06-30
        $start = Carbon::parse('2025-01-01');
        $end = Carbon::parse('2025-06-30');

        while ($start <= $end) {
            if ($start->isWeekend()) {
                $events[] = [
                    'date' => $start->toDateString(),
                    'type' => 'Weekend',
                    'description' => 'Weekend',
                ];
            }
            $start->addDay();
        }

        // ✅ ใส่ข้อมูลทั้งหมด โดยกำหนด hr_account_id = 2
        foreach ($events as $event) {
            DB::table('calendars')->insert([
                'date' => $event['date'],
                'type' => $event['type'],
                'description' => $event['description'],
                'hr_account_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
