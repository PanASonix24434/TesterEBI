<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLpiFieldsTable extends Migration
{
    public function up()
    {
        Schema::create('lpi_fields', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('lpi_report_id');
            $table->string('field_name');
            $table->text('value')->nullable();
            $table->boolean('is_file')->default(false); // ✅ NEW
            $table->timestamps();

            $table->foreign('lpi_report_id')
                  ->references('id')->on('lpi_reports')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('lpi_fields');
    }
}
