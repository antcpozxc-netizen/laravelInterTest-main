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
        Schema::create('allowance_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('intern_id');
            $table->unsignedBigInteger('application_id');
            $table->year('year');
            $table->tinyInteger('month');
            $table->integer('total_days');
            $table->integer('total_wfo_days');
            $table->integer('total_wfh_days');
            $table->decimal('total_wfo_amount', 10, 2);
            $table->decimal('total_wfh_amount', 10, 2);
            $table->decimal('total_pay', 10, 2);
            $table->timestamp('saved_at')->nullable();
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
        Schema::dropIfExists('allowance_summaries');
    }
};
