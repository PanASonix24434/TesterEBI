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
        Schema::create('kpv03_vessel_license_application_information', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_applications_id');
            $table->foreign('vessel_license_applications_id','vla_information_vla_id_fk')->references('id')->on('kpv03_vessel_license_applications');
            $table->decimal('estimate_cost');
            $table->string('financial_source');
            $table->string('shipyard_name')->nullable();
            $table->string('shipyard_other_name')->nullable();
            $table->uuid('shipyard_state_id');
            $table->uuid('shipyard_district_id')->nullable();
            $table->text('shipyard_address')->nullable();
            $table->integer('shipyard_postcode')->nullable();
            $table->uuid('skin_type');
            $table->decimal('panjang');
            $table->decimal('lebar');
            $table->decimal('dalam');
            $table->decimal('muatan');
            $table->uuid('jenama_enjin_id');
            $table->uuid('jenis_enjin_id');
            $table->string('model_enjin');
            $table->string('kuasa_kuda');
            $table->string('no_enjin');
            $table->boolean('is_registered')->nullable();
            $table->string('old_vessel_no')->nullable();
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
        Schema::dropIfExists('vessel_license_application_information');
    }
};
