<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Pptpu extends Model
{
    use SoftDeletes;

    protected $table = 'application_change_vessel_tool';

    protected $fillable = [
        'user_id',
        'no_pendaftaran_vesel',
        'peralatan_asal',
        'no_rujukan',
        'peralatan_ditukar',
        'jenis_peralatan',
        'alasan_tukar',
        'perakuan_permohonan',
        'perakuan_bersyarat',
        'status_permohonan',
        'pegawai_semakan',
        'status_semakan_pegawai',
        'created_by',
        'updated_by',
    ]; 

    
}
