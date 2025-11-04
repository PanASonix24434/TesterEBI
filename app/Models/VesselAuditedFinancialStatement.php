<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselAuditedFinancialStatement extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'vessel_audited_financial_statements';
    protected $fillable = [
        'vessel_license_app_id',
        'year',
        'profit_loss_amount',
    ];
}
