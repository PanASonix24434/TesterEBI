<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bCheckDocumentOne extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_check_document_one';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'review_flag',
        'review_remarks',
        'review_reviewer_id',
        'review_reviewed_at',        
        'support_review_flag',
        'support_flag',
        'asal_flag',
        'support_remarks',
        'support_reviewer_id',
        'support_reviewed_at',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'review_flag'         => 'boolean',
        'review_reviewed_at'  => 'datetime',
        'support_review_flag' => 'boolean',
        'support_flag'        => 'boolean',
        'asal_flag'           => 'boolean',
        'support_reviewed_at' => 'datetime',
        'ppv04b_id'           => 'string',
        'review_reviewer_id'  => 'string',
        'support_reviewer_id' => 'string',
        'created_by'          => 'string',
        'updated_by'          => 'string',
        'deleted_by'          => 'string',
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

    public function reviewReviewer()
    {
        return $this->belongsTo(User::class, 'review_reviewer_id');
    }

    public function supportReviewer()
    {
        return $this->belongsTo(User::class, 'support_reviewer_id');
    }
}
