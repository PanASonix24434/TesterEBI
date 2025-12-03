<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('status_stocks', function (Blueprint $table) {
            // Status Stok Semasa fields
            $table->string('keputusan_kpp')->nullable()->after('bilangan_stok');
            $table->string('surat_kelulusan')->nullable()->after('keputusan_kpp');
            $table->string('keputusan_kpp_by')->nullable()->after('surat_kelulusan');
            $table->text('kcl_review')->nullable()->after('keputusan_kpp_by');
            $table->text('pk_spt_decision')->nullable()->after('kcl_review');
        });
    }

    public function down(): void
    {
        Schema::table('status_stocks', function (Blueprint $table) {
            $table->dropColumn([
                'keputusan_kpp',
                'surat_kelulusan',
                'keputusan_kpp_by',
                'kcl_review',
                'pk_spt_decision'
            ]);
        });
    }
};

