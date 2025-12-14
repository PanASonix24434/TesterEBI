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
        Schema::create('profile_pentadbir_hartas', function (Blueprint $table) {
            $table->uuid('id');
            $table->primary('id');

            $table->uuid('user_id'); // Foreign key linking to users table
            $table->foreign('user_id')->references('id')->on('profile_users')->onDelete('cascade');
            $table->string('pemilik_vesel')->nullable(); //link dengan table vesel
            $table->string('status_pengguna')->nullable();
            $table->string('hubungan')->nullable();
            $table->string('no_vesel')->nullable(); //link dengan table vesel
            $table->string('surat_pelantikan_pentadbir')->nullable();
            $table->string('dokumen_sokongan_1')->nullable();
            $table->string('dokumen_sokongan_2')->nullable();
            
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
        Schema::dropIfExists('profile_pentadbir_hartas');
    }
};
