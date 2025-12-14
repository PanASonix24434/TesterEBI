<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class GK_01_Application extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    public static function status_code($type){
        return "GK_".$type."_application_status";
    }

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'engine_brand' => 'array',
        'engine_model' => 'array', 
        'engine_horse_power' => 'array',
        'engine_serial_number' => 'array'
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
        return $this->hasMany(GK_01_ApplicationHistory::class, 'gk01_applications_id')->orderBy('created_at','asc');
    }

    public function document(){
        return $this->hasMany(GK_01_ApplicationDocument::class, 'gk01_applications_id');
    }

    public function inspection(){
        return $this->hasMany(GK_01_ApplicationInspection::class, 'gk01_applications_id');
    }
}
