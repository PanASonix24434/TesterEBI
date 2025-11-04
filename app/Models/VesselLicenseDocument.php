<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselLicenseDocument extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vessel_license_app_id',
        'project_paper_work',
        'is_project_paper_work_verify',
        'e_form',
        'is_e_form_verify',
        'business_profile',
        'is_business_profile_verify',
        'form_9',
        'is_form_9_verify',
        'form_24',
        'is_form_24_verify',
        'form_44',
        'is_form_44_verify',
        'form_49',
        'is_form_49_verify',
        'associated_docs',
        'is_associated_docs_verify',
        'associated_profit',
        'is_associated_profit_verify',
        'registered_coop',
        'is_registered_coop_verify',
        'coop_profit',
        'is_coop_profit_verify',
        'maa',
        'is_maa_verify',
        'beneficial_doc',
        'is_beneficial_doc_verify',
        'latest_bank_statement_1',
        'is_latest_bank_statement_1_verify',
        'latest_bank_statement_2',
        'is_latest_bank_statement_2_verify',
        'latest_bank_statement_3',
        'is_latest_bank_statement_3_verify',
        'audited_statement',
        'is_audited_statement_verify',
        'others',
        'is_others_verify',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }
    public function files()
    {
        return $this->hasMany(VesselLicenseDocumentFile::class);
    }

    public function latestBankStatements()
    {
        return $this->files()->where('type', 'latest_bank_statement');
    }

    public function auditedStatements()
    {
        return $this->files()->where('type', 'audited_statement');
    }

    public function supportingDocs()
    {
        return $this->files()->where('type', 'supporting_doc');
    }
    public function icPassports()
    {
        return $this->files()->where('type', 'ic_passport');
    }
    public function assetCompanies()
    {
        return $this->files()->where('type', 'asset_company');
    }
}
