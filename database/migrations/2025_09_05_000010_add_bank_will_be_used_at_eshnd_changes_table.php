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
        Schema::table('eshnd_bank_acc_changes', function (Blueprint $table) {
            $table->enum('bank_will_be_used',['Primary','Secondary'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eshnd_bank_acc_changes', function (Blueprint $table) {
            $table->dropColumn('bank_will_be_used');
        });
    }
};
