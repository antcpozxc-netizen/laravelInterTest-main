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
        Schema::create('interns', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable()->unique();
            $table->string('phone_number')->nullable();
            $table->string('password')->nullable();
            $table->enum('provider', ['local', 'google', 'facebook'])->default('local');
            $table->string('provider_id')->nullable();
            $table->string('avatar_url')->nullable();
            $table->enum('status', ['guest', 'pending', 'onboarded', 'offboarded'])->default('guest');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interns');
    }
};
