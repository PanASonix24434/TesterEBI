<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->string('ppn_pin_number')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('application_sampans', function (Blueprint $table) {
            $table->dropColumn('ppn_pin_number');
        });
    }
};
