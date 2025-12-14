<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class ZonABVesselPaymentItem extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'ppv35_vessel_payment_items';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'payment_id',       // Changed from application_receipt_id to match controller
        'item',             // Changed from description to match controller
        'amount',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (empty($m->id)) $m->id = (string) Str::uuid();
        });
    }

    public function payment()
    {
        return $this->belongsTo(ZonABVesselPayment::class, 'payment_id', 'id');
    }
}
