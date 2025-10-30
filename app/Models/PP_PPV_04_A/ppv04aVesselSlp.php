<?php

namespace App\Models\PP_PPV_04_A;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselSlp extends Model
{
    // Table name (optional since Laravel will infer it, but explicit for clarity)
    protected $table = 'ppv04a_vessel_slp';

    // Timestamps
    public $timestamps = true;

    // Primary key setup
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Mass assignment fields
    protected $fillable = [
        'application_id',
        'need_slp',
        'activity_name',
        'place_from',
        'place_to',
        'created_by',
    ];

    // Dates mutator (if you'd like Carbon instances for date fields)
    protected $casts = [
        'need_slp' => 'boolean',
    ];

     protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}