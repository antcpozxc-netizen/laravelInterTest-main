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
        Schema::table('intern_rule_acceptances', function (Blueprint $table) {
            $table->foreignId('application_id')
                ->after('intern_id') // หรือวางไว้ตรงไหนก็ได้ที่เหมาะสม
                ->constrained('applications')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('intern_rule_acceptances', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
            $table->dropColumn('application_id');
        });
    }
};
