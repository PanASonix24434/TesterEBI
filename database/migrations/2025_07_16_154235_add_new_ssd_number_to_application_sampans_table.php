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
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->string('new_ssd_number')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('new_ssd_number');
        });
    }
    
};
