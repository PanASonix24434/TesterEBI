<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class ApplicationReceipt extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'application_receipts';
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
        return $this->belongsTo(Application::class, 'application_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(ApplicationReceiptItem::class, 'application_receipt_id', 'id');
    }
}
