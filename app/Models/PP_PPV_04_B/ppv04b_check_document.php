<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ppv04b_check_document extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_check_document';

    protected $fillable = [
        'ppv04b_id',

        // FAD
        'review_flag',
        'remarks',
        'fad_reviewer_id',
        'fad_reviewed_at',

        // KDP
        'support_review_flag',
        'support_flag',
        'support_remarks',
        'kdp_reviewer_id',
        'kdp_reviewed_at',

        // Audit
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'review_flag'          => 'boolean',
        'support_review_flag'  => 'boolean',
        'support_flag'         => 'boolean',
        'fad_reviewed_at'      => 'datetime',
        'kdp_reviewed_at'      => 'datetime',
        'ppv04b_id'            => 'string',
        'fad_reviewer_id'      => 'string',
        'kdp_reviewer_id'      => 'string',
        'created_by'           => 'string',
        'updated_by'           => 'string',
        'deleted_by'           => 'string',
    ];

    /* ---------------- Relationships ---------------- */
    public function application()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id', 'id');
    }

    public function fadReviewer()
    {
        return $this->belongsTo(User::class, 'fad_reviewer_id');
    }

    public function kdpReviewer()
    {
        return $this->belongsTo(User::class, 'kdp_reviewer_id');
    }

    /* ---------------- Mutators ---------------- */
    public function setFadReviewerIdAttribute($value)
    {
        $this->attributes['fad_reviewer_id'] = substr((string) $value, 0, 36);
    }

    public function setKdpReviewerIdAttribute($value)
    {
        $this->attributes['kdp_reviewer_id'] = substr((string) $value, 0, 36);
    }

    public function setCreatedByAttribute($value)
    {
        $this->attributes['created_by'] = substr((string) $value, 0, 36);
    }

    public function setUpdatedByAttribute($value)
    {
        $this->attributes['updated_by'] = substr((string) $value, 0, 36);
    }

    public function setDeletedByAttribute($value)
    {
        $this->attributes['deleted_by'] = substr((string) $value, 0, 36);
    }

    /* ---------------- Scopes (handy) ---------------- */
    public function scopeFadLengkap($q)   { return $q->where('review_flag', true); }
    public function scopeFadTidak($q)     { return $q->where('review_flag', false); }
    public function scopeKdpLengkap($q)   { return $q->where('support_review_flag', true); }
    public function scopeKdpTidak($q)     { return $q->where('support_review_flag', false); }
    public function scopeSokong($q)       { return $q->where('support_flag', true); }
    public function scopeTidakSokong($q)  { return $q->where('support_flag', false); }
}
