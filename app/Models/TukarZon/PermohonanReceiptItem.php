<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanReceiptItem extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_receipt_items';

    protected $fillable = [
        'permohonan_receipt_id',
        'description',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(PermohonanReceipt::class, 'permohonan_receipt_id');
    }
}

