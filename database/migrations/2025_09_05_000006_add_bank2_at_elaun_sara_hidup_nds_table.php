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
        Schema::table('elaun_sara_hidup_nds', function (Blueprint $table) {
            $table->uuid('bank2_id')->nullable();
            $table->foreign('bank2_id')->references('id')->on('code_masters');
            $table->uuid('bank2_state_id')->nullable();
            $table->foreign('bank2_state_id')->references('id')->on('code_masters');
            $table->string('bank2_no',20)->nullable();
            $table->string('bank2_owner_ic')->nullable();
            $table->string('bank2_owner_name')->nullable();
            $table->string('bank2_owner_relation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elaun_sara_hidup_nds', function (Blueprint $table) {
            $table->dropForeign(['bank2_id']);
            $table->dropColumn('bank2_id');
            $table->dropForeign(['bank2_state_id']);
            $table->dropColumn('bank2_state_id');
            $table->dropColumn('bank2_no');
            $table->dropColumn('bank2_owner_ic');
            $table->dropColumn('bank2_owner_name');
            $table->dropColumn('bank2_owner_relation');
        });
    }
};
