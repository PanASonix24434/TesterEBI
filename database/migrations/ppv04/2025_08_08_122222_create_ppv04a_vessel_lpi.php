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
        Schema::create('ppv04a_vessel_lpi', function (Blueprint $table) {
            $table->id();

            $table->uuid('application_id')->nullable();

            // Maklumat Vesel
            $table->boolean('width_marker_nail')->nullable();
            $table->string('width_marker_nail_comment')->nullable();

            $table->boolean('pilot_house_paint_true')->nullable();
            $table->boolean('pilot_house_paint_bright')->nullable();
            $table->boolean('pilot_house_has_zone_code')->nullable();

            $table->string('pilot_house_alphabet')->nullable();
            $table->boolean('pilot_house_on_roof')->nullable();
            $table->string('pilot_house_comment')->nullable();

            $table->boolean('iron_hammer_marker')->nullable();
            $table->string('iron_hammer_alphabet')->nullable();
            $table->string('iron_hammer_comment')->nullable();

            $table->boolean('registration_number_is_punch')->nullable();
            $table->boolean('registration_number_is_paint')->nullable();
            $table->string('registration_number_comment')->nullable();

            $table->boolean('has_tin_plate')->nullable();
            $table->string('tin_plate_no')->nullable();
            $table->string('tin_plate_comment')->nullable();

            $table->boolean('has_qr_code')->nullable();
            $table->boolean('qr_code_is_working')->nullable();
            $table->string('qr_picture_path')->nullable();
            $table->string('qr_picture_comment')->nullable();

            $table->boolean('has_white_stripes')->nullable();
            $table->boolean('white_stripes_is_bright')->nullable();
            $table->integer('net_drum_quantity')->nullable();
            $table->string('pukat_tunda_comment')->nullable();

            $table->decimal('length_udv', 8, 2)->nullable();
            $table->decimal('width_udv', 8, 2)->nullable();
            $table->decimal('depth_udv', 8, 2)->nullable();
            $table->decimal('grt_total', 8, 2)->nullable();

            $table->decimal('ugv_a', 8, 2)->nullable();
            $table->decimal('ugv_b', 8, 2)->nullable();
            $table->decimal('ugv_c', 8, 2)->nullable();
            $table->decimal('ugv_d', 8, 2)->nullable();
            $table->decimal('ugv_e', 8, 2)->nullable();
            $table->decimal('ugv_f', 8, 2)->nullable();

            $table->string('vessel_picture_left_path')->nullable();
            $table->string('vessel_picture_right_path')->nullable();
            $table->string('vessel_picture_front_path')->nullable();
            $table->string('vessel_picture_back_path')->nullable();
            $table->string('vessel_picture_overall_path')->nullable();

            // Maklumat Enjin
            $table->string('engine_brand')->nullable();
            $table->string('engine_model')->nullable();
            $table->boolean('engine_has_turbo')->nullable();
            $table->integer('turbo_hp')->nullable();
            $table->string('engine_no')->nullable();
            $table->boolean('has_pev')->nullable();
            $table->string('pev_no')->nullable();

            $table->string('engine_picture_path')->nullable();
            $table->string('engine_no_picture_path')->nullable();
            $table->string('pev_no_picture_comment')->nullable();
            $table->string('turbo_picture_path')->nullable();
            $table->string('generator_picture_path')->nullable();

            //Peralatan Pelayaran
            $table->boolean('shipping_lights_status')->nullable();
            $table->integer('shipping_lights_quantity')->nullable();
            $table->boolean('shipping_lights_condition')->nullable();

            $table->boolean('mtu_status')->nullable();
            $table->integer('mtu_quantity')->nullable();
            $table->boolean('mtu_condition')->nullable();

            $table->boolean('ais_status')->nullable();
            $table->integer('ais_quantity')->nullable();
            $table->boolean('ais_condition')->nullable();

            $table->boolean('gps_status')->nullable();
            $table->integer('gps_quantity')->nullable();
            $table->boolean('gps_condition')->nullable();
            $table->boolean('cctv_status')->nullable();
            $table->integer('cctv_quantity')->nullable();
            $table->boolean('cctv_condition')->nullable();

            $table->string('mtu_ais_picture_path')->nullable();
            $table->string('shipping_lights_picture_path')->nullable();
            $table->string('cctv_picture_path')->nullable();

            //  Peralatan Keselamatan
            $table->boolean('jacket_status')->nullable();
            $table->integer('jacket_quantity')->nullable();
            $table->boolean('jacket_condition')->nullable();

            $table->boolean('bouya_status')->nullable();
            $table->integer('bouya_quantity')->nullable();
            $table->boolean('bouya_condition')->nullable();

            $table->boolean('fire_extinguisher_status')->nullable();
            $table->integer('fire_extinguisher_quantity')->nullable();
            $table->boolean('fire_extinguisher_condition')->nullable();

            $table->boolean('life_raft_status')->nullable();
            $table->integer('life_raft_quantity')->nullable();
            $table->boolean('life_raft_condition')->nullable();
            
            $table->boolean('wireless_radio_status')->nullable();
            $table->integer('wireless_radio_quantity')->nullable();
            $table->boolean('wireless_radio_condition')->nullable();

            $table->string('jacket_picture_path')->nullable();
            $table->string('fire_extinguisher_picture_path')->nullable();

            //Kelengkapan Menangkap Ikan
            $table->boolean('has_echo_sounder')->nullable();
            $table->boolean('has_sonar')->nullable();
            $table->boolean('has_net_hauler')->nullable();
            $table->boolean('has_power_block')->nullable();
            $table->integer('fish_compartment_quantity')->nullable();
            $table->boolean('has_rsw')->nullable();
    
            // Butiran Pemeriksaan
            $table->string('vessel_condition')->nullable();
            $table->boolean('vessel_purity')->nullable();
            $table->string('vessel_skin_type')->nullable();
            $table->string('vessel_skin_status')->nullable();
            $table->date('inspection_date')->nullable();
            $table->string('inspection_location')->nullable();
            $table->string('inspection_form_path')->nullable();
            $table->string('vessel_picture_during_path')->nullable();
            $table->string('inspector_owner_picture_path')->nullable();

            // Audit fields
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->uuid('read_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_lpi');
    }
};
