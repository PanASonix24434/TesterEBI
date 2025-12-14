<?php

namespace App\Models;

use App\Traits\createdKey;
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class SampleAreaApplication extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [
        'id', 
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function sample_area(){
        return $this->belongsTo(SampleArea::class,'sample_area_id');
    }

    public function status(){
        return $this->belongsTo(CodeMaster::class, 'status_id', 'id');
    }

    public function history(){
        return $this->hasMany(SampleAreaApplicationHistory::class,"sample_area_application_id")->orderBy('created_at');
    }

    public function item(){
        return $this->belongsTo(SampleAreaItems::class,'sample_area_items_id');
    }

    public function lokasi(){
        return $this->belongsTo(SampleAreaLocation::class,'sample_area_location_id');
    }

    public function hub(){
        return $this->belongsTo(CodeMaster::class,'sample_area_hub_id');
    }

    public function payment_details(){
        return $this->hasMany(SampleAreaApplicationDetails::class,'sample_area_application_id');
    }

    public function scopeFilterByStatus($query,$code, $operator = "=")
    {
        if (is_array($code)) {
            return $query->whereIn('status_id', CodeMaster::getCodeMasterIdByTypeCode('sample_area_application', $code));
        } else {
            return $query->where('status_id',$operator,CodeMaster::getCodeMasterIdByTypeCode('sample_area_application',$code));
        }
    }

 public function vessel()
{
    return $this->belongsTo(Vessel::class, 'vessel_no', 'id'); 
    // 'vessel_no' is FK in this table, 'id' is PK in Vessel table
}

    public function scopeFilterBySearch($query,$name,$icno){
        return $query->when($name || $icno, function ($q) use ($name, $icno) {
                    $q->whereHas('user', function ($userQuery) use ($name, $icno) {
                        $userQuery->where(function ($query) use ($name, $icno) {
                            if (!empty($name)) {
                                $query->where('name', 'like', "%$name%");
                            }
                            if (!empty($icno)) {
                                $query->orWhere('username', 'like', "%$icno%");
                            }
                        });
                    });
                });
    }
}
