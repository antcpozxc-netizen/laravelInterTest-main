<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // เปลี่ยน ENUM เป็นค่าชุดใหม่
        DB::statement("ALTER TABLE applications MODIFY status ENUM('pending', 'request_application', 'request_document', 'terms', 'success', 'fail') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // ย้อนกลับ ENUM กลับเป็นค่าเดิม
        DB::statement("ALTER TABLE applications MODIFY status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending'");
    }
};

