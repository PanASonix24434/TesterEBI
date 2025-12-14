<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bCheckGaDocument extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_check_ga_document';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'review_flag_1',
        'verification_flag_1',
        'remarks_1',
        'ga_file',
        'declaration',
        'review_flag_2',
        'remarks_2',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'ppv04b_id'           => 'string',
        'review_flag_1'       => 'boolean',
        'verification_flag_1' => 'boolean',
        'declaration'         => 'boolean',
        'review_flag_2'       => 'boolean',
        'created_by'          => 'string',
        'updated_by'          => 'string',
        'deleted_by'          => 'string',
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