<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('boat_license_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('owner_name')->nullable();
            $table->string('owner_ic')->nullable();
            $table->string('owner_email')->nullable();
            $table->string('owner_age')->nullable();
            $table->string('owner_gender')->nullable();
            $table->string('owner_phone')->nullable();
            $table->string('owner_office_phone')->nullable();
            $table->boolean('is_bumiputera')->default(true);
            $table->string('race')->nullable();
            $table->string('religion')->nullable();
            $table->boolean('is_oku')->default(false);
            $table->string('marital_status')->nullable();
            $table->string('owner_addr_1')->nullable();
            $table->string('owner_addr_2')->nullable();
            $table->string('owner_postcode')->nullable();
            $table->string('owner_district')->nullable();
            $table->string('owner_state')->nullable();

            $table->integer('status')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_license_applications');
    }
};
