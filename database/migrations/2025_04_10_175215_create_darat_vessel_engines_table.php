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
        if (Schema::hasTable('darat_vessel_engines')) {
            return;
        }

        Schema::create('darat_vessel_engines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_id')->unique();

            $table->string('model')->nullable();
            $table->string('brand')->nullable();
            $table->integer('horsepower')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('engine_image_path')->nullable();
            $table->string('engine_number_image_path')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_approved')->default(false);

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        if (Schema::hasTable('darat_vessels')) {
            Schema::table('darat_vessel_engines', function (Blueprint $table) {
                $table->foreign('vessel_id')->references('id')->on('darat_vessels')->onDelete('cascade');
            });
        }

        Schema::table('darat_vessel_engines', function (Blueprint $table) {
            if (Schema::hasTable('users')) {
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('darat_vessel_engines');
    }
};
