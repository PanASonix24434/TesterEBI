<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

use App\Models\Ppv04b;

class ppv04b_apply_date extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04b_apply_dates';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ppv04b_id',
        'inspection_date',
        'inspection_time',
        'inspection_location',
        'inspection_remarks',
        'inspection_confirm_flag',
        'inspection_date_new',
        'inspection_time_new',
        'inspection_location_new',
        'inspection_change_remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'inspection_date'     => 'date',
        'inspection_time'     => 'string',
        'inspection_date_new' => 'date',
        'inspection_time_new' => 'string',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (! $model->getKey()) {
                $model->setAttribute($model->getKeyName(), (string) Str::uuid());
            }
        });
    }

    public function ppv04b()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }
}