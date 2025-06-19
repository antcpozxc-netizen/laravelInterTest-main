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
        Schema::table('supervisors', function (Blueprint $table) {
            // ลบ name เดิมก่อน (หากต้องการแยกชื่อ/นามสกุล)
            $table->dropColumn('name');

            // เพิ่มฟิลด์ใหม่
            $table->string('first_name')->after('intern_id');
            $table->string('last_name')->after('first_name');
            $table->string('position')->nullable()->after('last_name');
            $table->string('team')->nullable()->after('position');
            $table->string('phone_number')->nullable()->after('team');
            $table->string('line_id')->nullable()->after('phone_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supervisors', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'position',
                'team',
                'phone_number',
                'line_id',
            ]);

            $table->string('name')->after('intern_id'); // กลับมาใช้ name แบบเดิม
        });
    }
};
