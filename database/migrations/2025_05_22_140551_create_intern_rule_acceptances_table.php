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
        Schema::create('intern_rule_acceptances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('intern_id')->constrained('interns')->onDelete('cascade');

            $table->boolean('accepted_intern_work')->default(false);         // หมวดกฎฝึกงานทั่วไป
            $table->boolean('accepted_other_regulations')->default(false);   // หมวดกฎเพิ่มเติม (เวลา/ความลับ/ประเมิน)
            $table->boolean('accepted_data_protection')->default(false);     // หมวด PDPA
            $table->boolean('accepted_final_policy')->default(false);        // ข้อตกลงสุดท้าย
            $table->boolean('uploaded_id_card')->default(false);             // ไฟล์บัตรประชาชน
            $table->boolean('uploaded_bank_account')->default(false);        // ไฟล์บัญชีธนาคาร

            $table->timestamp('submitted_at')->nullable();                   // เวลา Submit กดยืนยันทั้งหมด
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_rule_acceptances');
    }
};
