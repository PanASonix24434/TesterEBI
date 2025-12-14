<?php

namespace App\Models\PP_PPV_04_A;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselLpi extends Model
{
    protected $table = 'ppv04a_vessel_lpi';

    // Timestamps
    public $timestamps = true;

    // Primary key setup
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Mass assignment fields
    protected $fillable = [
        'application_id',

        // Maklumat Vesel
        'width_marker_nail',
        'width_marker_nail_comment',
        'pilot_house_paint_true',
        'pilot_house_paint_bright',
        'pilot_house_has_zone_code',
        'pilot_house_alphabet',
        'pilot_house_on_roof',
        'pilot_house_comment',
        'iron_hammer_marker',
        'iron_hammer_alphabet',
        'iron_hammer_comment',
        'registration_number_is_punch',
        'registration_number_is_paint',
        'registration_number_comment',
        'has_tin_plate',
        'tin_plate_no',
        'tin_plate_comment',
        'has_qr_code',
        'qr_code_is_working',
        'qr_picture_path',
        'qr_picture_comment',
        'has_white_stripes',
        'white_stripes_is_bright',
        'net_drum_quantity',
        'pukat_tunda_comment',
        'length_udv',
        'width_udv',
        'depth_udv',
        'grt_total',
        'ugv_a',
        'ugv_b',
        'ugv_c',
        'ugv_d',
        'ugv_e',
        'ugv_f',
        'vessel_picture_left_path',
        'vessel_picture_right_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',
        'vessel_picture_overall_path',

        // Maklumat Enjin
        'engine_brand',
        'engine_model',
        'engine_has_turbo',
        'turbo_hp',
        'engine_no',
        'has_pev',
        'pev_no',
        'engine_picture_path',
        'engine_no_picture_path',
        'pev_no_picture_comment',
        'turbo_picture_path',
        'generator_picture_path',

        // Peralatan Pelayaran
        'shipping_lights_status',
        'shipping_lights_quantity',
        'shipping_lights_condition',
        'mtu_status',
        'mtu_quantity',
        'mtu_condition',
        'ais_status',
        'ais_quantity',
        'ais_condition',
        'gps_status',
        'gps_quantity',
        'gps_condition',
        'cctv_status',
        'cctv_quantity',
        'cctv_condition',
        'mtu_ais_picture_path',
        'shipping_lights_picture_path',
        'cctv_picture_path',

        // Peralatan Keselamatan
        'jacket_status',
        'jacket_quantity',
        'jacket_condition',
        'bouya_status',
        'bouya_quantity',
        'bouya_condition',
        'fire_extinguisher_status',
        'fire_extinguisher_quantity',
        'fire_extinguisher_condition',
        'life_raft_status',
        'life_raft_quantity',
        'life_raft_condition',
        'wireless_radio_status',
        'wireless_radio_quantity',
        'wireless_radio_condition',
        'jacket_picture_path',
        'fire_extinguisher_picture_path',

        // Kelengkapan Menangkap Ikan
        'has_echo_sounder',
        'has_sonar',
        'has_net_hauler',
        'has_power_block',
        'fish_compartment_quantity',
        'has_rsw',

        // Butiran Pemeriksaan
        'vessel_condition',
        'vessel_purity',
        'vessel_skin_type',
        'vessel_skin_status',
        'inspection_date',
        'inspection_location',
        'inspection_form_path',
        'vessel_picture_during_path',
        'inspector_owner_picture_path',

        // Audit fields
        'created_by',
        'updated_by',
        'deleted_by',
        'read_by',
        'is_active',
    ];

    protected $casts = [
        // Foreign keys and audit fields
        'application_id' => 'string',
        'created_by' => 'string',
        'updated_by' => 'string',
        'deleted_by' => 'string',
        'read_by' => 'string',
        'is_active' => 'boolean',
        // Maklumat Vesel
        'width_marker_nail' => 'boolean',
        'pilot_house_paint_true' => 'boolean',
        'pilot_house_paint_bright' => 'boolean',
        'pilot_house_has_zone_code' => 'boolean',
        'pilot_house_on_roof' => 'boolean',
        'iron_hammer_marker' => 'boolean',
        'registration_number_is_punch' => 'boolean',
        'registration_number_is_paint' => 'boolean',
        'has_tin_plate' => 'boolean',
        'has_qr_code' => 'boolean',
        'qr_code_is_working' => 'boolean',
        'has_white_stripes' => 'boolean',
        'white_stripes_is_bright' => 'boolean',
        // Maklumat Enjin
        'engine_has_turbo' => 'boolean',
        'turbo_hp' => 'integer',
        'has_pev' => 'boolean',
        // Peralatan Pelayaran
        'shipping_lights_status' => 'boolean',
        'shipping_lights_quantity' => 'integer',
        'shipping_lights_condition' => 'boolean',
        'mtu_status' => 'boolean',
        'mtu_quantity' => 'integer',
        'mtu_condition' => 'boolean',
        'ais_status' => 'boolean',
        'ais_quantity' => 'integer',
        'ais_condition' => 'boolean',
        'gps_status' => 'boolean',
        'gps_quantity' => 'integer',
        'gps_condition' => 'boolean',
        'cctv_status' => 'boolean',
        'cctv_quantity' => 'integer',
        'cctv_condition' => 'boolean',
        // Peralatan Keselamatan
        'jacket_status' => 'boolean',
        'jacket_quantity' => 'integer',
        'jacket_condition' => 'boolean',
        'bouya_status' => 'boolean',
        'bouya_quantity' => 'integer',
        'bouya_condition' => 'boolean',
        'fire_extinguisher_status' => 'boolean',
        'fire_extinguisher_quantity' => 'integer',
        'fire_extinguisher_condition' => 'boolean',
        'life_raft_status' => 'boolean',
        'life_raft_quantity' => 'integer',
        'life_raft_condition' => 'boolean',
        'wireless_radio_status' => 'boolean',
        'wireless_radio_quantity' => 'integer',
        'wireless_radio_condition' => 'boolean',
        // Kelengkapan Menangkap Ikan
        'has_echo_sounder' => 'boolean',
        'has_sonar' => 'boolean',
        'has_net_hauler' => 'boolean',
        'has_power_block' => 'boolean',
        'fish_compartment_quantity' => 'integer',
        'has_rsw' => 'boolean',
        // Butiran Pemeriksaan
        'vessel_purity' => 'boolean',
        'inspection_date' => 'date',
        // Numeric/decimal fields
        'length_udv' => 'decimal:2',
        'width_udv' => 'decimal:2',
        'depth_udv' => 'decimal:2',
        'grt_total' => 'decimal:2',
        'ugv_a' => 'decimal:2',
        'ugv_b' => 'decimal:2',
        'ugv_c' => 'decimal:2',
        'ugv_d' => 'decimal:2',
        'ugv_e' => 'decimal:2',
        'ugv_f' => 'decimal:2',
    ];

    // Relationships
    public function application()
    {
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}