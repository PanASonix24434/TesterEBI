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
        Schema::table('application_sampan_lpi', function (Blueprint $table) {
                $table->boolean('has_tin_plate')->nullable();
                $table->string('tin_plate_no')->nullable();
                $table->boolean('tin_plate_comment')->nullable();

                
                $table->boolean('cctv_status')->nullable();

                $table->boolean('life_raft_status')->nullable();
                $table->integer('life_raft_quantity')->nullable();
                $table->boolean('life_raft_condition')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_sampan_lpi', function (Blueprint $table) {
            $table->dropColumn('has_tin_plate');
            $table->dropColumn('tin_plate_no');
            $table->dropColumn('tin_plate_comment');
            $table->dropColumn('cctv_status');
            $table->dropColumn('life_raft_status');
            $table->dropColumn('life_raft_quantity');
            $table->dropColumn('life_raft_condition');
        });
    }
};
