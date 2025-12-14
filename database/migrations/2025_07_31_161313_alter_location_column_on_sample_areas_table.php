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
    // For MySQL 5.7+ which supports JSON column type
    Schema::table('sample_areas', function (Blueprint $table) {
        $table->json('location')->nullable()->change();
    });
}

public function down()
{
    Schema::table('sample_areas', function (Blueprint $table) {
        $table->text('location')->change();
    });
}

};
