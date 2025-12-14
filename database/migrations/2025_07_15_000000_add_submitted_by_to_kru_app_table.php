<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kru_applications', function (Blueprint $table) {
            $table->uuid('submitted_by')->nullable();
            $table->foreign('submitted_by')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::table('kru_applications', function (Blueprint $table) {
            $table->dropForeign(['submitted_by']);
            $table->dropColumn('submitted_by');
        });
    }
};
