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
                Schema::create('ppv04b_supporting_doc_attachments', function (Blueprint $table) {
            $table->id();

            // Parent row
            $table->unsignedBigInteger('supporting_doc_id')->index();

            // Redundant app id for easy partitioning/filtering (string UUID)
            $table->uuid('ppv04b_id')->index();

            // From "Nama / Deskripsi Fail"
            $table->string('description', 255)->nullable();

            // Filename only (no path)
            $table->string('filename', 255);

            // Basic bookkeeping (users table uses UUID primary keys)
            $table->uuid('uploaded_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('supporting_doc_id')
                  ->references('id')->on('ppv04b_supporting_docs')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv04b_supporting_doc_attachments');
    }
};

//         Schema::create('ppv04b_supporting_doc_attachments', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('ppv04b_supporting_doc_attachments');
//     }
// };
