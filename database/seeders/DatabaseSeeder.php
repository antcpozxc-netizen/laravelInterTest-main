<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
             AdminUserSeeder::class,
             DemoDataSeeder::class,
             ApplicationTasksSeeder::class
        ]);

        $this->call(CalendarSeeder2025::class);
        $this->call(DailyReportSeeder::class);
        $this->call(OnboardingScheduleSeeder::class);
        $this->call(OnboardingAgendaSeeder::class);
        $this->call(SkillTestSeeder::class);
    }
}
