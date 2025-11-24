<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_bases', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name');

            // $table->uuid('fisherman_type_cm_id')->nullable()->index();
            $table->enum('fishery_type', ['land', 'marine'])->nullable()->index();

            // Location fields
            $table->uuid('state_id')->nullable()->index();
            $table->foreign('state_id')->references('id')->on('code_masters');
            $table->uuid('district_id')->nullable()->index();
            $table->foreign('district_id')->references('id')->on('code_masters');
            $table->uuid('parliament_id')->nullable();
            $table->foreign('parliament_id')->references('id')->on('parliaments');
            $table->uuid('parliament_seat_id')->nullable();
            $table->foreign('parliament_seat_id')->references('id')->on('parliament_seats');
            
            $table->uuid('entity_id')->nullable();
            $table->foreign('entity_id')->references('id')->on('entities');
            
            $table->boolean('is_active')->default(true);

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

    public function down(): void
    {
        Schema::dropIfExists('landing_bases');
    }
};
