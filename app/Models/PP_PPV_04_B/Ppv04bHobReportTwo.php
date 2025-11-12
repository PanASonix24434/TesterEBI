<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bHobReportTwo extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_hob_report_two';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'patuh_11',
        'catat_11',
        'patuh_12',
        'catat_12',
        'patuh_13',
        'catat_13',
        'patuh_14',
        'catat_14',
        'patuh_15',
        'catat_15',
        'patuh_16',
        'catat_16',
        'patuh_17',
        'catat_17',
        'patuh_18',
        'catat_18',
        'patuh_19',
        'catat_19',
        'patuh_110',
        'catat_110',
        'patuh_111',
        'catat_111',
        'patuh_112',
        'catat_112',
        'patuh_113',
        'catat_113',
        'patuh_21',
        'catat_21',
        'patuh_22',
        'catat_22',
        'patuh_23',
        'catat_23',
        'patuh_24',
        'catat_24',
        'patuh_25',
        'catat_25',
        'patuh_26',
        'catat_26',
        'patuh_27',
        'catat_27',
        'patuh_28',
        'catat_28',
        'declaration_1',
        'declaration_2',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'declaration_2' => 'boolean',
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
}