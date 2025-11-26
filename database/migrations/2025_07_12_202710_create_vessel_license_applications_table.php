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
        Schema::create('kpv03_vessel_license_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('application_type', ['new', 'used']);
            $table->uuid('vessel_id')->nullable();
            $table->enum('type', ['individu', 'syarikat'])->nullable();
            $table->string('ref_no')->nullable();
            $table->string('name');
            $table->string('address_1');
            $table->string('address_2');
            $table->string('poskod');
            $table->uuid('district_id')->nullable();
            $table->uuid('state_id')->nullable();
            $table->string('category_ownership_id')->nullable();
            $table->boolean('bumiputera')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('office_no')->nullable();
            $table->string('fax_no')->nullable();
            $table->string('email')->nullable();
            $table->uuid('marital_id')->nullable();
            $table->uuid('race_id')->nullable();
            $table->uuid('religion_id')->nullable();
            $table->boolean('oku')->nullable();
            $table->string('company_reg_no')->nullable();
            $table->date('company_reg_start')->nullable();
            $table->date('company_reg_end')->nullable();
            $table->boolean('company_status')->nullable();
            $table->boolean('involvement_status');
            $table->integer('quantity_vessel')->nullable();
            $table->json('industry')->nullable();
            $table->string('industry_other')->nullable();
            $table->boolean('perakuan')->nullable();
            $table->string('fail_sga')->nullable();
            $table->string('fail_surat_tukang')->nullable();
            $table->string('fail_sebut_harga')->nullable();
            $table->string('fail_jual_beli')->nullable();
            $table->string('fail_akaun_sumpah')->nullable();
            $table->json('fail_sokongan')->nullable();
            $table->string('fail_gambar')->nullable();
            $table->string('fail_buku_lesen')->nullable();
            $table->string('fail_lulus')->nullable();
            $table->string('no_rujukan')->nullable();
            $table->string('fail_sokongan_rayuan')->nullable();
            $table->string('sebab_rayuan')->nullable();
            $table->timestamp('inspection_date')->nullable();
            $table->boolean('need_inspection')->nullable();
            $table->string('inspection_place')->nullable();
            $table->json('inspection_by')->nullable();
            $table->uuid('status_id');
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_license_applications');
    }
};
