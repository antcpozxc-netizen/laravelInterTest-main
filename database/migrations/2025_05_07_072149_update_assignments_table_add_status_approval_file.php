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
        Schema::table('assignments', function (Blueprint $table) {
            // เปลี่ยน ENUM ของ status
            $table->dropColumn('status');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->enum('status', ['Completed', 'Pending', 'Not started'])->after('due_date')->default('Not started');

            // เพิ่มฟิลด์ approval
            $table->enum('approval', ['Approved', 'Rejected', 'Pending'])->after('status')->default('Pending');

            // เพิ่มฟิลด์สำหรับจัดเก็บไฟล์แนบ
            $table->string('file_path')->nullable()->after('approval');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['status', 'approval', 'file_path']);
            $table->enum('status', ['assigned', 'submitted', 'reviewed'])->after('due_date')->default('assigned');
        });
    }
};
