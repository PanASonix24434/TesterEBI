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
            $table->boolean('has_tin_plate')->nullable()->after('iron_hammer_comment');
            $table->string('tin_plate_no')->nullable()->after('has_tin_plate');
            $table->string('tin_plate_comment')->nullable()->after('tin_plate_no');
            $table->boolean('cctv_status')->nullable()->after('gps_status');
            $table->boolean('life_raft_status')->nullable()->after('fire_extinguisher_condition');
            $table->integer('life_raft_quantity')->nullable()->after('life_raft_status');
            $table->boolean('life_raft_condition')->nullable()->after('life_raft_quantity');
            $table->string('cctv_picture_path')->nullable()->after('shipping_lights_picture_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_sampan_lpi', function (Blueprint $table) {
            $table->dropColumn([
                'has_tin_plate',
                'tin_plate_no',
                'tin_plate_comment',
                'cctv_status',
                'life_raft_status',
                'life_raft_quantity',
                'life_raft_condition',
                'cctv_picture_path',
            ]);
        });
    }
};
