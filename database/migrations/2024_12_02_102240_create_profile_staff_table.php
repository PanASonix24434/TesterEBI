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
        Schema::create('profile_staff', function (Blueprint $table) {
            //Copy dari migration sedia ada
            $table->uuid('id');
            $table->primary('id');

            //Data - refer Model
            $table->string('name');
            $table->string('icno');
            $table->string('email');
            $table->boolean('is_active');

            //Copy dari migration sedia ada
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
        Schema::dropIfExists('profile_staff');
    }
};
