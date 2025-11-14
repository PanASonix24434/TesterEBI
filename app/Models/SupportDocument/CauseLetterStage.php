<?php

namespace App\Models\SupportDocument;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CauseLetterStage extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'cause_letter_id',
        'user_id',
        'cause_letter_workflow_id',
        'status',
        'notes'
    ];

    public function causeLetter()
    {
        return $this->belongsTo(CauseLetter::class);
    }

    public function causeLetterWorkflow()
    {
        return $this->belongsTo(CauseLetterWorkflow::class);
    }
}
