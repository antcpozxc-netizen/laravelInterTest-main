<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HrAccount;
use App\Models\Intern;
use App\Models\InternProgram;
use App\Models\Application;
use App\Models\Assignment;
use App\Models\Timesheet;
use App\Models\Leave;
use App\Models\Payroll;
use App\Models\PackagePlan;
use App\Models\Supervisor;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // สร้าง HR 3 คน
        $hrs = HrAccount::factory()->count(3)->create();

        // สร้าง Intern 10 คน
        $interns = Intern::factory()->count(10)->create();

        // สร้าง InternProgram 6 รายการ เชื่อมกับ HR สุ่ม
        $hrs->each(function ($hr) {
            InternProgram::factory()->count(3)->create([
                'hr_account_id' => $hr->id,
            ]);
        });

        // สร้าง Application สุ่มเชื่อม intern/program
        // Application
        foreach ($interns as $intern) {
            $program = InternProgram::inRandomOrder()->first();

            if ($program) {
                Application::factory()->create([
                    'intern_id' => $intern->id,
                    'program_id' => $program->id,
                ]);
            }
        }


        // Assignment & Supervisor & Leave & Timesheet & Payroll
        foreach ($interns as $intern) {
            $hr = $hrs->random();

            Assignment::factory()->create([
                'intern_id' => $intern->id,
                'hr_account_id' => $hr->id,
            ]);

            Timesheet::factory()->count(3)->create([
                'intern_id' => $intern->id,
            ]);

            Leave::factory()->create([
                'intern_id' => $intern->id,
                'hr_account_id' => $hr->id,
            ]);

            Payroll::factory()->create([
                'intern_id' => $intern->id,
                'hr_account_id' => $hr->id,
            ]);

            Supervisor::factory()->create([
                'intern_id' => $intern->id,
                'hr_account_id' => $hr->id,
            ]);
        }

        // แพ็กเกจสำหรับ HR
        foreach ($hrs as $hr) {
            PackagePlan::factory()->create([
                'hr_account_id' => $hr->id,
            ]);
        }
    }
}
