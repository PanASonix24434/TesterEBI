<?php

namespace App\Models\PP_PPV_04_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PP_PPV_04_A\kelulusan_04a;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class aktiviti_slp_04a extends Model
{
    use SoftDeletes;
    protected $table = 'aktiviti_slp_04a';

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'kelulusan_uuid',
        // step 1
        'bil',
        'tujuan',
        'dari',
        'ke',


        // Audit & status tracking
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'read_by',
    ];

    public function kelulusan()
    {
        return $this->belongsTo(kelulusan_04a::class, 'kelulusan_uuid', 'uuid');
    }
}
