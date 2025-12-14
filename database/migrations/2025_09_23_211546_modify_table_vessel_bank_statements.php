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
        Schema::table('vessel_bank_statements', function (Blueprint $table) {
            $table->dropColumn('debit_credit');
            $table->decimal('debit', 15, 2)->after('month')->default(0);
            $table->decimal('credit', 15, 2)->after('debit')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_bank_statements', function (Blueprint $table) {
            $table->dropColumn(['debit', 'credit']);
            $table->decimal('debit_credit', 15, 2)->after('month')->default(0);
        });
    }
};
