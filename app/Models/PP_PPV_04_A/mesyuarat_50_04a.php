<?php

namespace App\Models\PP_PPV_04_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PP_PPV_04_A\Permohonan04a;
use App\Models\PP_PPV_04_A\permohonan_04a;

use Illuminate\Database\Eloquent\SoftDeletes;

class mesyuarat_50_04a extends Model
{

    use SoftDeletes;
    protected $table = 'mesyuarat_50_04a';

      protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'uuid',
        'cadangan_tarikh_mesyuarat',
        'Gam_Ves_Sema_1',
        'Gam_Ves_Sem_2',
        'Gam_Ves_Sem_3',
        'cadangan_tarikh_mesyuarat_baru',
        'Setuju_pkej',
        'pk_kej_Pen',
        'ppn',
        'kcl',
        'kc_bio_n',
        'kdp_fa',
        'kc_kej_p_kej',
        'setuju_pemilik',
        'akuan_permohon',
        'Jenama',
        'Model',
        'Kuasa_Kuda',
        'No_Enjin',
        'Turbo',
        'Pen_Enj_Ves_PEV',
        'no_pev ',
        'Gam_Sis_Kir',
        'Gam_Kes',
        'Gam_Sis_Kan',
        'Gam_Had',
        'Gam_Bel',
        'Gam_Enj',
        'Gam_No_Enj',
        'Gam_Pen_Enj_Ves',
        'Gam_Tur',
        'Gam_Gen',
        'ulasan_Pkej',
        'akuan_pkej',
    ];


    public function permohonan()
    {
        return $this->belongsTo(permohonan_04a::class, 'uuid', 'uuid');
    }

    
}
