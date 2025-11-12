<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bApplyDateHobOne extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04b_apply_date_hob_one';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'review_flag',
        'inspection_date',
        'inspection_time',
        'inspection_location',
        'lokasi_confirm_flag',
        'ketua_officer_id',
        'teknikal_officer_id',
        'keselamatan_officer_id',
        'review_remarks',
        'inspection_confirm_flag',
        'inspection_date_new',
        'inspection_time_new',
        'inspection_location_new',
        'inspection_change_remarks',
        'kc_bio_id',
        'final_remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'review_flag'         => 'boolean',
        'inspection_date'     => 'date',
        'inspection_date_new' => 'date',
        'inspection_time_new' => 'string',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (! $model->getKey()) {
                $model->setAttribute($model->getKeyName(), (string) Str::uuid());
            }
        });
    }

    public function ppv04b()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }

    public function kcBio()
    {
        return $this->belongsTo(User::class, 'kc_bio_id');
    }
}