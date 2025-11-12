<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bCheck212 extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_check_212';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ppv04b_id',
        'review_flag_1',
        'review_flag_2',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'review_flag_1' => 'boolean',
        'review_flag_2' => 'boolean',
        'ppv04b_id'     => 'string',
        'remarks'       => 'string',
        'created_by'    => 'string',
        'updated_by'    => 'string',
        'deleted_by'    => 'string',
    ];

    protected static function booted(): void
    {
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
}