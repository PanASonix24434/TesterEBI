<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Systems\Module as Module;

class PkModuleSeeder extends Seeder
{
    //Pindah Pangkalan

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // PP-PK-01
        Module::seed('Permohonan Pindah Pangkalan Tetap', 'Base Transfer', 'basetransfer', '/basetransfer', 'fas fa-cogs', 31, true);
            Module::seedChild('Pemohonan', 'Application', 'application', '/basetransfer/application', 1, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Semakan Daerah', 'District Review', 'districtreview', '/basetransfer/districtreview', 2, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Penetapan Tarikh LPI', 'Set LPI Date', 'setlpidate', '/basetransfer/setlpidate', 3, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Semak Vesel', 'Vessel Inspection', 'vesselinspection', '/basetransfer/vesselinspection', 4, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Sokongan Daerah', 'District Support', 'districtsupport', '/basetransfer/districtsupport', 5, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan Daerah', 'District Decision', 'districtdecision', '/basetransfer/districtdecision', 6, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Sokongan Wilayah', 'Region Support', 'regionsupport', '/basetransfer/regionsupport', 7, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan Wilayah (Kebenaran)', 'Region Decision (Permission)', 'regiondecisionpermission', '/basetransfer/regiondecisionpermission', 8, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan Wilayah (Kelulusan)', 'Region Decision (Approval)', 'regiondecisionapproval', '/basetransfer/regiondecisionapproval', 9, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Semakan Negeri', 'State Review', 'statereview', '/basetransfer/statereview', 10, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Sokongan Negeri', 'State Support', 'statesupport', '/basetransfer/statesupport', 11, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan Negeri (Kebenaran)', 'State Decision (Permission)', 'statedecisionpermission', '/basetransfer/statedecisionpermission', 12, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan Negeri (Kelulusan)', 'State Decision (Approval)', 'statedecisionapproval', '/basetransfer/statedecisionapproval', 13, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Semakan HQ', 'HQ Review', 'hqreview', '/basetransfer/hqreview', 14, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Sokongan HQ', 'HQ Support', 'hqsupport', '/basetransfer/hqsupport', 15, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan HQ (Kebenaran)', 'HQ Decision (Permission)', 'hqdecisionpermission', '/basetransfer/hqdecisionpermission', 16, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Keputusan HQ (Kelulusan)', 'HQ Decision (Approval)', 'hqdecisionapproval', '/basetransfer/hqdecisionapproval', 17, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Semakan Daerah (Baru)', 'District Review (New)', 'newdistrictreview', '/basetransfer/newdistrictreview', 18, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Penetapan Tarikh LPI (Baru)', 'Set LPI Date (New)', 'newsetlpidate', '/basetransfer/newsetlpidate', 19, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Semak Vesel (Baru)', 'Vessel Inspection (New)', 'newvesselinspection', '/basetransfer/newvesselinspection', 20, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Sokongan Daerah (Baru)', 'District Support (New)', 'newdistrictsupport', '/basetransfer/newdistrictsupport', 21, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Sokongan Wilayah (Baru)', 'Region Support (New)', 'newregionsupport', '/basetransfer/newregionsupport', 22, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Semakan Negeri (Baru)', 'State Review (New)', 'newstatereview', '/basetransfer/newstatereview', 23, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Sokongan Negeri (Baru)', 'State Support (New)', 'newstatesupport', '/basetransfer/newstatesupport', 24, 'Permohonan Pindah Pangkalan Tetap');

            Module::seedChild('Penyerahan SSD Lama', 'Old SSD Submission', 'oldssdsubmission', '/basetransfer/oldssdsubmission', 25, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Penerimaan Bayaran', 'Payment Receipt', 'paymentreceipt', '/basetransfer/paymentreceipt', 26, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Pengesahan Bayaran', 'Validate Payment', 'validatepayment', '/basetransfer/validatepayment', 27, 'Permohonan Pindah Pangkalan Tetap');
            Module::seedChild('Cetak Lesen', 'Print License', 'printlicense', '/basetransfer/printlicense', 28, 'Permohonan Pindah Pangkalan Tetap');

        // PP-PK-02
        Module::seed('Permohonan Pangkalan Sementara', 'Base Transfer Temporary', 'basetransfertemporary', '/basetransfertemporary', 'fas fa-cogs', 32, true);
            Module::seedChild('Pemohonan', 'Application', 'application', '/basetransfertemporary/application', 1, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Semakan Daerah', 'District Review', 'districtreview', '/basetransfertemporary/districtreview', 2, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Sokongan Daerah', 'District Support', 'districtsupport', '/basetransfertemporary/districtsupport', 3, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Semakan Negeri', 'State Review', 'statereview', '/basetransfertemporary/statereview', 4, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Sokongan Negeri', 'State Support', 'statesupport', '/basetransfertemporary/statesupport', 5, 'Permohonan Pangkalan Sementara');
            
            // Module::seedChild('Semakan Daerah (Baru)', 'District Review (New)', 'newdistrictreview', '/basetransfertemporary/newdistrictreview', 6, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Sokongan Daerah (Baru)', 'District Support (New)', 'newdistrictsupport', '/basetransfertemporary/newdistrictsupport', 7, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Semakan Negeri (Baru)', 'State Review (New)', 'newstatereview', '/basetransfertemporary/newstatereview', 8, 'Permohonan Pangkalan Sementara');
            // Module::seedChild('Keputusan Negeri (Baru)', 'State Decision (New)', 'newstatedecision', '/basetransfertemporary/newstatedecision', 9, 'Permohonan Pangkalan Sementara');

        // PP-PK-03
        Module::seed('Permohonan Pangkalan Tambahan C3', 'Base Transfer Additional', 'basetransferadditional', '/basetransferadditional', 'fas fa-cogs', 33, true);
            Module::seedChild('Pemohonan', 'Application', 'application', '/basetransferadditional/application', 1, 'Permohonan Pangkalan Tambahan C3');
            Module::seedChild('Semakan HQ', 'HQ Review', 'hqreview', '/basetransferadditional/hqreview', 2, 'Permohonan Pangkalan Tambahan C3');
            Module::seedChild('Sokongan HQ', 'HQ Support', 'hqsupport', '/basetransferadditional/hqsupport', 3, 'Permohonan Pangkalan Tambahan C3');
            Module::seedChild('Keputusan HQ', 'HQ Decision', 'hqdecision', '/basetransferadditional/hqdecision', 4, 'Permohonan Pangkalan Tambahan C3');
            Module::seedChild('Cetakan Surat', 'HQ Review', 'hqreview', '/basetransferadditional/hqreview', 5, 'Permohonan Pangkalan Tambahan C3');
            Module::seedChild('Keputusan KP', 'KP Decision', 'kpdecision', '/basetransferadditional/kpdecision', 6, 'Permohonan Pangkalan Tambahan C3');
    }
}