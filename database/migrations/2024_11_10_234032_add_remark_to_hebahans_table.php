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
        Schema::table('hebahans', function (Blueprint $table) {
            $table->string('remark_reject')->nullable();
            $table->string('remark_approve')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hebahans', function (Blueprint $table) {
            $table->dropForeign(['remark_reject']);
            $table->dropForeign(['remark_approve']);
        });
    }
};
