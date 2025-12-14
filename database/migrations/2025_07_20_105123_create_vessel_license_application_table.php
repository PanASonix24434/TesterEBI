<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vessel_license_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('vessel_owner_name')->nullable();
            $table->string('current_address')->nullable();
            $table->integer('postcode')->nullable();
            $table->string('district')->nullable();
            $table->string('city')->nullable();
            $table->enum('ownership_category', [
                'Semua Negeri di Malaysia',
                'Pemilikan Tunggal (Enterprise)',
                'Perkongsian',
                'Syarikat Sendirian Berhad (Sdn Bhd)',
                'Perkongsian Liabiti Terhad (PLT)',
                'Individu',
                'Persatuan',
                'Koperasi'
            ])->nullable();
            $table->boolean('is_bumiputera')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('office_no')->nullable();
            $table->string('fax_no')->nullable();
            $table->string('office_email')->nullable();
            $table->string('company_reg_no')->nullable();
            $table->date('company_reg_date')->nullable();
            $table->date('company_expiry_date')->nullable();
            $table->boolean('company_status')->default(true)->nullable();
            $table->boolean('is_involve_in_industries')->default(false)->nullable();
            $table->integer('total_registered_vessels')->nullable();
            $table->json('involved_industries')->nullable();
            $table->decimal('estimated_project_cost', 15, 2)->nullable();
            $table->string('source_of_fund')->nullable();
            $table->boolean('is_vessel_same_location')->default(true)->nullable();
            $table->string('vessel_base_name')->nullable();
            $table->string('vessel_base_district')->nullable();
            $table->string('vessel_base_city')->nullable();
            $table->integer('stage')->default(1)->nullable();
            $table->integer('status')->default(0)->nullable();
            $table->timestamps();
        });

        Schema::create('vessel_license_shareholders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->string('name')->nullable();
            $table->string('ic_no')->nullable();
            $table->decimal('share_percentage', 5, 2)->nullable();
            $table->timestamps();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
        });

        Schema::create('vessel_license_directors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->string('name')->nullable();
            $table->string('ic_no')->nullable();
            $table->timestamps();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
        });

        Schema::create('vessel_license_beneficial_owners', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->string('name')->nullable();
            $table->string('ic_no')->nullable();
            $table->timestamps();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
        });

        Schema::create('vessel_license_banks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->json('bank_name')->nullable();
            $table->enum('statement_month_1', [
                'January',
                'February',
                'March',
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December'
            ])->nullable();
            $table->decimal('current_account_statement_1', 15, 2)->nullable();
            $table->enum('statement_month_2', [
                'January',
                'February',
                'March',
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December'
            ])->nullable();
            $table->decimal('current_account_statement_2', 15, 2)->nullable();
            $table->enum('statement_month_3', [
                'January',
                'February',
                'March',
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December'
            ])->nullable();
            $table->decimal('current_account_statement_3', 15, 2)->nullable();
            $table->decimal('company_assets_rm', 15, 2)->nullable();
            $table->boolean('transaction_status')->default(true)->nullable();
            $table->text('audited_profit_loss_statement')->nullable();
            $table->timestamps();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
        });

        Schema::create('vessel_license_vessels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->enum('acquisition_type', [
                'Bina baru dalam negara',
                'Bina baru luar negara',
                'Terpakai tempatan',
                'Terpakai luar negara'
            ])->nullable();
            $table->string('location')->nullable();
            $table->string('shipyard_state')->nullable();
            $table->string('shipyard_name')->nullable();
            $table->text('shipyard_address')->nullable();
            $table->string('shipyard_district')->nullable();
            $table->string('shipyard_postcode')->nullable();
            $table->boolean('is_registered')->default(false)->nullable();
            $table->string('vessel_reg_no')->nullable();
            $table->string('vessel_state_reg')->nullable();
            $table->string('vessel_location')->nullable();
            $table->string('request_equipment_group')->nullable();
            $table->string('skin_type')->nullable();
            $table->decimal('vessel_length', 8, 2)->nullable();
            $table->decimal('vessel_width', 8, 2)->nullable();
            $table->decimal('vessel_depth', 8, 2)->nullable();
            $table->decimal('vessel_load', 10, 2)->nullable();
            $table->string('engine_brand')->nullable();
            $table->string('engine_type')->nullable();
            $table->string('engine_model')->nullable();
            $table->integer('engine_power')->nullable();
            $table->string('engine_no')->nullable();
            $table->timestamps();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
        });

        Schema::create('vessel_license_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->string('project_paper_work')->nullable();
            $table->string('e_form')->nullable();
            $table->string('business_profile')->nullable();
            $table->string('form_9')->nullable();
            $table->string('form_24')->nullable();
            $table->string('form_44')->nullable();
            $table->string('form_49')->nullable();
            $table->string('associated_docs')->nullable();
            $table->string('associated_profit')->nullable();
            $table->string('registered_coop')->nullable();
            $table->string('coop_profit')->nullable();
            $table->timestamps();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vessel_license_documents');
        Schema::dropIfExists('vessel_license_vessels');
        Schema::dropIfExists('vessel_license_banks');
        Schema::dropIfExists('vessel_license_beneficial_owners');
        Schema::dropIfExists('vessel_license_directors');
        Schema::dropIfExists('vessel_license_shareholders');
        Schema::dropIfExists('vessel_license_applications');
    }
};
