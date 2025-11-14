<?php

namespace App\Models\SupportDocument;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CauseLetterAttachment extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'cause_letter_id',
        'user_id',
        'attachment_path',
        'attachment_type',
        'status',
        'file_reason'
    ];

    public function causeLetter()
    {
        return $this->belongsTo(CauseLetter::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
