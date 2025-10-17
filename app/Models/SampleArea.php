<?php

namespace App\Models;

use App\Traits\createdKey;
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class SampleArea extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';
    public $incrementing = false;

    // Protect only 'id', allow other mass assignment including 'supporting_doc'
    protected $guarded = ['id'];

    protected $casts = [
        'location' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'issued_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        // no casting needed for supporting_doc since it's a string by default
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function reports()
    {
        return $this->hasMany(SampleAreaReport::class, "sample_area_id", "id");
    }

    public function items()
    {
        return $this->hasMany(SampleAreaItems::class, "sample_area_id");
    }

    public function history()
    {
        return $this->hasMany(SampleAreaHistories::class, "sample_area_id")->orderBy('created_at');
    }

    public function area_location()
    {
        return $this->hasMany(SampleAreaLocation::class, "sample_area_id");
    }

    public function state()
    {
        return $this->belongsTo(CodeMaster::class, 'state_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(CodeMaster::class, 'district_id', 'id');
    }

    public function hub()
    {
        return $this->belongsTo(CodeMaster::class, 'hub_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(CodeMaster::class, 'status_id', 'id');
    }

    public function penerima()
    {
        return $this->hasMany(SampleAreaNotice::class, 'sample_area_id', 'id')
            ->where('type', "penerima")
            ->orderBy('sort');
    }

    public function sk()
    {
        return $this->hasMany(SampleAreaNotice::class, 'sample_area_id', 'id')
            ->where('type', "sk")
            ->orderBy('sort');
    }

    // Scopes
    public function scopeFilterByStatus($query, $code, $operator = "=")
    {
        if (is_array($code)) {
            return $query->whereIn('status_id', CodeMaster::getCodeMasterIdByTypeCode('sample_area_open', $code));
        } else {
            return $query->where('status_id', $operator, CodeMaster::getCodeMasterIdByTypeCode('sample_area_open', $code));
        }
    }

    public function scopeFilterBySearch($query, $name, $icno)
    {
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

    public function applications()
    {
        return $this->hasMany(SampleAreaApplication::class, 'sample_area_id');
    }

    protected function runSoftDelete()
    {
        parent::runSoftDelete();
    }
}
