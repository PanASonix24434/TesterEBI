<?php

namespace App\Models\PP_PPV_08_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PP_PPV_08_A\Permohonan04a;
use App\Models\PP_PPV_08_A\permohonan_04a;

use Illuminate\Database\Eloquent\SoftDeletes;

class mesyuarat_kickoff_04a extends Model
{
    use SoftDeletes;

    protected $table = 'mesyuarat_kickoff_04a';


    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'uuid',

        //new add
        'application_id',
        'application_type_id',
        'type_meeting',
        'suggested_date',
        'meeting_time',


        // existing column
        'cadangan_tarikh_mesyuarat',
        'persetujuan',
        'cadangan_tarikh_mesyuarat_baru',
        'perakuan_fad',
        'ppn_pangkalan',
        'ppn_limbungan',
        'kcspt_n',
        'kcbio_n',
        'kdp_limbungan',
        'kdp_fa_pangkalan',
        'pk_kej',
        'kc_kej_p_kej',
        'dokumen_minit_mesyuarat',
        'nombor_rujukan_minit',
        'tarikh_minit',
        'nama_limbungan',
        'lokasi_limbungan',
        'daerah_limbungan',
        'negeri_limbungan',
        'tarikh_mula_projek',
        'tarikh_jangka_siap',
        'tempoh_masa_projek',
        'checkbox_kcspt_n',
        'pengesahan_minit',
        'ulasan_ppn_jpls',
        'checkbox_ppn_jpls',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'read_by',
    ];


    public function permohonan()
    {
        return $this->belongsTo(permohonan_04a::class, 'uuid', 'uuid');
    }

    //new add function 

    public function application()
    {
        return $this->belongsTo(permohonan_04a::class, 'application_id');
    }
}


