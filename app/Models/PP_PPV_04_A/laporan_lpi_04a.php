<?php

namespace App\Models\PP_PPV_04_A;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PP_PPV_04_A\kelulusan_04a;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class laporan_lpi_04a extends Model
{
    use SoftDeletes;
    protected $table = 'laporan_lpi_04a';

    // protected $primaryKey = 'uuid';

    // public $incrementing = false;

    // protected $keyType = 'string';

    protected $primaryKey = 'id'; // ✅ use existing primary key
    public $incrementing = true; // ✅ you are using auto-increment
    protected $keyType = 'int';  // ✅ id is an integer

    protected $fillable = [
        'id',
        'kelulusan_uuid',
        // 1. Paku Penanda Lebar
        'Paku_Pena_Leb',
        'Paku_Pena_Leb_ulasan',

        // 2. Rumah Kemudi
        'cat_deng_betu',
        'cat_deng_tera',
        'kod_zon',
        'Huru_Kod_Zon',
        'Di_atas_bumb',
        'ruma_kemu_ulasan',


        // 3. Tanda Penukul Besi 
        'Besi_Tand_di_Baha_Lalu',
        'Besi_Huru_Kod_Tand',
        'Besi_ulasan',

        // 4. No. Pendaftaran Vesel
        'Pendaftaran_Vese_Dite',
        'Pendaftaran_Vese_Dicat_Deng_Tera',
        'Pendaftaran_Vese_ulasan',

        // 5. Quick Response(QR Code
        'QR_Code_Dipa',
        'QR_Code_imba',
        'QR_Code_ulasan',

        // 6. (Untuk vesel pukat tunda berlesen sahaja
        'vese_puka_Jalu_Puti',
        'vese_puka_Dicat_Deng_Tera',
        'vese_puka_Bila_Net_Drum',
        'vese_puka__ulasan ',

        // 7. Ukuran Dimensi Vesel (UDV
        'panjang',
        'lebar',
        'dalam',
        'muatan',

        // 8. Ukuran Geometri Vesel (UGV
        'ukuran_a',
        'ukuran_b',
        'ukuran_c',
        'ukuran_d',
        'ukuran_e',
        'ukuran_f',

        // 9. Gambar Vesel
        'Gam_Ves',
        'Gam_Sis_Kir',
        'Gam_Sis_Kan',
        'Gam_Hada',
        'Gam_Bela',
        'Gam_Kese',

        // maklumat vesel
        'Jenama',
        'Model',
        'Turbo',
        'kua_kuda',
        'No_Enjin',
        'Pena_Enj_Ves',
        'No_PEV',

        // gambar enjin
        'Gam_Enjin',
        'Gam_No_Enjin',
        'Gam_Pena_Enjin_Ves',
        'Gam_Tur',
        'Gam_Gene',

        //peralatan pelayaran
        'Lam_Pela_status',
        'Lam_Pela_kuantiti',
        'Lam_Pela_keadaan',
        'MTU_status',
        'MTU_kuantiti',
        'MTU_keadaan',
        'AIS_status',
        'AIS_kuantiti',
        'AIS_keadaan',
        'GPS_status',
        'GPS_kuantiti',
        'GPS_keadaan',
        'Gam_MTU_AIS',
        'Gam_Lamp_Pela',
        'Gam_QR_Code',

        //peralatan keselamatan
        'Jake_kese_status',
        'Jake_kese_kuantiti',
        'Jake_kese_keadaan',
        'Boya_kese_status',
        'Boya_kese_kuantiti',
        'Boya_kese_keadaan',
        'pema_api_status',
        'pema_api_kuantiti',
        'pema_api_keadaan',
        'Rakit_Kese_status',
        'Rakit_Kese_kuantiti',
        'Rakit_Kese_keadaan',
        'Radio_Wire_status',
        'Radio_Wire_kuantiti',
        'Radio_Wire_keadaan',
        'Gam_Jaket_Kese',
        'Gam_Alat_Pema_Api',

        //kelengkapan menangkap ikan
        'Echo_Sound',
        'Sonar',
        'Net_Hauler',
        'Power_Block',
        'Bila_Peta_Ikan',
        'RSW',

        //butiran pemeriksaan
        'Keadaan_ves',
        'Ketulenan_Ves',
        'Jenis_kulit',
        'Status_Kulit',
        'Tarikh_pemerik',
        'Loka_Pemeriksa_Ves',
        'Borang_hadir',
        'Gam_Ves_Sem_Pemerik',
        'Gam_Pemeriksa_Pemilik',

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
