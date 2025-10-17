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
        $table->timestamp('tarikh_disemak')->nullable()->after('status_semakan');
    });
}

public function down()
{
    Schema::table('permohonans', function (Blueprint $table) {
        $table->dropColumn('tarikh_disemak');
    });
}

};
