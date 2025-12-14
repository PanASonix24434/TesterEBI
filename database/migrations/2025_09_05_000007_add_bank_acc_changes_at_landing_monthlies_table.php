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
        Schema::table('landing_declaration_monthlies', function (Blueprint $table) {
            $table->uuid('eshnd_bank_acc_change_id')->nullable();
            $table->foreign('eshnd_bank_acc_change_id')->references('id')->on('eshnd_bank_acc_changes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_declaration_monthlies', function (Blueprint $table) {
            $table->dropForeign(['eshnd_bank_acc_change_id']);
            $table->dropColumn('eshnd_bank_acc_change_id');
        });
    }
};
