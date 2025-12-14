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
        Schema::create('ppv04b_check_document', function (Blueprint $table) {
            $table->id();

            // Parent application (UUID string)
            $table->uuid('ppv04b_id')->index();

            // FAD semakan
            $table->boolean('review_flag')->nullable()->index(); // 1=Lengkap, 0=Tidak Lengkap
            $table->text('remarks')->nullable();
            $table->char('fad_reviewer_id', 36)->nullable()->index();
            $table->timestamp('fad_reviewed_at')->nullable()->index();

            // KDP semakan
            $table->boolean('support_review_flag')->nullable()->index(); // 1=Lengkap, 0=Tidak Lengkap
            $table->boolean('support_flag')->nullable()->index();        // 1=Sokong, 0=Tidak Sokong (only when support_review_flag=1)
            $table->text('support_remarks')->nullable();
            $table->char('kdp_reviewer_id', 36)->nullable()->index();
            $table->timestamp('kdp_reviewed_at')->nullable()->index();

            // Common audit
            $table->char('created_by', 36)->nullable()->index();
            $table->char('updated_by', 36)->nullable()->index();
            $table->char('deleted_by', 36)->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            // Enforce single record per application; drop this if you want multiple cycles
            $table->unique('ppv04b_id');

            // If you later want hard FKs:
            // $table->foreign('ppv04b_id')->references('id')->on('ppv04bs')->cascadeOnDelete();
            // $table->foreign('fad_reviewer_id')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('kdp_reviewer_id')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv04b_check_document');
    }
};

//         Schema::create('ppv04b_check_documents', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('ppv04b_check_documents');
//     }
// };
