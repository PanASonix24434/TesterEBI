<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class Kpv03VesselLicenseApplication extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    public static function status_code($type){
        return "vessel_".$type."_license_application_status";
    }

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'fail_sokongan'=>'array',
        'industry'   => 'array',
        'inspection_date'=>'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function scopeFilterByStatus($query,$type,$code, $operator = "=")
    {
        if (is_array($code)) {
            return $query->whereIn('status_id', CodeMaster::getCodeMasterIdByTypeCode(self::status_code($type), $code));
        } else {
            return $query->where('status_id',$operator,CodeMaster::getCodeMasterIdByTypeCode(self::status_code($type),$code));
        }
    }

    public function scopeApplicationType($query,$code){
        return $query->where('application_type',$code);
    }

    public function user(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function status(){
        return $this->belongsTo(CodeMaster::class, 'status_id', 'id');
    }

    public function history(){
        return $this->hasMany(Kpv03VesselLicenseApplicationHistory::class, 'vessel_license_applications_id')->orderBy('created_at','asc');
    }

    public function vessel(){
        return $this->belongsTo(Vessel::class,'vessel_id');
    }


    public function state(){
        return $this->belongsTo(CodeMaster::class, 'state_id', 'id'); 
    }

     public function district(){
        return $this->belongsTo(CodeMaster::class, 'district_id', 'id');
    }
    public function finance(){
        return $this->hasMany(Kpv03VesselLicenseApplicationFinance::class, 'vessel_license_applications_id','id');
    }

    //pemegang
    public function shareholders()
    {
        return $this->hasMany(Kpv03VesselLicenseApplicationShareholder::class, 'vessel_license_applications_id');
    }

    //direktor
    public function directors()
    {
        return $this->hasMany(Kpv03VesselLicenseApplicationDirector::class, 'vessel_license_applications_id');
    }

    //benefisial
    public function beneficialOwners()
    {
        return $this->hasMany(Kpv03VesselLicenseApplicationBenificialOwner::class, 'vessel_license_applications_id');
    }
    
    public function information(){
        return $this->hasOne(Kpv03VesselLicenseApplicationInformation::class,'vessel_license_applications_id');
    }

    public function inspection(){
        return $this->hasMany(Kpv03VesselLicenseApplicationInspection::class, 'vessel_license_applications_id');
    }
}
