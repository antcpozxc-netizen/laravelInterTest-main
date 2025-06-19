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
        Schema::create('orientation_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');           // ชื่อวิดีโอ
            $table->text('description')->nullable(); // คำอธิบาย
            $table->string('video_url');       // ลิงก์ไฟล์วิดีโอ (เช่นใน storage หรือลิงก์ Youtube)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orientation_videos');
    }
};
