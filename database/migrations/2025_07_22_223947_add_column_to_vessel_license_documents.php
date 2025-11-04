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
        Schema::table('vessel_license_documents', function (Blueprint $table) {
            $table->string('maa')->after('coop_profit')->nullable();
            $table->string('beneficial_doc')->after('maa')->nullable();
            $table->string('latest_bank_statement_1')->after('beneficial_doc')->nullable();
            $table->string('latest_bank_statement_2')->after('latest_bank_statement_1')->nullable();
            $table->string('latest_bank_statement_3')->after('latest_bank_statement_2')->nullable();
            $table->string('audited_statement')->after('latest_bank_statement_3')->nullable();
            $table->string('others')->after('audited_statement')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_documents', function (Blueprint $table) {
            $table->dropColumn('maa');
            $table->dropColumn('beneficial_doc');
            $table->dropColumn('latest_bank_statement_1');
            $table->dropColumn('latest_bank_statement_2');
            $table->dropColumn('latest_bank_statement_3');
            $table->dropColumn('audited_statement');
            $table->dropColumn('others');
        });
    }
};
