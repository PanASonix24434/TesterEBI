<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApplicantRequestLpiToApplicationSampansTable extends Migration
{
    public function up()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->tinyInteger('applicant_request_lpi')->default(0)->after('fad_comment');
        });
    }

    public function down()
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('applicant_request_lpi');
        });
    }
}
