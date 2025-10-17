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
        $table->string('no_pendaftaran_kenderaan')->nullable()->after('jenis_kenderaan');
    });
}

public function down()
{
    Schema::table('pengesahan', function (Blueprint $table) {
        $table->dropColumn('no_pendaftaran_kenderaan');
    });
}
};
