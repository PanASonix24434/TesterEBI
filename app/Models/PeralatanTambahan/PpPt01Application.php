<?php

namespace App\Models\PeralatanTambahan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidKey;

class PpPt01Application extends Model
{
    use HasFactory, SoftDeletes, UuidKey;

    protected $table = 'pp_pt_01_applications';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'status',
        'reference_no',
        'vessel_id',
        'payload',
        'submitted_at',
        'approved_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];
}
