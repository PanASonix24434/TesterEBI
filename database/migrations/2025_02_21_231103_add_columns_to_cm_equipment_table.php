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
        Schema::table('cm_equipment', function (Blueprint $table) {
            // New columns to add
            $table->string('vessel_id')->after('id');
            $table->date('date_licensed')->nullable()->after('equipment_type');
            $table->string('notes')->nullable()->after('amount');

            // Foreign key constraint
            $table->foreign('vessel_id')
                ->references('no_pendaftaran')
                ->on('vessels')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cm_equipment', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn('vessel_id');
            $table->dropColumn('date_licensed');
            $table->dropColumn('notes');

            // Drop foreign key constraint
            $table->dropForeign(['vessel_id']);
        });
    }
};
