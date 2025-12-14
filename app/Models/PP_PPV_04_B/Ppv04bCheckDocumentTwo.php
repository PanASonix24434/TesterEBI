<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bCheckDocumentTwo extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_check_document_two';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'support_review_flag_stage1',
        'support_flag_stage1',
        'asal_flag_stage1',
        'support_remarks_stage1',
        'support_reviewer_id_stage1',
        'support_reviewed_at_stage1',
        'support_review_flag_stage2',
        'support_flag_stage2',
        'asal_flag_stage2',
        'support_remarks_stage2',
        'support_reviewer_id_stage2',
        'support_reviewed_at_stage2',
        'support_review_flag_stage3',
        'support_flag_stage3',
        'asal_flag_stage3',
        'support_remarks_stage3',
        'support_reviewer_id_stage3',
        'support_reviewed_at_stage3',
        'decision_review_flag_stage4',
        'decision_flag_stage4',
        'decision_remarks_stage4',
        'decision_reviewer_id_stage4',
        'decision_reviewed_at_stage4',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'support_review_flag_stage1' => 'boolean',
        'support_flag_stage1'        => 'boolean',
        'asal_flag_stage1'           => 'boolean',
        'support_reviewed_at_stage1' => 'datetime',
        'support_review_flag_stage2' => 'boolean',
        'support_flag_stage2'        => 'boolean',
        'asal_flag_stage2'           => 'boolean',
        'support_reviewed_at_stage2' => 'datetime',
        'support_review_flag_stage3' => 'boolean',
        'support_flag_stage3'        => 'boolean',
        'asal_flag_stage3'           => 'boolean',
        'support_reviewed_at_stage3' => 'datetime',
        'decision_review_flag_stage4' => 'boolean',
        'decision_flag_stage4'        => 'boolean',
        'decision_reviewed_at_stage4' => 'datetime',
        'ppv04b_id'                   => 'string',
        'support_reviewer_id_stage1'  => 'string',
        'support_reviewer_id_stage2'  => 'string',
        'support_reviewer_id_stage3'  => 'string',
        'decision_reviewer_id_stage4' => 'string',
        'created_by'                  => 'string',
        'updated_by'                  => 'string',
        'deleted_by'                  => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (! $model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function ppv04b()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }

    public function stageOneReviewer()
    {
        return $this->belongsTo(User::class, 'support_reviewer_id_stage1');
    }

    public function stageTwoReviewer()
    {
        return $this->belongsTo(User::class, 'support_reviewer_id_stage2');
    }

    public function stageThreeReviewer()
    {
        return $this->belongsTo(User::class, 'support_reviewer_id_stage3');
    }

    public function stageFourReviewer()
    {
        return $this->belongsTo(User::class, 'decision_reviewer_id_stage4');
    }
}