<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Systems\Module as Module;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // PP-PPV-05-A
        // Module::seed('Permohonan Vesel MPPI (Bina Baru Dalam Negara)', 'Vessel MPPI Application (Build In Country)', 'mppi-vessel-application-bdn', '/vessel-application-bdn', 'fas fa-edit', 90, true);
        // Module::seedChild('Borang Permohonan', 'Vessel Application Form', 'form', '/mppi-vessel-application-bdn/form', 1, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Comment', 'form-review', '/mppi-vessel-application-bdn/form-review', 2, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Dokumen General Arrangement(GA)', 'General Arrangement(GA) Document Approval', 'ga-review', '/mppi-vessel-application-bdn/ga-review', 3, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Maklumat Tarikh Mesyuarat', 'Kickoff Meeting Information', 'kickoff-meeting', '/mppi-vessel-application-bdn/kickoff-meeting', 4, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Tarikh Mesyuarat', 'Kickoff Meeting Confirmation', 'confirm-meeting', '/mppi-vessel-application-bdn/confirm-meeting', 5, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Mengisi Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-meeting', '/mppi-vessel-application-bdn/kickoff-minute-meeting', 6, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Semakan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Review', 'kickoff-minute-review', '/mppi-vessel-application-bdn/kickoff-minute-review', 7, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-decision', '/mppi-vessel-application-bdn/kickoff-minute-decision', 8, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Maklumat Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting', '50-vessel-construction-meeting', '/mppi-vessel-application-bdn/50-vessel-construction-meeting', 9, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting Confirmation', '50-vessel-construction-meeting-confirm', '/mppi-vessel-application-bdn/50-vessel-construction-meeting-confirm', 10, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Laporan Pemantauan Kemajuan 50% Pembinaan Vesel', '50% Vessel Contruction Report', '50-vessel-construction-report', '/mppi-vessel-application-bdn/50-vessel-construction-report', 11, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Maklumat Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting', '100-vessel-construction-meeting', '/mppi-vessel-application-bdn/100-vessel-construction-meeting', 12, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting Confirmation', '100-vessel-construction-confirmation', '/mppi-vessel-application-bdn/100-vessel-construction-confirmation', 13, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Laporan Pembinaan Vesel 100%', '100% Vessel Contruction Report', '100-vessel-construction-report', '/mppi-vessel-application-bdn/100-vessel-construction-report', 14, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Semakan Laporan 100% Pembinaan Vesel', '100% Vessel Contruction Report Review', '100-vessel-construction-report-review', '/mppi-vessel-application-bdn/100-vessel-construction-report-review', 15, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Semakan dan Sokongan', 'Review and Support', 'review-and-support', '/mppi-vessel-application-bdn/review-and-support', 16, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Menjana Surat Keputusan', 'Result Letter Generation', 'result-letter-generation', '/mppi-vessel-application-bdn/result-letter-generation', 17, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Mengisi Aktivit SLP', 'SLP Activity Declaration', 'slp-activity-declaration', '/mppi-vessel-application-bdn/slp-activity-declaration', 18, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Semakan Aktivit SLP', 'SLP Activity Review', 'slp-activity-review', '/mppi-vessel-application-bdn/slp-activity-review', 19, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Maklumat Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting', 'vessel-inspection-meeting', '/mppi-vessel-application-bdn/vessel-inspection-meeting', 20, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting Decision', 'vessel-inspection-meeting-decision', '/mppi-vessel-application-bdn/vessel-inspection-meeting-decision', 21, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Borang LPI 1B/95', 'LPI Form 1B/95', 'lpi-form', '/mppi-vessel-application-bdn/lpi-form', 22, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Semakan Borang LPI 1B/95', 'LPI Form 1B/95 Review', 'lpi-review', '/mppi-vessel-application-bdn/lpi-review', 23, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Mengisi Nombor SSD lesen dan geran lama bagi Ganti Kulit', 'SSD Number and Old Vessel', 'ssd-number', '/mppi-vessel-application-bdn/ssd-number', 24, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Mengisi Nombor Resit Bayaran ', 'Filling Resit Payment', 'payment-filling', '/mppi-vessel-application-bdn/payment-filling', 25, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Pengesahan Bayaran', 'Payment Confirmation', 'payment-confirm', '/mppi-vessel-application-bdn/payment-confirm', 26, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        // Module::seedChild('Cetakan Kad', 'Card Generation', 'generate-card', '/mppi-vessel-application-bdn/generate-card', 27, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');

        // PP-PPV-03-A
    //     Module::seed('Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)', 'Zon A/B Vessel Application (Build In Country)', 'mppi-vessel-application-veselzonab', '/mppi-vessel-application-veselzonab', 'fas fa-edit', 90, true);
    //     Module::seedChild('Borang Permohonan', 'Vessel Application Form', 'form', '/mppi-vessel-application-veselzonab/form', 1, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Comment', 'form-review', '/mppi-vessel-application-veselzonab/form-review', 2, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Dokumen General Arrangement(GA)', 'General Arrangement(GA) Document Approval', 'ga-review', '/mppi-vessel-application-veselzonab/ga-review', 3, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Maklumat Tarikh Mesyuarat', 'Kickoff Meeting Information', 'kickoff-meeting', '/mppi-vessel-application-veselzonab/kickoff-meeting', 4, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Tarikh Mesyuarat', 'Kickoff Meeting Confirmation', 'confirm-meeting', '/mppi-vessel-application-veselzonab/confirm-meeting', 5, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Mengisi Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-meeting', '/mppi-vessel-application-veselzonab/kickoff-minute-meeting', 6, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Semakan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Review', 'kickoff-minute-review', '/mppi-vessel-application-veselzonab/kickoff-minute-review', 7, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-decision', '/mppi-vessel-application-veselzonab/kickoff-minute-decision', 8, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Maklumat Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting', '50-vessel-construction-meeting', '/mppi-vessel-application-veselzonab/50-vessel-construction-meeting', 9, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting Confirmation', '50-vessel-construction-meeting-confirm', '/mppi-vessel-application-veselzonab/50-vessel-construction-meeting-confirm', 10, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Laporan Pemantauan Kemajuan 50% Pembinaan Vesel', '50% Vessel Contruction Report', '50-vessel-construction-report', '/mppi-vessel-application-veselzonab/50-vessel-construction-report', 11, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Maklumat Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting', '100-vessel-construction-meeting', '/mppi-vessel-application-veselzonab/100-vessel-construction-meeting', 12, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting Confirmation', '100-vessel-construction-confirmation', '/mppi-vessel-application-veselzonab/100-vessel-construction-confirmation', 13, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Laporan Pembinaan Vesel 100%', '100% Vessel Contruction Report', '100-vessel-construction-report', '/mppi-vessel-application-veselzonab/100-vessel-construction-report', 14, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Semakan Laporan 100% Pembinaan Vesel', '100% Vessel Contruction Report Review', '100-vessel-construction-report-review', '/mppi-vessel-application-veselzonab/100-vessel-construction-report-review', 15, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Semakan dan Sokongan', 'Review and Support', 'review-and-support', '/mppi-vessel-application-veselzonab/review-and-support', 16, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Menjana Surat Keputusan', 'Result Letter Generation', 'result-letter-generation', '/mppi-vessel-application-veselzonab/result-letter-generation', 17, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Mengisi Aktivit SLP', 'SLP Activity Declaration', 'slp-activity-declaration', '/mppi-vessel-application-veselzonab/slp-activity-declaration', 18, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Semakan Aktivit SLP', 'SLP Activity Review', 'slp-activity-review', '/mppi-vessel-application-veselzonab/slp-activity-review', 19, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Maklumat Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting', 'vessel-inspection-meeting', '/mppi-vessel-application-veselzonab/vessel-inspection-meeting', 20, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting Decision', 'vessel-inspection-meeting-decision', '/mppi-vessel-application-veselzonab/vessel-inspection-meeting-decision', 21, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Borang LPI 1B/95', 'LPI Form 1B/95', 'lpi-form', '/mppi-vessel-application-veselzonab/lpi-form', 22, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Semakan Borang LPI 1B/95', 'LPI Form 1B/95 Review', 'lpi-review', '/mppi-vessel-application-veselzonab/lpi-review', 23, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Mengisi Nombor SSD lesen dan geran lama bagi Ganti Kulit', 'SSD Number and Old Vessel', 'ssd-number', '/mppi-vessel-application-veselzonab/ssd-number', 24, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Mengisi Nombor Resit Bayaran ', 'Filling Resit Payment', 'payment-filling', '/mppi-vessel-application-veselzonab/payment-filling', 25, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Pengesahan Bayaran', 'Payment Confirmation', 'payment-confirm', '/mppi-vessel-application-veselzonab/payment-confirm', 26, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
    //     Module::seedChild('Cetakan Kad', 'Card Generation', 'generate-card', '/mppi-vessel-application-veselzonab/generate-card', 27, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');


    // DB_Tools
    //  Module::seed('Pangkalan Data Elesen 2.0','Utiliti pangkalan data: senarai jadual & eksport','db-elesen2','/DB','fa fa-database',9999,true);
    //  Module::seedChild('DB Tools', 'Senarai jadual + muat turun (CSV/JSON/SQL & seluruh DB)','db-tools','/DB',1,'Pangkalan Data Elesen 2.0');

    }
}