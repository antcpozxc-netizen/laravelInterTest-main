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
        Schema::create('onboarding_agendas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schedule_id');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('activity');
            $table->timestamps();

            $table->foreign('schedule_id')->references('id')->on('onboarding_schedules')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_agendas');
    }
};
