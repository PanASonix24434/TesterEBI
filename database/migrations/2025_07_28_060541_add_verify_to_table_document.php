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
            $table->boolean('is_project_paper_work_verify')->after('project_paper_work')->nullable();
            $table->boolean('is_e_form_verify')->after('e_form')->nullable();
            $table->boolean('is_business_profile_verify')->after('business_profile')->nullable();
            $table->boolean('is_form_9_verify')->after('form_9')->nullable();
            $table->boolean('is_form_24_verify')->after('form_24')->nullable();
            $table->boolean('is_form_44_verify')->after('form_44')->nullable();
            $table->boolean('is_form_49_verify')->after('form_49')->nullable();
            $table->boolean('is_associated_docs_verify')->after('associated_docs')->nullable();
            $table->boolean('is_associated_profit_verify')->after('associated_profit')->nullable();
            $table->boolean('is_registered_coop_verify')->after('registered_coop')->nullable();
            $table->boolean('is_coop_profit_verify')->after('coop_profit')->nullable();
            $table->boolean('is_maa_verify')->after('maa')->nullable();
            $table->boolean('is_beneficial_doc_verify')->after('beneficial_doc')->nullable();
            $table->boolean('is_latest_bank_statement_1_verify')->after('latest_bank_statement_1')->nullable();
            $table->boolean('is_latest_bank_statement_2_verify')->after('latest_bank_statement_2')->nullable();
            $table->boolean('is_latest_bank_statement_3_verify')->after('latest_bank_statement_3')->nullable();
            $table->boolean('is_audited_statement_verify')->after('audited_statement')->nullable();
            $table->boolean('is_others_verify')->after('others')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_documents', function (Blueprint $table) {
            $table->dropColumn([
                'is_project_paper_work_verify',
                'is_e_form_verify',
                'is_business_profile_verify',
                'is_form_9_verify',
                'is_form_24_verify',
                'is_form_44_verify',
                'is_form_49_verify',
                'is_associated_docs_verify',
                'is_associated_profit_verify',
                'is_registered_coop_verify',
                'is_coop_profit_verify',
                'is_maa_verify',
                'is_beneficial_doc_verify',
                'is_latest_bank_statement_1_verify',
                'is_latest_bank_statement_2_verify',
                'is_latest_bank_statement_3_verify',
                'is_audited_statement_verify',
                'is_others_verify',
            ]);
        });
    }
};
