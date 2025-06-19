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
        Schema::create('allowance_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('intern_id');
            $table->unsignedBigInteger('application_id');
            $table->date('date');
            $table->enum('work_type', ['office', 'wfh']);
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->decimal('daily_amount', 8, 2);
            $table->timestamps();

            // Foreign Keys
            $table->foreign('intern_id')->references('id')->on('interns')->onDelete('cascade');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allowance_reports');
    }
};
