<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Systems\Module as Module;

class ModuleSeederNazran extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //KPV 01 dan KPV 02   (RASANYA TAK PERLU FOR NOW)
        //     Module::seed('Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut', 'Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut', 'baharuKadNelayan', '/baharuKadNelayan', 'fas fa-id-badge', 71, true);
        //     Module::seedChild('Permohonan', 'Application', 'permohonan-09', '/baharuKadNelayan/permohonan-09', 1, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Commentary', 'semakanDokumen-09', '/baharuKadNelayan/semakanDokumen-09', 2, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Sah/Pinda Tarikh Pemeriksaan LPI', 'Validate/Amend LPI Inspection Date', 'pindaLpi-09', '/baharuKadNelayan/pindaLpi-09', 3, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Laporan LPI', 'LPI Report', 'laporanLpi-09', '/baharuKadNelayan/laporanLpi-09', 4, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Keputusan', 'Decision', 'keputusan-09', '/baharuKadNelayan/keputusan-09', 5, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Resit Bayaran', 'Payment Receipt', 'resitBayaran-09', '/baharuKadNelayan/resitBayaran-09', 6, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Semakan & Pengesahan Bayaran', 'Payment Review & Confirmation', 'semakanBayaran-09', '/baharuKadNelayan/semakanBayaran-09', 7, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Cetak Lesen', 'Print License', 'cetakLesen-09', '/baharuKadNelayan/cetakLesen-09', 8, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Sokongan & Ulasan Rayuan', 'Support And Comments Appeal', 'sokonganUlasanR-09', '/baharuKadNelayan/sokonganUlasanR-09', 9, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Semakan & Ulasan Rayuan', 'Review & Commentary Appeal', 'semakanUlasanR-09', '/baharuKadNelayan/semakanUlasanR-09', 10, 'Baharu Kad Pendaftaran Nelayan');
        //     Module::seedChild('Keputusan Rayuan', 'Appeal Decision', 'keputusanR-09', '/baharuKadNelayan/keputusanR-09', 11, 'Baharu Kad Pendaftaran Nelayan');

    }
}
