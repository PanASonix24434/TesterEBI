<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ppv04b_agree_vessel_number extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04b_agree_vessel_numbers';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ppv04b_id',
        'vessel_registration_no',
        'owner_consent',
        'declaration',
        'agreed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'owner_consent' => 'boolean',
        'declaration'   => 'boolean',
        'agreed_at'     => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (! $model->getKey()) {
                $model->setAttribute($model->getKeyName(), (string) Str::uuid());
            }
        });
    }

    public function application()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }
}