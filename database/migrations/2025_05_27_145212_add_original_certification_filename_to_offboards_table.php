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
        Schema::table('offboards', function (Blueprint $table) {
            $table->string('certification_original_filename')->nullable()->after('internship_certification_file');
        });
    }

    public function down()
    {
        Schema::table('offboards', function (Blueprint $table) {
            $table->dropColumn('certification_original_filename');
        });
    }
};
