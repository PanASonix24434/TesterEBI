<?php
namespace App\Enums\SampanApplication;

class ApplicationStatus
{
    const DIBUAT_PEMOHON = 0;
    const DISEMAK_FAD = 1;
    const PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON = 2;
    const TARIKH_LPI_DITETAPKAN = 3;
    const TARIKH_LPI_DISAHKAN = 4;
    const LAPORAN_LPI_DIISI = 5;
    const DISEMAK_KDP = 6;
    const PERS_KAPAL_NO_VESEL_PEMOHON = 7;
    const KEPUTUSAN_PPN = 8;
    const SURAT_KEPUTUSAN_DIHANTAR_PPN = 9; 
    const NO_SSD_DISERAH_KDP = 10;
    const RESIT_BAYARAN_FAD = 11;
    const BAYARAN_DISAHKAN_KDP = 12;
    const KAD_DICETAK_KDP = 13;
    const NO_SSD_BARU_DISIMPAN_KDP = 14;
    const PERMOHONAN_SELESAI = 15;
    const RAYUAN_DIBUAT_PEMOHON = 16;
    const RAYUAN_DISEMAK_PPL = 17;
    const RAYUAN_DISEMAK_KCL = 18;
    const KEPUTUSAN_PKSPT = 19;
    const SURAT_KEPUTUSAN_DIHANTAR_PKSPT = 20; 
    const RAYUAN_DISEMAK_PPN = 21; //Only for appeals rejected by PPL 


    public static function toString(int $status): string
    {
        switch ($status) {
            case self::DIBUAT_PEMOHON:
                return 'Dibuat (Pemohon)';
            case self::DISEMAK_FAD:
                return 'Disemak (FAD)';
            case self::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON:
                return 'Pemeriksaan Pendaftaran Dimohon (Pemohon)';
            case self::TARIKH_LPI_DITETAPKAN:
                return 'Tarikh LPI Ditetapkan';
            case self::TARIKH_LPI_DISAHKAN:
                return 'Tarikh LPI Disahkan';
            case self::LAPORAN_LPI_DIISI:
                return 'Laporan LPI Diisi';
            case self::DISEMAK_KDP:
                return 'Disemak (KDP)';
            case self::PERS_KAPAL_NO_VESEL_PEMOHON:
                return 'Persetujuan No Vesel Diisi (Pemohon)';
            case self::KEPUTUSAN_PPN:
                return 'Keputusan Permohonan Diisi (PPN)';
            case self::SURAT_KEPUTUSAN_DIHANTAR_PPN:
                return 'Surat Keputusan Dihantar (PPN)';
            case self::NO_SSD_DISERAH_KDP:
                return 'No SSD Diserah (KDP)';
            case self::RESIT_BAYARAN_FAD:
                return 'Resit Bayaran Diisi (FAD)';
            case self::BAYARAN_DISAHKAN_KDP:
                return 'Bayaran Disahkan (KDP)';
            case self::KAD_DICETAK_KDP:
                return 'Kad Dicetak (KDP)';
            case self::NO_SSD_BARU_DISIMPAN_KDP:
                return 'No SSD Baru Disimpan (KDP)';
            case self::PERMOHONAN_SELESAI:
                return 'Permohonan Selesai';
            case self::RAYUAN_DIBUAT_PEMOHON:
                return 'Rayuan Dibuat (Pemohon)';
            case self::RAYUAN_DISEMAK_PPL:
                return 'Rayuan Disemak (PPL)';
            case self::RAYUAN_DISEMAK_KCL:
                return 'Rayuan Disemak (KCL)';
            case self::KEPUTUSAN_PKSPT:
                return 'Keputusan Dibuat (PKSPT)';
            case self::SURAT_KEPUTUSAN_DIHANTAR_PKSPT:
                return 'Surat Keputusan Dihantar (PKSPT)';
            case self::RAYUAN_DISEMAK_PPN:
                return 'Rayuan Disemak (PPN)';
            default:
                return 'Unknown Status';
        }
    }

    public static function all(): array
    {
        return [
            self::DIBUAT_PEMOHON => 'Dibuat (Pemohon)',
            self::DISEMAK_FAD => 'Disemak (FAD)',
            self::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON => 'Pemeriksaan Pendaftaran Dimohon (Pemohon)',
            self::TARIKH_LPI_DITETAPKAN => 'Tarikh LPI Ditetapkan',
            self::TARIKH_LPI_DISAHKAN => 'Tarikh LPI Disahkan',
            self::LAPORAN_LPI_DIISI => 'Laporan LPI Diisi',
            self::DISEMAK_KDP => 'Disemak (KDP)',
            self::PERS_KAPAL_NO_VESEL_PEMOHON => 'Persetujuan No Vesel Diisi (Pemohon)',
            self::KEPUTUSAN_PPN => 'Keputusan Permohonan Diisi (PPN)',
            self::SURAT_KEPUTUSAN_DIHANTAR_PPN => 'Surat Keputusan Dihantar (PPN)',
            self::NO_SSD_DISERAH_KDP => 'No SSD Diserah (KDP)',
            self::RESIT_BAYARAN_FAD => 'Resit Bayaran Diisi (FAD)',
            self::BAYARAN_DISAHKAN_KDP => 'Bayaran Disahkan (KDP)',
            self::KAD_DICETAK_KDP => 'Kad Dicetak (KDP)',
            self::NO_SSD_BARU_DISIMPAN_KDP => 'No SSD Baru Disimpan (KDP)',
            self::PERMOHONAN_SELESAI => 'Permohonan Selesai',
            self::RAYUAN_DIBUAT_PEMOHON => 'Rayuan Dibuat (Pemohon)',
            self::RAYUAN_DISEMAK_PPL => 'Rayuan Disemak (PPL)',
            self::RAYUAN_DISEMAK_KCL => 'Rayuan Disemak (KCL)',
            self::KEPUTUSAN_PKSPT => 'Keputusan Dibuat (PKSPT)',
            self::SURAT_KEPUTUSAN_DIHANTAR_PKSPT => 'Surat Keputusan Dihantar (PKSPT)',
            self::RAYUAN_DISEMAK_PPN => 'Rayuan Disemak (PPN)',
        ];
    }
}
