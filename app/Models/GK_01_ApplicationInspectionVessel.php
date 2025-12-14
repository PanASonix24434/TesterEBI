<?php

namespace App\Models;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class GK_01_ApplicationInspectionVessel extends BaseModel
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [
    
    ];

    protected $casts = [
        'tinplate'=>'array',
        'paku_penanda' => 'array',
        'rumah_kemudi' => 'array',
        'tanda_penukul_besi' => 'array',
        'no_pendaftaran_vesel' => 'array',
        'qr_code' => 'array',
        'tunda_berlesen' => 'array',
        'ukuran_dimensi_vesel' => 'array',
        'ukuran_geometri_vesel' => 'array',
        'gambar_vesel' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
}
