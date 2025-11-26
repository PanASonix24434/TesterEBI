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
        Schema::create('kpv03_vessel_license_application_finances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_applications_id');
            $table->foreign('vessel_license_applications_id','vla_finances_vla_id_fk')->references('id')->on('kpv03_vessel_license_applications');
            $table->string('bank_name');
            $table->json('debit');
            $table->json('bulan');
            $table->json('credit');
            $table->boolean('rekod');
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
        Schema::dropIfExists('vessel_license_application_finances');
    }
};
