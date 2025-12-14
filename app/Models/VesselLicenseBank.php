<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VesselLicenseBank extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vessel_license_app_id',
        'bank_name',
    ];

    protected $casts = [
        'current_account_statement_rm' => 'decimal:2',
        'company_assets_rm' => 'decimal:2',
        'transaction_status' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }

    public function statements(): HasMany
    {
        return $this->hasMany(VesselBankStatement::class, 'vessel_bank_id');
    }
}
