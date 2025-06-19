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
        Schema::create('registration_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_task_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('university')->nullable();
            $table->string('qualification')->nullable();
            $table->string('major')->nullable();
            $table->decimal('gpa', 3, 2)->nullable();
            $table->string('nickname')->nullable();
            $table->string('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('line_id')->nullable();
            $table->text('strength')->nullable();
            $table->text('weakness')->nullable();
            $table->text('opportunity')->nullable();
            $table->text('threat')->nullable();
            $table->string('resume_file')->nullable();
            $table->string('position')->nullable();
            $table->boolean('pc_own')->nullable();
            $table->string('internship_period')->nullable();
            $table->string('reason')->nullable(); // University, Voluntary
            $table->string('source')->nullable();
            $table->string('internship_type')->nullable(); // WFH, WFO, Hybrid
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_forms');
    }
};
