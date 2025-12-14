<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class GK_01_ApplicationInspection extends BaseModel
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


    public function Vessel(){
        return $this->hasOne(GK_01_ApplicationInspectionVessel::class,'gk01_applications_inspection_id');
    }

    public function Detail(){
        return $this->hasOne(GK_01_ApplicationInspectionDetail::class ,'gk01_applications_inspection_id');
    }

    public function Engine(){
        return $this->hasOne(GK_01_ApplicationInspectionEngines::class,'gk01_applications_inspection_id');
    }

    public function Catch(){
        return $this->hasOne(GK_01_ApplicationInspectionCatch::class,'gk01_applications_inspection_id');
    }

    public function Item(){
        return $this->hasOne(GK_01_ApplicationInspectionItem::class,'gk01_applications_inspection_id');
    }

    public function Security(){
        return $this->hasOne(GK_01_ApplicationInspectionSecurities::class,'gk01_applications_inspection_id');
    }

    public function Voyage(){
        return $this->hasOne(GK_01_ApplicationInspectionVoyages::class,'gk01_applications_inspection_id');
    }

    public function inspection_by(){
        return $this->belongsTo(User::class,'created_by');
    }
}
