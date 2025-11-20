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
        if (!Schema::hasTable('cm_equipment')) {
            return;
        }

        Schema::table('cm_equipment', function (Blueprint $table) {
            if (!Schema::hasColumn('cm_equipment', 'vessel_id')) {
                $table->uuid('vessel_id')->nullable()->after('id');
            }

            if (!Schema::hasColumn('cm_equipment', 'date_licensed')) {
                $table->date('date_licensed')->nullable()->after('equipment_type');
            }

            if (!Schema::hasColumn('cm_equipment', 'notes')) {
                $table->string('notes')->nullable()->after('amount');
            }
        });

        if (
            Schema::hasTable('cm_equipment')
            && Schema::hasColumn('cm_equipment', 'vessel_id')
            && Schema::hasTable('vessels')
            && Schema::hasColumn('vessels', 'id')
        ) {
            Schema::table('cm_equipment', function (Blueprint $table) {
                $table->foreign('vessel_id')
                    ->references('id')
                    ->on('vessels')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('cm_equipment')) {
            return;
        }

        Schema::table('cm_equipment', function (Blueprint $table) {
            if (Schema::hasColumn('cm_equipment', 'vessel_id')) {
                try {
                    $table->dropForeign(['vessel_id']);
                } catch (\Throwable $th) {
                    // Ignore if the foreign key was never created
                }
            }

            if (Schema::hasColumn('cm_equipment', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('cm_equipment', 'date_licensed')) {
                $table->dropColumn('date_licensed');
            }
            if (Schema::hasColumn('cm_equipment', 'vessel_id')) {
                $table->dropColumn('vessel_id');
            }
        });
    }
};
