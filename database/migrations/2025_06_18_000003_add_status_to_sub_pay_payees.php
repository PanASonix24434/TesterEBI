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
        Schema::table('subsistence_payment_payees', function (Blueprint $table) {
            $table->enum('pay_status', ['Telah Dibayar', 'Perlu Kemaskini Akaun'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subsistence_payment_payees', function (Blueprint $table) {
            $table->dropColumn([
                'pay_status',
            ]);
        });
    }
};
