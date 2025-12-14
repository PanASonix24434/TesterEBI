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
    Schema::table('pengesahan', function (Blueprint $table) {
        $table->string('status_pengesahan_benih')->nullable();
        $table->date('tarikh_disemak')->nullable();
    });
}

public function down()
{
    Schema::table('pengesahan', function (Blueprint $table) {
        $table->dropColumn(['status_pengesahan_benih', 'tarikh_disemak']);
    });
}

};
