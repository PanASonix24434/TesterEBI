<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselLicenseVessel extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vessel_license_app_id',
        'acquisition_type',
        'location',
        'shipyard_state',
        'shipyard_name',
        'shipyard_address',
        'shipyard_district',
        'shipyard_postcode',
        'is_registered',
        'vessel_reg_no',
        'vessel_state_reg',
        'vessel_location',
        'request_equipment_group',
        'skin_type',
        'vessel_length',
        'vessel_width',
        'vessel_depth',
        'vessel_load',
        'engine_brand',
        'engine_type',
        'engine_model',
        'engine_power',
        'engine_no',
        'is_passed',
        'remarks',
        'is_accepted',
        'change_condition_type',
        'new_acquisition_type',
        'reason_new_acquisition',
        'new_location',
        'new_location_reason',
        'new_equipment',
        'new_equipment_reason',
        'status',
        'kct_review',
        'kct_remarks',
        'spt_appr_letter',
        'spt_ref_no',
        'spt_remarks',
        'vessel_load_gt',
        'vessel_base_name',
        'vessel_base_district',
        'vessel_base_city',
        'fishing_area',
        'vessel_state',
        'vessel_country'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }
}
