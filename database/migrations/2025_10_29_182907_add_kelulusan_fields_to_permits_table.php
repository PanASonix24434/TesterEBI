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
        Schema::table('permits', function (Blueprint $table) {
            if (!Schema::hasColumn('permits', 'no_permit')) {
                $table->string('no_permit')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('permits', 'kelulusan_perolehan_id')) {
                $table->unsignedBigInteger('kelulusan_perolehan_id')->nullable()->after('no_permit');
            }
            if (!Schema::hasColumn('permits', 'jenis_peralatan')) {
                $table->string('jenis_peralatan')->nullable()->after('kelulusan_perolehan_id');
            }
            if (!Schema::hasColumn('permits', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->dropColumn(['no_permit', 'kelulusan_perolehan_id', 'jenis_peralatan', 'is_active']);
        });
    }
};
