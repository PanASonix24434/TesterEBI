<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class CulturedShell extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;


    protected $guarded = [
        'id', 
    ];
    

    protected $casts = [
        'location'=>'array',
        'skl_license_date'=>'date',
        'skl_expiry_date'=>'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeFilterByStatus($query,$code, $operator = "=")
    {
        if (is_array($code)) {
            return $query->whereIn('status_id', CodeMaster::getCodeMasterIdByTypeCode('cultured_application', $code));
        } else {
            return $query->where('status_id',$operator,CodeMaster::getCodeMasterIdByTypeCode('cultured_application',$code));
        }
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

    public function user(){
        return $this->belongsTo(User::class, 'created_by',  'id');
    }

    public function vessel()
{
    return $this->belongsTo(Vessel::class, 'vessel_no', 'id'); 
    // 'vessel_no' is FK in this table, 'id' is PK in Vessel table
}

    public function status(){
        return $this->belongsTo(CodeMaster::class, 'status_id', 'id');
    }

    public function history(){
        return $this->hasMany(CulturedShellHistory::class, 'cultured_shells_id')->orderBy('created_at', 'ASC');
    }

    public function payment_details(){
        return $this->hasMany(CulturedShellDetails::class, 'cultured_shells_id');
    }

}
