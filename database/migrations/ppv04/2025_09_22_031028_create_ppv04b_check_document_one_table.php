<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ppv04b_check_document_one
     *
     * Holds BOTH:
     *  - Stage A: early document review (optional flow)
     *  - Stage B: Sokongan & Ulasan (page -1 and page -2)
     *
     * One row per PPV04B application (ppv04b_id).
     */
    public function up(): void
    {
        Schema::create('ppv04b_check_document_one', function (Blueprint $table) {
            // Primary key (UUID)
            $table->uuid('id')->primary();

            // Exactly one review row per PPV04B application
            $table->uuid('ppv04b_id')->index();
            $table->unique('ppv04b_id');

            // ---------------------------------------------
            // Stage A (Early Review) - optional
            // ---------------------------------------------
            $table->boolean('review_flag')->nullable()->index()
                  ->comment('Stage A - Semakan awal dokumen: 1=Lengkap, 0=Tidak Lengkap, NULL=belum dinilai');
            $table->text('review_remarks')->nullable()
                  ->comment('Stage A - Ulasan semakan awal dokumen');
            $table->uuid('review_reviewer_id')->nullable()->index()
                  ->comment('Stage A - Pegawai penilai');
            $table->timestamp('review_reviewed_at')->nullable()->index()
                  ->comment('Stage A - Tarikh/masa semakan selesai');

            // ---------------------------------------------
            // Stage B (Sokongan & Ulasan) - used by your two pages
            // ---------------------------------------------
            $table->boolean('support_review_flag')->nullable()->index()
                  ->comment('Stage B - Semakan (pages sokonganulasan): 1=Lengkap, 0=Tidak Lengkap, NULL=belum dinilai');
            $table->boolean('support_flag')->nullable()->index()
                  ->comment('Stage B - Sokongan (muncul/diisi bila Semakan=1): 1=Sokong, 0=Tidak Sokong, NULL=jika Semakan=0');
            $table->boolean('asal_flag')->nullable()->index()
                  ->comment('Stage B - HANYA page sokonganulasan-2 (bila Semakan=1): 1=Asal, 0=Tidak Asal, NULL=page -1 atau Semakan=0');
            $table->text('support_remarks')->nullable()
                  ->comment('Stage B - Ulasan berkaitan semakan/sokongan');

            $table->uuid('support_reviewer_id')->nullable()->index()
                  ->comment('Stage B - Pegawai penilai');
            $table->timestamp('support_reviewed_at')->nullable()->index()
                  ->comment('Stage B - Tarikh/masa semakan selesai');

            // ---------------------------------------------
            // Standard audit columns
            // ---------------------------------------------                  

            $table->uuid('created_by')->nullable()->index();
            $table->uuid('updated_by')->nullable()->index();
            $table->uuid('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            // ---------------------------------------------
            // Foreign keys
            // ---------------------------------------------
            $table->foreign('ppv04b_id')
                  ->references('id')->on('ppv04bs')
                  ->cascadeOnDelete();

            $table->foreign('review_reviewer_id')
                  ->references('id')->on('users')
                  ->nullOnDelete();

            $table->foreign('support_reviewer_id')
                  ->references('id')->on('users')
                  ->nullOnDelete();

            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->nullOnDelete();

            $table->foreign('updated_by')
                  ->references('id')->on('users')
                  ->nullOnDelete();
            $table->foreign('deleted_by')
                  ->references('id')->on('users')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_check_document_one');
    }
};
