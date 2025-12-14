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
        Schema::create('ppv04b_check_document_two', function (Blueprint $table) {
            // Primary key (UUID)
            $table->uuid('id')->primary();

            // Exactly one review bundle per PPV04B application
            $table->uuid('ppv04b_id')->unique();

            // -------------------------------------------------
            // Stage 1: Sokongan & Ulasan (Tab 218)
            // -------------------------------------------------
            $table->boolean('support_review_flag_stage1')->nullable()->index()
                  ->comment('Stage 1 - Semakan: 1=Lengkap, 0=Tidak Lengkap, NULL=belum dinilai');
            $table->boolean('support_flag_stage1')->nullable()->index()
                  ->comment('Stage 1 - Sokongan: 1=Sokong, 0=Tidak Sokong, NULL=jika semakan tidak lengkap');
            $table->boolean('asal_flag_stage1')->nullable()->index()
                  ->comment('Stage 1 - Pengesahan vesel asal: 1=Asal, 0=Tidak Asal, NULL=jika semakan tidak lengkap');
            $table->text('support_remarks_stage1')->nullable()
                  ->comment('Stage 1 - Ulasan sokongan');
            $table->uuid('support_reviewer_id_stage1')->nullable()->index()
                  ->comment('Stage 1 - Pegawai penilai');
            $table->timestamp('support_reviewed_at_stage1')->nullable()->index()
                  ->comment('Stage 1 - Tarikh/masa semakan diselesaikan');

            // -------------------------------------------------
            // Stage 2: Sokongan & Ulasan (Tab 219)
            // -------------------------------------------------
            $table->boolean('support_review_flag_stage2')->nullable()->index()
                  ->comment('Stage 2 - Semakan: 1=Lengkap, 0=Tidak Lengkap, NULL=belum dinilai');
            $table->boolean('support_flag_stage2')->nullable()->index()
                  ->comment('Stage 2 - Sokongan: 1=Sokong, 0=Tidak Sokong, NULL=jika semakan tidak lengkap');
            $table->boolean('asal_flag_stage2')->nullable()->index()
                  ->comment('Stage 2 - Pengesahan vesel asal: 1=Asal, 0=Tidak Asal, NULL=jika semakan tidak lengkap');
            $table->text('support_remarks_stage2')->nullable()
                  ->comment('Stage 2 - Ulasan sokongan');
            $table->uuid('support_reviewer_id_stage2')->nullable()->index()
                  ->comment('Stage 2 - Pegawai penilai');
            $table->timestamp('support_reviewed_at_stage2')->nullable()->index()
                  ->comment('Stage 2 - Tarikh/masa semakan diselesaikan');

            // -------------------------------------------------
            // Stage 3: Sokongan & Ulasan (Tab 220)
            // -------------------------------------------------
            $table->boolean('support_review_flag_stage3')->nullable()->index()
                  ->comment('Stage 3 - Semakan: 1=Lengkap, 0=Tidak Lengkap, NULL=belum dinilai');
            $table->boolean('support_flag_stage3')->nullable()->index()
                  ->comment('Stage 3 - Sokongan: 1=Sokong, 0=Tidak Sokong, NULL=jika semakan tidak lengkap');
            $table->boolean('asal_flag_stage3')->nullable()->index()
                  ->comment('Stage 3 - Pengesahan vesel asal: 1=Asal, 0=Tidak Asal, NULL=jika semakan tidak lengkap');
            $table->text('support_remarks_stage3')->nullable()
                  ->comment('Stage 3 - Ulasan sokongan');
            $table->uuid('support_reviewer_id_stage3')->nullable()->index()
                  ->comment('Stage 3 - Pegawai penilai');
            $table->timestamp('support_reviewed_at_stage3')->nullable()->index()
                  ->comment('Stage 3 - Tarikh/masa semakan diselesaikan');

            // -------------------------------------------------
            // Stage 4: Keputusan (Tab 221)
            // -------------------------------------------------
            $table->boolean('decision_review_flag_stage4')->nullable()->index()
                  ->comment('Stage 4 - Semakan: 1=Lengkap, 0=Tidak Lengkap, NULL=belum dinilai');
            $table->boolean('decision_flag_stage4')->nullable()->index()
                  ->comment('Stage 4 - Keputusan: 1=Lulus, 0=Tidak Lulus, NULL=jika semakan tidak lengkap');
            $table->text('decision_remarks_stage4')->nullable()
                  ->comment('Stage 4 - Ulasan keputusan');
            $table->uuid('decision_reviewer_id_stage4')->nullable()->index()
                  ->comment('Stage 4 - Pegawai penilai');
            $table->timestamp('decision_reviewed_at_stage4')->nullable()->index()
                  ->comment('Stage 4 - Tarikh/masa keputusan diselesaikan');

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

            $table->foreign('support_reviewer_id_stage1')->references('id')->on('users')->nullOnDelete();
            $table->foreign('support_reviewer_id_stage2')->references('id')->on('users')->nullOnDelete();
            $table->foreign('support_reviewer_id_stage3')->references('id')->on('users')->nullOnDelete();
            $table->foreign('decision_reviewer_id_stage4')->references('id')->on('users')->nullOnDelete();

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
        Schema::dropIfExists('ppv04b_check_document_two');
    }
};