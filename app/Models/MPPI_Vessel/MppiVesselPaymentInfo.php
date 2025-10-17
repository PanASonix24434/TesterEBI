<?php

namespace App\Models\MPPI_Vessel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class MppiVesselPaymentInfo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_payment_info';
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
        return $this->belongsTo(MppiVesselPayment::class, 'payment_id');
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
