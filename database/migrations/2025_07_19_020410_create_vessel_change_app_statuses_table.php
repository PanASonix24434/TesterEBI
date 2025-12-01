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
        Schema::create('vessel_change_app_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vessel_change_app_id');
            $table->string('keputusan');
            $table->text('ulasan')->nullable();
            $table->timestamps();

            $table->foreign('vessel_change_app_id')->references('id')->on('vessel_change_apps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_change_app_statuses');
    }
};
