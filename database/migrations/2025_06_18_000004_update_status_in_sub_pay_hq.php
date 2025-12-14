<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subsistence_payment_hqs', function (Blueprint $table) {
            $table->enum('status', ['Dijana','Dicetak','Dihantar','Dilulus PBKP','Selesai'])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subsistence_payment_hqs', function (Blueprint $table) {
            $table->enum('status', ['Dijana','Dicetak','Dihantar','Dilulus PBKP'])->nullable()->change();
        });
    }
};
