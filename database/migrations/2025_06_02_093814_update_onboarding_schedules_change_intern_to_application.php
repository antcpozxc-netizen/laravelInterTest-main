<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ❗ ถ้าเป็น sqlite ให้ข้าม migration นี้ไปเลย
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('onboarding_schedules', function (Blueprint $table) {
            // ลบ foreign key เดิม (ถ้ามี)
            if (Schema::hasColumn('onboarding_schedules', 'intern_id')) {
                $table->dropForeign(['intern_id']);
                $table->dropColumn('intern_id');
            }

            // เพิ่ม application_id และกำหนด foreign key ใหม่
            $table->unsignedBigInteger('application_id')->after('hr_account_id');
            $table->foreign('application_id')
                  ->references('id')
                  ->on('applications')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ❗ ถ้าเป็น sqlite ให้ข้ามเหมือนกัน
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('onboarding_schedules', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
            $table->dropColumn('application_id');

            $table->unsignedBigInteger('intern_id')->nullable();
            $table->foreign('intern_id')
                  ->references('id')
                  ->on('interns')
                  ->onDelete('cascade');
        });
    }
};
