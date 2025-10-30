<?php

namespace App\Models\PP_PPV_04_A;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselPaymentInfo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04a_vessel_payment_info';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'payment_id',
        'items',
        'amount',
        'created_by',
        'updated_by',
    ];

    public function payment()
    {
        return $this->belongsTo(ppv04aVesselPayment::class, 'payment_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
