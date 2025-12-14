<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('immigration_offices', function (Blueprint $table) {
			$table->string('office_fax')->nullable();
        });
    }

    public function down()
    {
        Schema::table('immigration_offices', function (Blueprint $table) {
            $table->dropColumn('office_fax');
        });
    }
};
