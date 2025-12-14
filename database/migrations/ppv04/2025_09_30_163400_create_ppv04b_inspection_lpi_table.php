<?php

use App\Models\Ppv04b;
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
        Schema::create('ppv04b_inspection_lpi', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relationship: belongs to PPV04B application (UUID string key)
            $table->uuid('ppv04b_id')->index();

            // Stage 1 - Maklumat Vesel: status paku penanda lebar
            $table->boolean('width_marker_nail')->nullable();
            // Stage 1 - Maklumat Vesel: ulasan paku penanda lebar
            $table->text('width_marker_nail_comment')->nullable();

            // Stage 1 - Maklumat Vesel: rumah kemudi dicat dengan betul
            $table->boolean('pilot_house_paint_true')->nullable();
            // Stage 1 - Maklumat Vesel: rumah kemudi dicat dengan terang
            $table->boolean('pilot_house_paint_bright')->nullable();
            // Stage 1 - Maklumat Vesel: kod zon pada rumah kemudi
            $table->boolean('pilot_house_has_zone_code')->nullable();
            // Stage 1 - Maklumat Vesel: huruf kod zon rumah kemudi
            $table->string('pilot_house_alphabet')->nullable();
            // Stage 1 - Maklumat Vesel: kod zon berada di bumbung rumah kemudi
            $table->boolean('pilot_house_on_roof')->nullable();
            // Stage 1 - Maklumat Vesel: ulasan rumah kemudi
            $table->text('pilot_house_comment')->nullable();

            // Stage 1 - Maklumat Vesel: tanda penukul besi di laluan
            $table->boolean('iron_hammer_marker')->nullable();
            // Stage 1 - Maklumat Vesel: huruf kod tanda penukul besi
            $table->string('iron_hammer_alphabet')->nullable();
            // Stage 1 - Maklumat Vesel: ulasan tanda penukul besi
            $table->text('iron_hammer_comment')->nullable();

            // Stage 1 - Maklumat Vesel: no. pendaftaran ditebuk
            $table->boolean('registration_number_is_punch')->nullable();
            // Stage 1 - Maklumat Vesel: no. pendaftaran dicat terang
            $table->boolean('registration_number_is_paint')->nullable();
            // Stage 1 - Maklumat Vesel: ulasan no. pendaftaran
            $table->text('registration_number_comment')->nullable();

            // Stage 1 - Maklumat Vesel: QR code dipasang
            $table->boolean('has_qr_code')->nullable();
            // Stage 1 - Maklumat Vesel: imbasan QR code berfungsi
            $table->boolean('qr_code_is_working')->nullable();
            // Stage 1 - Maklumat Vesel: fail gambar QR code
            $table->string('qr_picture_path')->nullable();
            // Stage 1 - Maklumat Vesel: ulasan gambar QR code
            $table->text('qr_picture_comment')->nullable();

            // Stage 1 - Maklumat Vesel: jalur putih di rumah kemudi
            $table->boolean('has_white_stripes')->nullable();
            // Stage 1 - Maklumat Vesel: jalur putih dicat terang
            $table->boolean('white_stripes_is_bright')->nullable();
            // Stage 1 - Maklumat Vesel: bilangan net drum
            $table->unsignedInteger('net_drum_quantity')->nullable();
            // Stage 1 - Maklumat Vesel: ulasan vesel pukat tunda
            $table->text('pukat_tunda_comment')->nullable();

            // Stage 1 - Maklumat Vesel: panjang UDV semasa diperiksa
            $table->decimal('length_udv', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: lebar UDV semasa diperiksa
            $table->decimal('width_udv', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: dalam UDV semasa diperiksa
            $table->decimal('depth_udv', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: muatan GRT semasa diperiksa
            $table->decimal('grt_total', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: muatan GT semasa diperiksa
            $table->decimal('gt_total', 10, 2)->nullable();

            // Stage 1 - Maklumat Vesel: ukuran geometri vesel A-F
            $table->decimal('ugv_a', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: ukuran geometri vesel B
            $table->decimal('ugv_b', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: ukuran geometri vesel C
            $table->decimal('ugv_c', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: ukuran geometri vesel D
            $table->decimal('ugv_d', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: ukuran geometri vesel E
            $table->decimal('ugv_e', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: ukuran geometri vesel F
            $table->decimal('ugv_f', 10, 2)->nullable();
            // Stage 1 - Maklumat Vesel: status tinplate
            $table->boolean('tinplate')->nullable();
            // Stage 1 - Maklumat Vesel: nombor tinplate
            $table->string('tinplate_no')->nullable();

            // Stage 1 - Maklumat Vesel: gambar sisi kiri vesel
            $table->string('vessel_picture_left_path')->nullable();
            // Stage 1 - Maklumat Vesel: gambar sisi kanan vesel
            $table->string('vessel_picture_right_path')->nullable();
            // Stage 1 - Maklumat Vesel: gambar hadapan vesel
            $table->string('vessel_picture_front_path')->nullable();
            // Stage 1 - Maklumat Vesel: gambar belakang vesel
            $table->string('vessel_picture_back_path')->nullable();
            // Stage 1 - Maklumat Vesel: gambar keseluruhan vesel
            $table->string('vessel_picture_overall_path')->nullable();
            // Stage 1 - Maklumat Vesel: gambar tinplate
            $table->string('tinplate_path')->nullable();

            // Stage 2 - Maklumat Enjin: jenama enjin
            $table->string('engine_brand')->nullable();
            // Stage 2 - Maklumat Enjin: model enjin
            $table->string('engine_model')->nullable();
            // Stage 2 - Maklumat Enjin: enjin mempunyai turbo
            $table->boolean('engine_has_turbo')->nullable();
            // Stage 2 - Maklumat Enjin: kuasa kuda turbo
            $table->decimal('turbo_hp', 10, 2)->nullable();
            // Stage 2 - Maklumat Enjin: nombor enjin
            $table->string('engine_no')->nullable();
            // Stage 2 - Maklumat Enjin: penandaan enjin vesel (PEV)
            $table->boolean('has_pev')->nullable();
            // Stage 2 - Maklumat Enjin: nombor PEV
            $table->string('pev_no')->nullable();
            // Stage 2 - Maklumat Enjin: gambar enjin
            $table->string('engine_picture_path')->nullable();
            // Stage 2 - Maklumat Enjin: gambar nombor enjin
            $table->string('engine_no_picture_path')->nullable();
            // Stage 2 - Maklumat Enjin: gambar penanda enjin vesel (PEV)
            $table->string('pev_no_picture_comment')->nullable();
            // Stage 2 - Maklumat Enjin: gambar turbo
            $table->string('turbo_picture_path')->nullable();
            // Stage 2 - Maklumat Enjin: gambar generator
            $table->string('generator_picture_path')->nullable();
            // Stage 2 - Maklumat Enjin Tambahan
            $table->string('engine_brand_additional')->nullable();
            $table->string('engine_model_additional')->nullable();
            $table->boolean('engine_has_turbo_additional')->nullable();
            $table->decimal('turbo_hp_additional', 10, 2)->nullable();
            $table->string('engine_no_additional')->nullable();
            $table->boolean('has_pev_additional')->nullable();
            $table->string('pev_no_additional')->nullable();
            $table->string('engine_picture_path_additional')->nullable();
            $table->string('engine_no_picture_path_additional')->nullable();
            $table->string('pev_no_picture_comment_additional')->nullable();
            $table->string('turbo_picture_path_additional')->nullable();
            // Stage 2 - Maklumat Enjin: generator tambahan
            $table->boolean('has_generator')->nullable();
            $table->unsignedInteger('generator_units')->nullable();
            $table->json('generators')->nullable();

            // Stage 3 - Maklumat Peralatan: pilihan peralatan
            $table->string('main_equipment_id')->nullable();
            $table->string('additional_equipment_id')->nullable();
            $table->boolean('equipment_marker')->nullable();
            $table->string('ada_item', 20)->nullable();
            $table->json('equipment_items')->nullable();

            // Stage 3 - Peralatan Pelayaran: status lampu pelayaran
            $table->boolean('shipping_lights_status')->nullable();
            // Stage 3 - Peralatan Pelayaran: kuantiti lampu pelayaran
            $table->unsignedInteger('shipping_lights_quantity')->nullable();
            // Stage 3 - Peralatan Pelayaran: keadaan lampu pelayaran
            $table->boolean('shipping_lights_condition')->nullable();
            // Stage 3 - Peralatan Pelayaran: status MTU
            $table->boolean('mtu_status')->nullable();
            // Stage 3 - Peralatan Pelayaran: kuantiti MTU
            $table->unsignedInteger('mtu_quantity')->nullable();
            // Stage 3 - Peralatan Pelayaran: keadaan MTU
            $table->boolean('mtu_condition')->nullable();
            // Stage 3 - Peralatan Pelayaran: status AIS
            $table->boolean('ais_status')->nullable();
            // Stage 3 - Peralatan Pelayaran: kuantiti AIS
            $table->unsignedInteger('ais_quantity')->nullable();
            // Stage 3 - Peralatan Pelayaran: keadaan AIS
            $table->boolean('ais_condition')->nullable();
            // Stage 3 - Peralatan Pelayaran: status GPS
            $table->boolean('gps_status')->nullable();
            // Stage 3 - Peralatan Pelayaran: kuantiti GPS
            $table->unsignedInteger('gps_quantity')->nullable();
            // Stage 3 - Peralatan Pelayaran: keadaan GPS
            $table->boolean('gps_condition')->nullable();
            // Stage 3 - Peralatan Pelayaran: gambar MTU/AIS
            $table->string('mtu_ais_picture_path')->nullable();
            // Stage 3 - Peralatan Pelayaran: gambar lampu pelayaran
            $table->string('shipping_lights_picture_path')->nullable();
            // Stage 3 - Peralatan Pelayaran: senarai nombor MTU
            $table->text('mtu_no')->nullable();
            // Stage 3 - Peralatan Pelayaran: senarai nombor AIS
            $table->text('ais_no')->nullable();
            // Stage 3 - Peralatan Pelayaran: status EMS/CCTV
            $table->boolean('ems_status')->nullable();
            // Stage 3 - Peralatan Pelayaran: kuantiti EMS/CCTV
            $table->unsignedInteger('ems_quantity')->nullable();
            // Stage 3 - Peralatan Pelayaran: keadaan EMS/CCTV
            $table->boolean('ems_condition')->nullable();
            // Stage 3 - Peralatan Pelayaran: gambar EMS/CCTV
            $table->string('ems_picture_path')->nullable();

            // Stage 4 - Peralatan Keselamatan: status jaket keselamatan
            $table->boolean('jacket_status')->nullable();
            // Stage 4 - Peralatan Keselamatan: kuantiti jaket keselamatan
            $table->unsignedInteger('jacket_quantity')->nullable();
            // Stage 4 - Peralatan Keselamatan: keadaan jaket keselamatan
            $table->boolean('jacket_condition')->nullable();
            // Stage 4 - Peralatan Keselamatan: status boya keselamatan
            $table->boolean('bouya_status')->nullable();
            // Stage 4 - Peralatan Keselamatan: kuantiti boya keselamatan
            $table->unsignedInteger('bouya_quantity')->nullable();
            // Stage 4 - Peralatan Keselamatan: keadaan boya keselamatan
            $table->boolean('bouya_condition')->nullable();
            // Stage 4 - Peralatan Keselamatan: status alat pemadam api
            $table->boolean('fire_extinguisher_status')->nullable();
            // Stage 4 - Peralatan Keselamatan: kuantiti alat pemadam api
            $table->unsignedInteger('fire_extinguisher_quantity')->nullable();
            // Stage 4 - Peralatan Keselamatan: keadaan alat pemadam api
            $table->boolean('fire_extinguisher_condition')->nullable();
            // Stage 4 - Peralatan Keselamatan: status radio wireless
            $table->boolean('wireless_radio_status')->nullable();
            // Stage 4 - Peralatan Keselamatan: kuantiti radio wireless
            $table->unsignedInteger('wireless_radio_quantity')->nullable();
            // Stage 4 - Peralatan Keselamatan: keadaan radio wireless
            $table->boolean('wireless_radio_condition')->nullable();
            // Stage 4 - Peralatan Keselamatan: gambar jaket keselamatan
            $table->string('jacket_picture_path')->nullable();
            // Stage 4 - Peralatan Keselamatan: gambar alat pemadam api
            $table->string('fire_extinguisher_picture_path')->nullable();
            // Stage 4 - Peralatan Keselamatan: status rakit keselamatan
            $table->boolean('safety_raft_status')->nullable();
            // Stage 4 - Peralatan Keselamatan: kuantiti rakit keselamatan
            $table->unsignedInteger('safety_raft_quantity')->nullable();
            // Stage 4 - Peralatan Keselamatan: keadaan rakit keselamatan
            $table->boolean('safety_raft_condition')->nullable();
            // Stage 4 - Peralatan Keselamatan: gambar rakit keselamatan
            $table->string('raft_picture_path')->nullable();

            // Stage 5 - Kelengkapan Menangkap Ikan: status echo sounder
            $table->boolean('has_echo_sounder')->nullable();
            // Stage 5 - Kelengkapan Menangkap Ikan: status sonar
            $table->boolean('has_sonar')->nullable();
            // Stage 5 - Kelengkapan Menangkap Ikan: status net hauler
            $table->boolean('has_net_hauler')->nullable();
            // Stage 5 - Kelengkapan Menangkap Ikan: status power block
            $table->boolean('has_power_block')->nullable();
            // Stage 5 - Kelengkapan Menangkap Ikan: bilangan petak ikan
            $table->unsignedInteger('fish_compartment_quantity')->nullable();
            // Stage 5 - Kelengkapan Menangkap Ikan: status RSW
            $table->boolean('has_rsw')->nullable();

            // Stage 6 - Butiran Pemeriksaan: keadaan vesel
            $table->string('keadaan_vesel')->nullable();
            // Stage 6 - Butiran Pemeriksaan: ketulenan vesel
            $table->string('ketulinan_vesel')->nullable();
            // Stage 6 - Butiran Pemeriksaan: jenis kulit
            $table->string('jenis_kulit')->nullable();
            // Stage 6 - Butiran Pemeriksaan: status kulit/jenis vesel
            $table->string('jenis_vesel')->nullable();
            // Stage 6 - Butiran Pemeriksaan: tarikh pemeriksaan
            $table->date('tarikh_pemeriksaan')->nullable();
            // Stage 6 - Butiran Pemeriksaan: lokasi pemeriksaan vesel
            $table->string('lokasi')->nullable();
            // Stage 6 - Butiran Pemeriksaan: borang kehadiran (fail)
            $table->string('borang_kehadiran')->nullable();
            // Stage 6 - Butiran Pemeriksaan: gambar vesel semasa pemeriksaan
            $table->string('gambar_vesel_semak')->nullable();
            // Stage 6 - Butiran Pemeriksaan: gambar pemeriksa dan pemilik
            $table->string('gambar_pemeriksa_pemilik')->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->foreign('ppv04b_id')
                ->references('id')
                ->on((new Ppv04b())->getTable())
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_inspection_lpi');
    }
};