<?php

namespace App\Models\VeselZonAB;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ZonABVesselLpi extends Model
{
    protected $table = 'mppi_vessel_lpi';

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
        // Maklumat Vesel - Keep as string to preserve null values
        'width_marker_nail' => 'string',
        'pilot_house_paint_true' => 'string',
        'pilot_house_paint_bright' => 'string',
        'pilot_house_has_zone_code' => 'string',
        'pilot_house_on_roof' => 'string',
        'iron_hammer_marker' => 'string',
        'registration_number_is_punch' => 'string',
        'registration_number_is_paint' => 'string',
        'has_tin_plate' => 'string',
        'has_qr_code' => 'string',
        'qr_code_is_working' => 'string',
        'has_white_stripes' => 'string',
        'white_stripes_is_bright' => 'string',
        // Maklumat Enjin - Keep as string to preserve null values
        'engine_has_turbo' => 'string',
        'turbo_hp' => 'integer',
        'has_pev' => 'string',
        // Peralatan Pelayaran - Keep as string to preserve null values
        'shipping_lights_status' => 'string',
        'shipping_lights_quantity' => 'integer',
        'shipping_lights_condition' => 'string',
        'mtu_status' => 'string',
        'mtu_quantity' => 'integer',
        'mtu_condition' => 'string',
        'ais_status' => 'string',
        'ais_quantity' => 'integer',
        'ais_condition' => 'string',
        'gps_status' => 'string',
        'gps_quantity' => 'integer',
        'gps_condition' => 'string',
        'cctv_status' => 'string',
        'cctv_quantity' => 'integer',
        'cctv_condition' => 'string',
        // Peralatan Keselamatan - Keep as string to preserve null values
        'jacket_status' => 'string',
        'jacket_quantity' => 'integer',
        'jacket_condition' => 'string',
        'bouya_status' => 'string',
        'bouya_quantity' => 'integer',
        'bouya_condition' => 'string',
        'fire_extinguisher_status' => 'string',
        'fire_extinguisher_quantity' => 'integer',
        'fire_extinguisher_condition' => 'string',
        'life_raft_status' => 'string',
        'life_raft_quantity' => 'integer',
        'life_raft_condition' => 'string',
        'wireless_radio_status' => 'string',
        'wireless_radio_quantity' => 'integer',
        'wireless_radio_condition' => 'string',
        // Kelengkapan Menangkap Ikan - Keep as string to preserve null values
        'has_echo_sounder' => 'string',
        'has_sonar' => 'string',
        'has_net_hauler' => 'string',
        'has_power_block' => 'string',
        'fish_compartment_quantity' => 'integer',
        'has_rsw' => 'string',
        // Butiran Pemeriksaan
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
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
