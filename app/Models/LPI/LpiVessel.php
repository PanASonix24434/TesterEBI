<?php
namespace App\Models\LPI;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LpiVessel extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'lpi_vessels';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'lpi_inspection_id',

        // width marker
        'width_marker_nail',
        'width_marker_nail_comment',

        // pilot house
        'pilot_house_paint_true',
        'pilot_house_paint_bright',
        'pilot_house_has_zone_code',
        'pilot_house_alphabet',
        'pilot_house_on_roof',
        'pilot_house_comment',

        // iron hammer
        'iron_hammer_marker',
        'iron_hammer_alphabet',
        'iron_hammer_comment',

        // registration number
        'registration_number_is_punch',
        'registration_number_is_paint',
        'registration_number_comment',

        // tinplate (MISSING before)
        'tinplate',
        'tinplate_no',
        'tinplate_path',

        // QR
        'has_qr_code',
        'qr_code_is_working',
        'qr_picture_path',
        'qr_picture_comment',

        // stripes
        'has_white_stripes',
        'white_stripes_is_bright',

        // net drum + comment
        'net_drum_quantity',
        'pukat_tunda_comment', // was trawl_net_comment

        // measurements
        'length_udv',
        'width_udv',
        'depth_udv',
        'grt_total',

        // ugv parts
        'ugv_a',
        'ugv_b',
        'ugv_c',
        'ugv_d',
        'ugv_e',
        'ugv_f',
        'ugv_g', // MISSING before

        // images
        'vessel_picture_left_path',
        'vessel_picture_right_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',
        'vessel_picture_overall_path',

        'created_by',
        'updated_by',
        'deleted_by',
        'is_active',
    ];

    protected $casts = [
        // booleans
        'width_marker_nail' => 'bool',
        'pilot_house_paint_true' => 'bool',
        'pilot_house_paint_bright' => 'bool',
        'pilot_house_has_zone_code' => 'bool',
        'pilot_house_on_roof' => 'bool',
        'iron_hammer_marker' => 'bool',
        'registration_number_is_punch' => 'bool',
        'registration_number_is_paint' => 'bool',
        'tinplate' => 'bool', // NEW
        'has_qr_code' => 'bool',
        'qr_code_is_working' => 'bool',
        'has_white_stripes' => 'bool',
        'white_stripes_is_bright' => 'bool',
        'is_active' => 'bool',

        // numerics
        'net_drum_quantity' => 'int',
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
        'ugv_g' => 'decimal:2', // NEW
    ];

    public function inspection()
    {
        return $this->belongsTo(LpiInspection::class,  'id');
    }

}
