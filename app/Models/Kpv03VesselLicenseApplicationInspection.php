<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class Kpv03VesselLicenseApplicationInspection extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [
    
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function scopeFilterByStatus($query,$type,$code, $operator = "=")
    {
        if (is_array($code)) {
            return $query->whereIn('status_id', CodeMaster::getCodeMasterIdByTypeCode(self::status_code($type), $code));
        } else {
            return $query->where('status_id',$operator,CodeMaster::getCodeMasterIdByTypeCode(self::status_code($type),$code));
        }
    }

    public function inspection_by(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function Vessel(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionVessel::class,'vessel_license_applications_inspections_id');
    }

    public function Detail(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionDetails::class ,'vessel_license_applications_inspections_id');
    }

    public function Engine(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionEngine::class,'vessel_license_applications_inspections_id');
    }

    public function Item(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionItem::class,'vessel_license_applications_inspections_id');
    }

    public function Catch(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionCatch::class,'vessel_license_applications_inspections_id');
    }

    public function Security(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionSecurity::class,'vessel_license_applications_inspections_id');
    }

    public function Voyage(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInspectionVoyage::class,'vessel_license_applications_inspections_id');
    }
}
