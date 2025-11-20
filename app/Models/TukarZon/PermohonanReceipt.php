<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermohonanReceipt extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_receipts';

    protected $fillable = [
        'permohonan_id',
        'receipt_no',
        'receipt_date',
        'total_amount',
        'attachment_path',
        'attachment_name',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PermohonanReceiptItem::class, 'permohonan_receipt_id');
    }
}

