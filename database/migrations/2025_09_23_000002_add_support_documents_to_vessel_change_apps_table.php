<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table) {
            if (!Schema::hasColumn('vessel_change_apps', 'support_documents')) {
                $table->longText('support_documents')->nullable()->after('dokumen');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table) {
            if (Schema::hasColumn('vessel_change_apps', 'support_documents')) {
                $table->dropColumn('support_documents');
            }
        });
    }
};


