<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselBankStatement extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_bank_statements';

    protected $fillable = [
        'month',
        'vessel_bank_id',
        'debit',
        'credit',
        'closing_balance'
    ];
}
