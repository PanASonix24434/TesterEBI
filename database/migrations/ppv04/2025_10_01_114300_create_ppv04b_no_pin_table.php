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
        Schema::create('ppv04b_no_pin', function (Blueprint $table) {
            // Primary key (UUID)
            $table->uuid('id')->primary();

            // Tied to a single PPV04B application (UUID from App\Models\Ppv04b)
            $table->uuid('ppv04b_id')->unique();

            // -------------------------------------------------
            // Stage 1 - Tindakan: Semakan Pelupusan (Tab 224)
            // -------------------------------------------------
            $table->boolean('review_flag_stage1')->nullable()->index()
                  ->comment('Stage 1 - review_flag: 1=Lengkap, 0=Tidak Lengkap');
            $table->string('pelupusan_status_stage1', 30)->nullable()->index()
                  ->comment('Stage 1 - pelupusan_status: selesai / belum_selesai / tiada_data');
            $table->text('remarks_stage1')->nullable()
                  ->comment('Stage 1 - remarks: ulasan pegawai semakan');

            // PIN details for the application
            $table->string('pin_code', 10)
                  ->nullable()
                  ->comment('Six digit PIN generated for the application');

            $table->timestamp('pin_generated_at')
                  ->nullable()
                  ->comment('Timestamp when the PIN was generated');

            // -------------------------------------------------
            // Stage 2 - Tindakan: Lesen & Geran Lama (Tab 225)
            // -------------------------------------------------
            $table->string('old_license_no_stage2', 100)->nullable()->index()
                  ->comment('Stage 2 - old_license_no: nombor lesen lama');
            $table->string('old_grant_no_stage2', 100)->nullable()->index()
                  ->comment('Stage 2 - old_grant_no: nombor geran lama');

            // -------------------------------------------------
            // Standard audit columns
            // -------------------------------------------------
            $table->uuid('created_by')->nullable()->index();
            $table->uuid('updated_by')->nullable()->index();
            $table->uuid('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('ppv04b_id')
                  ->references('id')->on('ppv04bs')
                  ->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_no_pin');
    }
};
