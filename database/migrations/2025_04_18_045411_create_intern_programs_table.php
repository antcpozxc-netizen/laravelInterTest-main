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
        Schema::create('intern_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hr_account_id')->constrained('hr_accounts')->onDelete('cascade');
            $table->string('title', 255);
            $table->text('description');
            $table->string('location', 255);
            $table->date('open_date');
            $table->date('close_date');
            $table->integer('total_positions');
            $table->string('category', 100);
            $table->enum('status', ['open', 'paused', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_programs');
    }
};
