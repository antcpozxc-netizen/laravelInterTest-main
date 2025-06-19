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
        Schema::table('leaves', function (Blueprint $table) {
            $table->string('leave_type')->after('hr_account_id');
            $table->time('time_start')->nullable()->after('date_to');
            $table->time('time_end')->nullable()->after('time_start');
            $table->integer('duration_days')->nullable()->after('reason');
        });
    }

    public function down()
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->dropColumn(['leave_type', 'time_start', 'time_end', 'duration_days']);
        });
    }
};
