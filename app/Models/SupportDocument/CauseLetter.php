<?php

namespace App\Models\SupportDocument;

use App\Models\Vessel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CauseLetter extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'vessel_id',
        'cause_letter_year',
        'current_workflow_id',
        'next_workflow_id',
        'status'
    ];

    public function vessel()
    {
        return $this->belongsTo(Vessel::class);
    }

    public function attachments()
    {
        return $this->hasMany(CauseLetterAttachment::class);
    }

    public function comments()
    {
        return $this->hasMany(CauseLetterComments::class);
    }

    public function workflows()
    {
        return $this->hasMany(CauseLetterWorkflow::class);
    }

    public function stages()
    {
        return $this->hasMany(CauseLetterStage::class);
    }
}
