<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('onboarding_schedules', function (Blueprint $table) {
            // ลบ foreign key เดิม (ถ้ามี)
            if (Schema::hasColumn('onboarding_schedules', 'intern_id')) {
                $table->dropForeign(['intern_id']);
                $table->dropColumn('intern_id');
            }

            // เพิ่ม application_id และกำหนด foreign key ใหม่
            $table->unsignedBigInteger('application_id')->after('hr_account_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('onboarding_schedules', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
            $table->dropColumn('application_id');

            $table->unsignedBigInteger('intern_id')->nullable();
            $table->foreign('intern_id')->references('id')->on('interns')->onDelete('cascade');
        });
    }
};
