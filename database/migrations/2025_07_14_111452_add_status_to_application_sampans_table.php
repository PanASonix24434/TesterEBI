<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToApplicationSampansTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->integer('status')->default(0)->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
