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
        Schema::create('application_krus', function (Blueprint $table) {
            $table->uuid('id');
            $table->primary('id');

            $table->integer('app_type');
            $table->string('fullname');
            $table->string('icno');
            $table->string('vessel_no')->nullable();
            $table->integer('warganegara_type')->nullable();
            $table->string('country_name')->nullable();
            $table->uuid('jawatan_id');
            $table->string('address1');
            $table->string('address2')->nullable();
            $table->string('address3')->nullable();
            $table->string('postcode');
            $table->string('city');
            $table->uuid('state_id');
            $table->string('mobile_no')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('email')->nullable();
            $table->integer('declaration')->nullable();
            $table->string('pin_no')->nullable();
            $table->string('ssd_no')->nullable();
            $table->uuid('status_id')->nullable();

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
        Schema::dropIfExists('application_krus');
    }
};
