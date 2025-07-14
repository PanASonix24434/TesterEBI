<?php

namespace App\Enums\SampanApplication;

class ApplicationStatus
{
    const DIBUAT_PEMOHON = 0;
    const DISEMAK_FAD = 1;
    const PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON = 2;
    const LAPORAN_LPI_DIISI = 3;
    const DISEMAK_KDP = 4;
    const PERS_KAPAL_NO_VESEL_PEMOHON = 5;
    const KEPUTUSAN_PPN = 6;
    const NO_SSD_DISERAH_KDP = 7;
    const RESIT_BAYARAN_FAD = 8;
    const BAYARAN_DISAHKAN_KDP = 9;
    const KAD_DICETAK_KDP = 10;

    public static function toString(int $status): string
    {
        switch ($status) {
            case self::DIBUAT_PEMOHON:
                return 'Dibuat (Pemohon)';
            case self::DISEMAK_FAD:
                return 'Disemak (FAD)';
            case self::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON:
                return 'Pemeriksaan Pendaftaran Dimohon (Pemohon)';
            case self::LAPORAN_LPI_DIISI:
                return 'Laporan LPI Diisi (FAD/KDP)';
            case self::DISEMAK_KDP:
                return 'Disemak (KDP)';
            case self::PERS_KAPAL_NO_VESEL_PEMOHON:
                return 'Persetujuan No Vesel Diisi (Pemohon)';
            case self::KEPUTUSAN_PPN:
                return 'Keputusan Permohonan Diisi (PPN)';
            case self::NO_SSD_DISERAH_KDP:
                return 'No SSD Diserah (KDP)';
            case self::RESIT_BAYARAN_FAD:
                return 'Resit Bayaran Diisi (FAD)';
            case self::BAYARAN_DISAHKAN_KDP:
                return 'Bayaran Disahkan (KDP)';
            case self::KAD_DICETAK_KDP:
                return 'Kad Dicetak (KDP)';
            default:
                return 'Unknown';
        }
    }

    public static function all(): array
    {
        return [
            self::DIBUAT_PEMOHON => 'Dibuat (Pemohon)',
            self::DISEMAK_FAD => 'Disemak (FAD)',
            self::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON => 'Pemeriksaan Pendaftaran Dimohon (Pemohon)',
            self::LAPORAN_LPI_DIISI => 'Laporan LPI Diisi (FAD/KDP)',
            self::DISEMAK_KDP => 'Disemak (KDP)',
            self::PERS_KAPAL_NO_VESEL_PEMOHON => 'Persetujuan No Vesel Diisi (Pemohon)',
            self::KEPUTUSAN_PPN => 'Keputusan Permohonan Diisi (PPN)',
            self::NO_SSD_DISERAH_KDP => 'No SSD Diserah (KDP)',
            self::RESIT_BAYARAN_FAD => 'Resit Bayaran Diisi (FAD)',
            self::BAYARAN_DISAHKAN_KDP => 'Bayaran Disahkan (KDP)',
            self::KAD_DICETAK_KDP => 'Kad Dicetak (KDP)',
        ];
    }
}
