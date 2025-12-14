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
        Schema::table('vessel_license_banks', function (Blueprint $table) {
            $table->dropColumn([
                'account_type',
                'statement_month_1',
                'current_account_statement_1',
                'statement_month_2',
                'current_account_statement_2',
                'statement_month_3',
                'current_account_statement_3',
                'company_assets_rm',
                'transaction_status',
                'audited_profit_loss_statement',
            ]);
        });

        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->boolean('txn_status')->after('paid_modal')->nullable();
            $table->string('industry_other')->after('involved_industries')->nullable();
        });

        Schema::create('vessel_bank_statements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_bank_id');

            $table->string('month', 20);
            $table->enum('debit_credit', ['Debit', 'Credit']);
            $table->decimal('closing_balance', 15, 2);
            $table->timestamps();

            $table->foreign('vessel_bank_id')
                ->references('id')
                ->on('vessel_license_banks')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn('txn_status');
        });

        Schema::dropIfExists('vessel_bank_statements');

        Schema::table('vessel_license_banks', function (Blueprint $table) {
            $table->string('account_type')->nullable();
            $table->string('statement_month_1')->nullable();
            $table->decimal('current_account_statement_1', 15, 2)->nullable();
            $table->string('statement_month_2')->nullable();
            $table->decimal('current_account_statement_2', 15, 2)->nullable();
            $table->string('statement_month_3')->nullable();
            $table->decimal('current_account_statement_3', 15, 2)->nullable();
            $table->decimal('company_assets_rm', 15, 2)->nullable();
            $table->string('transaction_status')->nullable();
            $table->string('audited_profit_loss_statement')->nullable();
        });
    }
};
