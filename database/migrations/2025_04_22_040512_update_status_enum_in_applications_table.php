<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ถ้าใช้ sqlite ให้ข้าม ไม่ต้องรัน ALTER TABLE (เพราะ syntax นี้ของ MySQL)
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        // เปลี่ยน ENUM เป็นค่าชุดใหม่ (สำหรับ MySQL)
        DB::statement("
            ALTER TABLE applications 
            MODIFY status ENUM(
                'pending',
                'request_application',
                'request_document',
                'terms',
                'success',
                'fail'
            ) DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        // ถ้าใช้ sqlite ให้ข้ามเหมือนกัน
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        // ย้อนกลับ ENUM กลับเป็นค่าเดิม (สำหรับ MySQL)
        DB::statement("
            ALTER TABLE applications 
            MODIFY status ENUM(
                'pending',
                'accepted',
                'rejected'
            ) DEFAULT 'pending'
        ");
    }
};
