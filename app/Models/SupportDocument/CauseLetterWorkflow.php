<?php

namespace App\Models\SupportDocument;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CauseLetterWorkflow extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'cause_letter_id',
        'ref_cause_letter_workflow_id',
        'status',
    ];

    public function causeLetter()
    {
        return $this->belongsTo(CauseLetter::class);
    }

    public function workflow()
    {
        return $this->belongsTo(RefCauseLetterWorkflow::class);
    }

    public function causeLetterStage()
    {
        return $this->hasMany(CauseLetterStage::class);
    }
}
