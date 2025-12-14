<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLpiReportsTable extends Migration
{
    public function up()
    {
        Schema::create('lpi_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('application_sampan_id');
            $table->timestamps();

            $table->foreign('application_sampan_id')
                  ->references('id')->on('application_sampans')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('lpi_reports');
    }
}
