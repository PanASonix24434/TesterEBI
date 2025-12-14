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
        Schema::table('elaun_sara_hidup_nds', function (Blueprint $table) {
            $table->enum('bank_in_used',['Primary','Secondary'])->default('Primary')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elaun_sara_hidup_nds', function (Blueprint $table) {
            $table->dropColumn('bank_in_used');
        });
    }
};
