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
        Schema::create('offboards', function (Blueprint $table) {
            $table->id();

            // ความสัมพันธ์
            $table->unsignedBigInteger('intern_id');
            $table->unsignedBigInteger('application_id');
            $table->foreign('intern_id')->references('id')->on('interns')->onDelete('cascade');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');

            // วิดีโอและนโยบาย
            $table->string('video_testimonial')->nullable();
            $table->enum('privacy_policy_accept', ['yes', 'no'])->default('no');

            // Required Documents (ตาม UI)
            $table->enum('required_doc1_accept', ['yes', 'no'])->default('no'); // ต้องการหนังสือรับรองไหม
            $table->enum('required_doc2_accept', ['yes', 'no'])->default('no'); // มหาวิทยาลัยมีแบบประเมินไหม
            $table->string('required_doc2_file')->nullable(); // ถ้ามี ให้แนบไฟล์

            // หนังสือรับรองที่ HR อัปโหลดให้
            $table->string('internship_certification_file')->nullable();

            // HR อนุมัติ
            $table->enum('approval', ['pending', 'approved', 'rejected'])->default('pending');

            // HR ยืนยันเบี้ยเลี้ยง
            $table->enum('verify_allowances', ['unverified', 'confirmed'])->default('unverified');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offboards');
    }
};
