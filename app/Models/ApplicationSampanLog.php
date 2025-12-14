<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ApplicationSampanLog extends Model
{
    use HasUuids;

    protected $fillable = [
        'application_id',
        'status',
        'created_by',
    ];

    public function application()
    {
        return $this->belongsTo(ApplicationSampan::class, 'application_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
