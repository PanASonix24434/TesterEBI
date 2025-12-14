<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengesahan extends Model
{
    use HasFactory;

    protected $table = 'pengesahan';

    protected $fillable = [
        'permohonan_id',
        'no_pin',
        'no_rujukan',
        'status_pengesahan_benih',
        'tarikh_disemak',
        'status_pengesahan_kebun',
        'tarikh_pengesahan_kebun',

        // New fields added here
        'tarikh_pergerakan_dari',
        'tarikh_pergerakan_hingga',
        'jenis_kenderaan',
         'no_pendaftaran_kenderaan'
    ];

    protected $casts = [
        'tarikh_disemak' => 'date',
        'tarikh_pengesahan_kebun' => 'date',
        
        // New date casts
        'tarikh_pergerakan_dari' => 'date',
        'tarikh_pergerakan_hingga' => 'date',
    ];

    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class, 'permohonan_id', 'id');
    }
}
