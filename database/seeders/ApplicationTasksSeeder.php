<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\ApplicationTask;

class ApplicationTasksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $applications = Application::all();

        foreach ($applications as $application) {
            $tasks = [
                'skill_test',
                'presentation',
                'video',
                'checklist',
                'registration',
                'document_from_university',  // ✅ เพิ่ม
                'acceptance_terms_form'      // ✅ เพิ่ม
            ];

            foreach ($tasks as $task) {
                ApplicationTask::firstOrCreate([
                    'application_id' => $application->id,
                    'task_name' => $task
                ], [
                    'status' => 'pending',
                    'due_date' => now()->addDays(3)
                ]);
            }
        }
    }
}
