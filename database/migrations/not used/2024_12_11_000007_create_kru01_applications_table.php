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
        Schema::create('kru01_applications', function (Blueprint $table) {
            
			$table->uuid('id')->primary();
            //reference main
			$table->uuid('kru_application_id');
			$table->foreign('kru_application_id')->references('id')->on('kru_applications');

            //maklumat permohonan
            $table->string('application_type');
            $table->uuid('vessel_id')->nullable();
			$table->foreign('vessel_id')->references('id')->on('vesels');
            $table->string('ic_number', 12);
            $table->string('name');
            $table->uuid('kru_position_id');
			$table->foreign('kru_position_id')->references('id')->on('code_masters');

			$table->string('address1')->nullable();
			$table->string('address2')->nullable();
			$table->string('address3')->nullable();
			$table->string('postcode', 5)->nullable();
			$table->string('city')->nullable();
			$table->uuid('district_id')->nullable();
			$table->uuid('state_id')->nullable();

            $table->string('home_contact_number')->nullable();
			$table->string('mobile_contact_number')->nullable();
			$table->string('email')->nullable();

            $table->uuid('kru_health_id')->nullable();
			$table->foreign('kru_health_id')->references('id')->on('code_masters');

            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->uuid('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->uuid('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kru01_applications');
    }
};
