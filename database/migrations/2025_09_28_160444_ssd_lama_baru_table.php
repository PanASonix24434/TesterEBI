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
        Schema::create('ssd_lama_baru', function (Blueprint $table) {
            $table->id();
            $table->integer('id_application');
            $table->string('no_ssd_kpn_lama', 255);
            $table->string('no_ssd_baru', 255)->nullable();
            $table->integer('status_ambil')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ssd_lama_baru');
    }
};