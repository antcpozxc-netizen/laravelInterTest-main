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
        Schema::create('application_task_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_task_id')->constrained()->onDelete('cascade');
            $table->string('file_type')->nullable();
            $table->string('document_type'); // เช่น id_card, house_registration, transcript
            $table->string('file_path')->nullable(); // เส้นทางไฟล์ที่อัปโหลด
            $table->string('link_url')->nullable(); // ถ้าเป็นลิงก์แทนไฟล์
            $table->enum('status', ['pending', 'done'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_task_documents');
    }
};
