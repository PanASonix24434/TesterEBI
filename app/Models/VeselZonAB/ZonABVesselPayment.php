<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class ZonABVesselPayment extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'ppv35_vessel_payments';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'application_id',
        'receipt_no',
        'receipt_date',
        'attachment_path',
        'total_amount',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (empty($m->id)) $m->id = (string) Str::uuid();
        });
    }

    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(ZonABVesselPaymentItem::class, 'payment_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
