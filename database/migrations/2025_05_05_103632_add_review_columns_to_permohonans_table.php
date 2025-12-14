<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->enum('status_semakan', ['lengkap', 'tidak lengkap'])->default('tidak lengkap')->after('tarikh');
            $table->text('ulasan')->nullable()->after('status_semakan');
            $table->enum('keputusan', ['lulus', 'tidak lulus'])->nullable()->after('ulasan');
        });
    }

    public function down(): void
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->dropColumn(['status_semakan', 'ulasan', 'keputusan']);
        });
    }
};