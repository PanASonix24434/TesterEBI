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
            Schema::create('ppv04b_supporting_docs', function (Blueprint $table) {
            $table->id();

            // Belongs to Ppv04b (UUID string key)
            $table->uuid('ppv04b_id')->index();

            // Optional actor context (users table uses UUID primary keys)
            $table->uuid('user_id')->nullable()->index();

            // Store filenames only (no paths)
            $table->string('geran_vesel', 255);                    // e.g. a1b2c3.pdf OR original name
            $table->string('lesen_vesel', 255);
            $table->string('dokumen_pembatalan_lesen', 255);
            $table->string('surat_jual_beli_lesen_enjin', 255);

            // Checkbox + lifecycle
            $table->boolean('declaration')->default(false)->index();
            $table->timestamp('submitted_at')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            // FK note: parent has string PK; if you later want FK, use:
            // $table->foreign('ppv04b_id')->references('id')->on('ppv04bs')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppv04b_supporting_docs');
    }
};

//         Schema::create('ppv04b_supporting_docs', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('ppv04b_supporting_docs');
//     }
// };
