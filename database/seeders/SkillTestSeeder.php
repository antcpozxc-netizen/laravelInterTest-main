<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SkillTest;
use App\Models\InternProgram;

class SkillTestSeeder extends Seeder
{
    public function run(): void
    {
        $baseDescription = <<<EOT
Greeting from Vanness Plus Consulting Co., Ltd.

Please do the skill test by choosing at least one of the following topics:

1. Design the dashboard of applicants tracking in the sense of applying, rejected, accepted, interviewed.
2. Designing the dashboard of web or mobile application to show the status of applicants who applied the Internship Program with company.
3. Designing the dashboard of web or mobile application to submit the assignments in each subject to professor.
EOT;

        // ดึง InternPrograms ทั้งหมด และจัดกลุ่มตาม HR
        $programsByHr = InternProgram::all()->groupBy('hr_account_id');

        foreach ($programsByHr as $hrId => $programs) {
            $programs->take(3)->each(function ($program) use ($baseDescription, $hrId) {
                SkillTest::create([
                    'hr_account_id' => $hrId,
                    'program_id' => $program->id,
                    'test_name' => "UX/UI Designer Skill Test for Program {$program->id}",
                    'description' => $baseDescription,
                ]);
            });
        }
    }
}
