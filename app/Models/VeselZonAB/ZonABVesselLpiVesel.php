<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\User;

class ZonABVesselLpiVesel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_lpi_vesel';

    protected $fillable = [
        'application_id',
        
        // Registration Number Section
        'registration_number_is_punch',
        'registration_number_is_paint',
        'registration_number_comment',
        
        // Pilot House Section
        'pilot_house_paint_true',
        'pilot_house_paint_bright',
        'pilot_house_has_zone_code',
        'pilot_house_alphabet',
        'pilot_house_on_roof',
        'pilot_house_comment',
        
        // Width Marker Nail Section
        'width_marker_nail',
        'width_marker_nail_comment',
        
        // Iron Hammer Marker Section
        'iron_hammer_marker',
        'iron_hammer_alphabet',
        'iron_hammer_comment',
        
        // Tin Plate Section
        'has_tin_plate',
        'tin_plate_no',
        'tin_plate_comment',
        
        // QR Code Section
        'has_qr_code',
        'qr_code_is_working',
        'qr_picture_path',
        'qr_picture_comment',
        
        // White Stripes Section
        'has_white_stripes',
        'white_stripes_is_bright',
        'net_drum_quantity',
        'pukat_tunda_comment',
        
        // Vessel Dimensions
        'length_udv',
        'width_udv',
        'depth_udv',
        'grt_total',
        
        // UGV Measurements
        'ugv_a',
        'ugv_b',
        'ugv_c',
        'ugv_d',
        'ugv_e',
        'ugv_f',
        
        // Vessel Pictures
        'vessel_picture_left_path',
        'vessel_picture_right_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',
        'vessel_picture_overall_path',
        
        // Audit fields
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'application_id' => 'string',
        'created_by' => 'string',
        'updated_by' => 'string',
        'deleted_by' => 'string',
        
        // Boolean fields
        'registration_number_is_punch' => 'boolean',
        'registration_number_is_paint' => 'boolean',
        'pilot_house_paint_true' => 'boolean',
        'pilot_house_paint_bright' => 'boolean',
        'pilot_house_has_zone_code' => 'boolean',
        'pilot_house_on_roof' => 'boolean',
        'width_marker_nail' => 'boolean',
        'iron_hammer_marker' => 'boolean',
        'has_tin_plate' => 'boolean',
        'has_qr_code' => 'boolean',
        'qr_code_is_working' => 'boolean',
        'has_white_stripes' => 'boolean',
        'white_stripes_is_bright' => 'boolean',
        
        // Numeric fields
        'net_drum_quantity' => 'integer',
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

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
