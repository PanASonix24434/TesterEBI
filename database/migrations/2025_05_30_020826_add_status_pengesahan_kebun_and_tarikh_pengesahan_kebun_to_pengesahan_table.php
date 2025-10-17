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
            $table->string('status_pengesahan_kebun')->nullable();
            $table->date('tarikh_pengesahan_kebun')->nullable();
        });
    }

    public function down()
{
    Schema::table('pengesahan', function (Blueprint $table) {
        if (Schema::hasColumn('pengesahan', 'status_pengesahan_kebun')) {
            $table->dropColumn('status_pengesahan_kebun');
        }
        if (Schema::hasColumn('pengesahan', 'tarikh_pengesahan_kebun')) {
            $table->dropColumn('tarikh_pengesahan_kebun');
        }
    });
}

};
