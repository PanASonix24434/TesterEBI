<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class ApplicationReceiptItem extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'application_receipt_items';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'application_receipt_id',
        'description',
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

    public function receipt()
    {
        return $this->belongsTo(ApplicationReceipt::class, 'application_receipt_id', 'id');
    }
}
