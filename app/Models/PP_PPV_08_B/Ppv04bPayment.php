<?php

namespace App\Models\PP_PPV_08_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bPayment extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_payment';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'ppv04b_id',
        'receipt_number',
        'receipt_date',
        'receipt_file_path',
        'receipt_total_amount',
        'receipt_items',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'receipt_items' => 'array',
        'receipt_total_amount' => 'decimal:2',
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

    public function application()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }
}