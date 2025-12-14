<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\User;

class Ppv04bNoPin extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_no_pin';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'review_flag_stage1',
        'pelupusan_status_stage1',
        'remarks_stage1',
        'old_license_no_stage2',
        'old_grant_no_stage2',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'review_flag_stage1'      => 'boolean',
        'pelupusan_status_stage1' => 'string',
        'remarks_stage1'          => 'string',
        'pin_code'                => 'string',
        'pin_generated_at'        => 'datetime',
        'old_license_no_stage2'   => 'string',
        'old_grant_no_stage2'     => 'string',
        'created_by'              => 'string',
        'updated_by'              => 'string',
        'deleted_by'              => 'string',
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}