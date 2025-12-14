<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class VesselLicenseTermination extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'vessel_license_terminations';
    protected $keyType = 'string';
    public $incrementing = false;

    public const STATUSES = [
        'draft',
        'fa_d_review_pending',
        'kdp_review_pending',
        'ppw_review_pending',
        'fa_n_review_pending',
        'kcspt_n_review_pending',
        'ppn_decision_pending',    // selain C3
        'ppt_review_pending',      // C3
        'kct_review_pending',      // C3
        'pk_spt_decision_pending', // C3
        'approved',
        'rejected',
    ];

    protected $fillable = [
        'vessel_id',
        'reference_no',
        'created_by',
        'termination_type',
        'application_type',
        'applicant_comment',
        'status',
        // 'vessel_region',
        // 'is_c3',
        'application_date',
        'decision_date',
        'is_approved',
        'pin_no',
        'is_valid_pin'
    ];

    protected $casts = [
        'is_c3' => 'boolean',
        'is_approved' => 'boolean',
        'application_date' => 'date',
        'decision_date' => 'date',
    ];

    public function vessel()   { return $this->belongsTo(\App\Models\Vessel::class, 'vessel_id'); }
    public function creator()  { return $this->belongsTo(\App\Models\User::class, 'created_by'); }
    public function documents(){ return $this->hasMany(\App\Models\VesselLicenseTerminationDocument::class, 'termination_id'); }
    public function reviews()  { return $this->hasMany(\App\Models\VesselLicenseTerminationReview::class, 'termination_id')->latest(); }

    public function scopeActive(Builder $q): Builder { return $q->whereNull('deleted_at'); }

    public function scopeForRoleQueue(Builder $q, string $role): Builder
    {
        return $q->when($role === 'FA (D)', fn($qq) => $qq->where('status','fa_d_review_pending'))
                 ->when($role === 'KDP', fn($qq) => $qq->whereIn('status',['kdp_review_pending','pk_spt_decision_pending']))
                 ->when($role === 'PPW', fn($qq) => $qq->where('vessel_region','sarawak')->where('status','ppw_review_pending'))
                 ->when($role === 'FA (N)', fn($qq) => $qq->where('vessel_region','!=','sarawak')->where('status','fa_n_review_pending'))
                 ->when($role === 'KCSPT(N)', fn($qq) => $qq->where('vessel_region','!=','sarawak')->where('status','kcspt_n_review_pending'))
                 ->when($role === 'PPN', fn($qq) => $qq->where('is_c3',false)->where('status','ppn_decision_pending'))
                 ->when($role === 'PPT', fn($qq) => $qq->where('is_c3',true)->where('status','ppt_review_pending'))
                 ->when($role === 'KCT', fn($qq) => $qq->where('is_c3',true)->where('status','kct_review_pending'))
                 ->when($role === 'PK(SPT)', fn($qq) => $qq->where('is_c3',true)->where('status','pk_spt_decision_pending'));
    }

    public function markApproved(): void {
        $this->forceFill(['status'=>'approved','is_approved'=>true,'decision_date'=>now()])->save();
    }
    public function markRejected(): void {
        $this->forceFill(['status'=>'rejected','is_approved'=>false,'decision_date'=>now()])->save();
    }

    public function lesenTamat(){
        // $this->where(['status'=>'lesen_tamat','is_valid_pin'=>true]);
        return $this->status === 'lesen_tamat' && (bool) $this->is_valid_pin === true;

    }

    public function lesenTamatApproved(){

        return $this->status === 'lesen_tamat' && (bool) $this->is_valid_pin === false;
    }

    public function getApplicationTypeLabelAttribute(): string
    {
        return match ($this->application_type) {
            'baru'    => 'Baru',
            'ditolak' => 'Ditolak',
            default   => ucfirst($this->application_type ?? '-'),
        };
    }
}
