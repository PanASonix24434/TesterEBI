<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bMailInspectionOne extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_mail_inspection_one';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'inspection_confirm_flag',
        'inspection_date_new',
        'inspection_time_new',
        'inspection_location_new',
        'pk_spt_id',
        'fa_d_id',
        'kdp_id',
        'pkej_id',
        'ppn_jpls_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (! $model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function ppv04b()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }

    public function pkSpt()
    {
        return $this->belongsTo(User::class, 'pk_spt_id');
    }

    public function faD()
    {
        return $this->belongsTo(User::class, 'fa_d_id');
    }

    public function kdp()
    {
        return $this->belongsTo(User::class, 'kdp_id');
    }

    public function pkej()
    {
        return $this->belongsTo(User::class, 'pkej_id');
    }

    public function ppnJpls()
    {
        return $this->belongsTo(User::class, 'ppn_jpls_id');
    }
}