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
        Schema::create('calendars', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['Holiday', 'Weekend', 'Internship Onboard', 'Internship Offboard']);
            $table->string('description')->nullable();
            $table->unsignedBigInteger('hr_account_id');
            $table->timestamps();

            $table->foreign('hr_account_id')->references('id')->on('hr_accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendars');
    }
};
