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
    $table->date('tarikh_pergerakan_dari')->nullable();
    $table->date('tarikh_pergerakan_hingga')->nullable();
    $table->string('jenis_kenderaan')->nullable();
});

    }

    public function down()
    {
        Schema::table('pengesahan', function (Blueprint $table) {
            $table->dropColumn(['tarikh_pergerakan_dari', 'tarikh_pergerakan_hingga', 'jenis_kenderaan']);
        });
    }
};
