<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ถ้าเป็น sqlite ให้ข้าม เพราะคำสั่ง ALTER ... MODIFY ใช้ได้แค่ MySQL
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("
            ALTER TABLE applications 
            MODIFY COLUMN status ENUM(
                'pending',
                'request_application',
                'request_document',
                'acceptance_terms',
                'success',
                'confirm',
                'cancel',
                'reject'
            ) DEFAULT 'pending'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ถ้าเป็น sqlite ให้ข้ามเหมือนกัน
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        // ย้อนกลับไปชุด ENUM ก่อนหน้า (ตาม logic เดิมของโปรเจกต์)
        DB::statement("
            ALTER TABLE applications 
            MODIFY COLUMN status ENUM(
                'pending',
                'request_application',
                'request_document',
                'terms',
                'success',
                'fail'
            ) DEFAULT 'pending'
        ");
    }
};
