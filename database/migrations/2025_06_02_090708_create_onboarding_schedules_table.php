<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('onboarding_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hr_account_id')->nullable();
            $table->unsignedBigInteger('intern_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('onboarding_date');
            $table->time('time')->nullable();
            $table->string('venue')->nullable();
            $table->string('dress_code')->nullable();
            $table->string('contact_person')->nullable();
            $table->enum('type', ['onsite', 'remote', 'hybrid'])->default('onsite');

            $table->enum('status', ['pending', 'success'])->default('pending');
            $table->boolean('is_confirmed')->default(false);
            $table->timestamp('confirmed_at')->nullable();
            
            $table->timestamps();

            $table->foreign('hr_account_id')->references('id')->on('hr_accounts')->onDelete('set null');
            $table->foreign('intern_id')->references('id')->on('interns')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_schedules');
    }
};
