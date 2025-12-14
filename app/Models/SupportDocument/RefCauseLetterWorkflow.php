<?php

namespace App\Models\SupportDocument;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RefCauseLetterWorkflow extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'step_order',
        'role',
        'condition'
    ];

    public function causeWorkflow()
    {
        return $this->hasMany(CauseLetterWorkflow::class);
    }
}
