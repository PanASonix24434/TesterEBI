<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VesselLpiReport extends Model
{
    protected $fillable = [
        'vessel_change_app_id',
        'vessel_discard_id',
        'no_pendaftaran_vesel', 'pangkalan', 'nama_pemilik', 'no_kp',
        'paku_penanda_lebar', 'paku_penanda_lebar_ulasan',
        'rumah_kemudi_dicat_betul', 'rumah_kemudi_dicat_terang', 'rumah_kemudi_kod_zon', 'rumah_kemudi_di_atas_bumbung', 'rumah_kemudi_ulasan',
        'tanda_penukul_besi_laluan', 'tanda_penukul_besi_huruf_kod', 'tanda_penukul_besi_ulasan',
        'no_pendaftaran_ditebuk', 'no_pendaftaran_dicat_terang', 'no_pendaftaran_ulasan',
        'qr_code_dipasang', 'qr_code_imbasan', 'qr_code_ulasan',
        'jalur_putih_rumah_kemudi', 'jalur_putih_dicat_terang', 'jalur_putih_petak_ikan', 'jalur_putih_ulasan',
        'ukuran_panjang', 'ukuran_lebar', 'ukuran_dalam', 'ukuran_muatan',
        'ugv_a', 'ugv_b', 'ugv_c', 'ugv_d', 'ugv_e', 'ugv_f',
        'enjin_jenama', 'enjin_model', 'enjin_turbo', 'enjin_kuasa_kuda', 'enjin_no', 'enjin_pev',
        'lampu_pelayaran_status', 'lampu_pelayaran_kuantiti', 'lampu_pelayaran_keadaan',
        'mtu_status', 'mtu_kuantiti', 'mtu_keadaan',
        'ais_status', 'ais_kuantiti', 'ais_keadaan',
        'gps_status', 'gps_kuantiti', 'gps_keadaan',
        'pelampung_keselamatan_status', 'pelampung_keselamatan_kuantiti', 'pelampung_keselamatan_keadaan',
        'boya_keselamatan_status', 'boya_keselamatan_kuantiti', 'boya_keselamatan_keadaan',
        'alat_pemadam_api_status', 'alat_pemadam_api_kuantiti', 'alat_pemadam_api_keadaan',
        'rakit_keselamatan_status', 'rakit_keselamatan_kuantiti', 'rakit_keselamatan_keadaan',
        'keadaan_vesel', 'asal_vesel', 'jenis_kulit',
        'keadaan_vesel_catatan', 'asal_vesel_catatan', 'jenis_kulit_catatan',
        'tarikh_pemeriksaan', 'lokasi', 'borang_kehadiran',
        'gambar_sisi_kiri', 'gambar_keseluruhan', 'gambar_sisi_kanan', 'gambar_hadapan', 'gambar_belakang',
        'gambar_enjin', 'gambar_no_enjin', 'gambar_pev', 'gambar_turbo', 'gambar_generator',
        'gambar_alat_keselamatan', 'gambar_mtu', 'gambar_ais', 'gambar_qr_code',
    ];

    public function vesselChangeApp()
    {
        return $this->belongsTo(VesselChangeApp::class);
    }

    public function vesselDiscard()
    {
        return $this->belongsTo(VesselDiscard::class, 'vessel_discard_id');
    }
} 