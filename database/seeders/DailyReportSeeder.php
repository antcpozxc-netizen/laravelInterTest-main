<?php

namespace Database\Seeders;


use App\Models\DailyReport;
use App\Models\DailyReportFile;
use App\Models\Intern;
use App\Models\Application;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DailyReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        for ($internId = 1; $internId <= 10; $internId++) {
            $intern = Intern::find($internId);
            if (!$intern) {
                $this->command->warn("⚠️ Intern ID $internId ไม่พบ ข้าม...");
                continue;
            }

            $application = Application::where('intern_id', $internId)->latest()->first();
            if (!$application) {
                $this->command->warn("⚠️ Intern ID $internId ไม่มี application ข้าม...");
                continue;
            }

            // ✅ สร้าง 2 วัน (เช่น วันที่ย้อนหลัง 2 วัน)
            for ($day = 1; $day <= 2; $day++) {
                $reportDate = now()->subDays($day)->format('Y-m-d');

                foreach (['morning', 'before_lunch', 'evening'] as $time) {
                    $report = DailyReport::create([
                        'intern_id' => $internId,
                        'application_id' => $application->id,
                        'title' => "Intern $internId - $time Report ($reportDate)",
                        'note' => "บันทึกของ Intern $internId ช่วง $time วันที่ $reportDate",
                        'report_time' => $time,
                        'created_at' => $reportDate,
                        'updated_at' => $reportDate,
                    ]);

                    // ✅ สร้างไฟล์แนบจำลอง
                    DailyReportFile::create([
                        'report_id' => $report->id,
                        'file_name' => "intern_{$internId}_{$time}_{$day}.pdf",
                        'file_path' => "daily_reports/intern_{$internId}_{$time}_{$day}.pdf",
                        'created_at' => $reportDate,
                        'updated_at' => $reportDate,
                    ]);
                }
            }
        }
    }
}
