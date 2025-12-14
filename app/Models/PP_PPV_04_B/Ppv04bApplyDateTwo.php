<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

use App\Models\Ppv04b;

class Ppv04bApplyDateTwo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04b_apply_date_two';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'inspection_date_new_one',
        'inspection_time_new_one',
        'inspection_location_one',
        'inspection_declaration_one',
        'inspection_confirm_flag_two',
        'inspection_date_new_two',
        'inspection_time_new_two',
        'inspection_location_new_two',
        'inspection_change_remarks_two',
        'pk_spt_id',
        'fa_d_id',
        'kdp_id',
        'pkej_id',
        'ppn_jpls_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'inspection_date_new_one' => 'date',
        'inspection_time_new_one' => 'string',
        'inspection_declaration_one' => 'boolean',
        'inspection_date_new_two' => 'date',
        'inspection_time_new_two' => 'string',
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
}