<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssignedFadIdToApplicationSampansTable extends Migration
{
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->uuid('assigned_fad_id')->nullable()->after('lpi_set_date');
        });
    }

    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('assigned_fad_id');
        });
    }
}
