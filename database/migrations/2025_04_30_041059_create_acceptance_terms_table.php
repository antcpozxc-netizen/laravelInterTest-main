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
        Schema::create('acceptance_terms', function (Blueprint $table) {
            $table->id();
        
            // ความสัมพันธ์กับ application_tasks
            $table->foreignId('application_task_id')->constrained()->onDelete('cascade');
        
            // ข้อมูลพื้นฐานจากฟอร์ม
            $table->string('email');
            $table->string('university')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('position')->nullable();
            $table->string('internship_period')->nullable(); // 🔁 รวม start + end เป็นข้อความเดียว
        
            // ข้อตกลง 4 ข้อ
            $table->enum('term_hybrid', ['accepted', 'not_accepted']);
            $table->enum('term_confidential', ['accepted', 'not_accepted']);
            $table->enum('term_rules', ['accepted', 'not_accepted']);
            $table->enum('term_self_learning', ['accepted', 'not_accepted']);
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acceptance_terms');
    }
};
