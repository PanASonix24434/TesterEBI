<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('status_stocks', function (Blueprint $table) {
            // Add final decision fields if they don't exist
            if (!Schema::hasColumn('status_stocks', 'final_decision')) {
                $table->string('final_decision')->nullable()->after('pk_spt_decision');
            }
            if (!Schema::hasColumn('status_stocks', 'final_decision_by')) {
                $table->string('final_decision_by')->nullable()->after('final_decision');
            }
            if (!Schema::hasColumn('status_stocks', 'final_decision_at')) {
                $table->timestamp('final_decision_at')->nullable()->after('final_decision_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('status_stocks', function (Blueprint $table) {
            $table->dropColumn([
                'final_decision',
                'final_decision_by',
                'final_decision_at'
            ]);
        });
    }
};

