<?php

namespace App\Models\SupportDocument;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CauseLetterComments extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'cause_letter_id',
        'user_id',
        'comments',
        'status'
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
