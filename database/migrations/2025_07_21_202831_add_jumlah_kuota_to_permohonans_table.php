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
    Schema::table('permohonans', function (Blueprint $table) {
        $table->decimal('jumlah_kuota', 10, 2)->nullable();
    });
}


public function down()
{
    Schema::table('permohonans', function (Blueprint $table) {
        $table->dropColumn('jumlah_kuota');
    });
}

};
