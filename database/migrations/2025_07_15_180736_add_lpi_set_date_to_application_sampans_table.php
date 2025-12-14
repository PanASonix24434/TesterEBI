<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLpiSetDateToApplicationSampansTable extends Migration
{
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->date('lpi_set_date')->nullable()->after('applicant_request_lpi');
        });
    }

    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('lpi_set_date');
        });
    }
}
