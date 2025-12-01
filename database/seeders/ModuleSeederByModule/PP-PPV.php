<?php

use App\Models\Systems\Module as Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Module Seeder PP-PPV-02
|--------------------------------------------------------------------------
 */
// Module::seed('PP-PPV-02', 'PP-PPV-02', 'PP-PPV-02', '/PP-PPV-02', 'fa fa-person', 2012, true);
// Module::seedChild('PERMOHONAN',        'PERMOHONAN',                'PEMOHON',   '/PP-PPV-02/PEMOHON', 1, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (PPT)', 'SEMAKAN (PPT)', 'PPT', '/PP-PPV-02/PPT', 2, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (PKEJ)', 'SEMAKAN (PKEJ)', 'PKEJ', '/PP-PPV-02/PKEJ', 3, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (KCT)', 'SEMAKAN (KCT)', 'KCT', '/PP-PPV-02/KCT', 4, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (PKSPT)', 'SEMAKAN (PKSPT)', 'PKSPT', '/PP-PPV-02/PKSPT', 5, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (KPP)', 'SEMAKAN (KPP)', 'KPP', '/PP-PPV-02/KPP', 6, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (KCBION)', 'SEMAKAN (KCBION)', 'KCBION', '/PP-PPV-02/KCBION', 7, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (KDP)', 'SEMAKAN (KDP)', 'KDP', '/PP-PPV-02/KDP', 8, 'PP-PPV-02');

// Module::seedChild('SEMAKAN (FAD)', 'SEMAKAN (FAD)', 'FAD', '/PP-PPV-02/FAD', 9, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (PPN)', 'SEMAKAN (PPN)', 'PPN', '/PP-PPV-02/PPN', 10, 'PP-PPV-02');
// Module::seedChild('SEMAKAN (FAT)', 'SEMAKAN (FAT)', 'FAT', '/PP-PPV-02/FAT', 11, 'PP-PPV-02');
/*
|--------------------------------------------------------------------------
| Module Seeder PP-PPV-05-B
|--------------------------------------------------------------------------
 */
       //  Module::seed('Permohonan Vesel MPPI (Terpakai Tempatan)', 'MPPI Vessel Application (Local Application)', 'ppv-mppi-tt', '/ppv-mppi-tt', 'fas fa-edit', 93, true);
       //  Module::seedChild('Borang Permohonan', 'Vessel Application Form', 'form', '/ppv-mppi-tt/form', 1, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Comment', 'form-review', '/ppv-mppi-tt/form-review', 2, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Pengesahan Dokumen & Ulasan', 'Document Approval & Comment', 'form2-review', '/ppv-mppi-tt/form2-review', 3, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Maklumat Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting', '100-vessel-construction-meeting', '/ppv-mppi-tt/100-vessel-construction-meeting', 12, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting Confirmation', '100-vessel-construction-confirmation', '/ppv-mppi-tt/100-vessel-construction-confirmation', 13, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Laporan Pembinaan Vesel 100%', '100% Vessel Contruction Report', '100-vessel-construction-report', '/ppv-mppi-tt/100-vessel-construction-report', 14, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Semakan Laporan 100% Pembinaan Vesel', '100% Vessel Contruction Report Review', '100-vessel-construction-report-review', '/ppv-mppi-tt/100-vessel-construction-report-review', 15, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Semakan dan Sokongan', 'Review and Support', 'review-and-support', '/ppv-mppi-tt/review-and-support', 16, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Menjana Surat Keputusan', 'Result Letter Generation', 'result-letter-generation', '/ppv-mppi-tt/result-letter-generation', 17, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Mengisi Aktivit SLP', 'SLP Activity Declaration', 'slp-activity-declaration', '/ppv-mppi-tt/slp-activity-declaration', 18, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Semakan Aktivit SLP', 'SLP Activity Review', 'slp-activity-review', '/ppv-mppi-tt/slp-activity-review', 19, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Maklumat Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting', 'vessel-inspection-meeting', '/ppv-mppi-tt/vessel-inspection-meeting', 20, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting Decision', 'vessel-inspection-meeting-decision', '/ppv-mppi-tt/vessel-inspection-meeting-decision', 21, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Borang LPI 1B/95', 'LPI Form 1B/95', 'lpi-form', '/ppv-mppi-tt/lpi-form', 22, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Semakan Borang LPI 1B/95', 'LPI Form 1B/95 Review', 'lpi-review', '/ppv-mppi-tt/lpi-review', 23, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Mengisi Nombor SSD lesen dan geran lama bagi Ganti Kulit', 'SSD Number and Old Vessel', 'ssd-number', '/ppv-mppi-tt/ssd-number', 24, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Mengisi Nombor Resit Bayaran ', 'Filling Resit Payment', 'payment-filling', '/ppv-mppi-tt/payment-filling', 25, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Pengesahan Bayaran', 'Payment Confirmation', 'payment-confirm', '/ppv-mppi-tt/payment-confirm', 26, 'Permohonan Vesel MPPI (Terpakai Tempatan)');
       //  Module::seedChild('Cetakan Kad', 'Card Generation', 'generate-card', '/ppv-mppi-tt/generate-card', 27, 'Permohonan Vesel MPPI (Terpakai Tempatan)');

/*
|--------------------------------------------------------------------------
| Module Seeder PP-PPV-03-B
|--------------------------------------------------------------------------
 */
// Module::seed('Permohonan Vesel Zon A/B (Terpakai Tempatan)', 'Zon A/B Vessel Application (Local Application)', 'ppv-ab-tt', '/ppv-ab-tt', 'fas fa-edit', 100, true);
//         Module::seedChild('Borang Permohonan', 'Vessel Application Form', 'form', '/ppv-ab-tt/form', 1, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Comment', 'form-review', '/ppv-ab-tt/form-review', 2, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Dokumen General Arrangement(GA)', 'General Arrangement(GA) Document Approval', 'ga-review', '/ppv-ab-tt/ga-review', 3, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Maklumat Tarikh Mesyuarat', 'Kickoff Meeting Information', 'kickoff-meeting', '/ppv-ab-tt/kickoff-meeting', 4, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Tarikh Mesyuarat', 'Kickoff Meeting Confirmation', 'confirm-meeting', '/ppv-ab-tt/confirm-meeting', 5, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Mengisi Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-meeting', '/ppv-ab-tt/kickoff-minute-meeting', 6, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Semakan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Review', 'kickoff-minute-review', '/ppv-ab-tt/kickoff-minute-review', 7, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-decision', '/ppv-ab-tt/kickoff-minute-decision', 8, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Maklumat Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting', '50-vessel-construction-meeting', '/ppv-ab-tt/50-vessel-construction-meeting', 9, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting Confirmation', '50-vessel-construction-meeting-confirm', '/ppv-ab-tt/50-vessel-construction-meeting-confirm', 10, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Laporan Pemantauan Kemajuan 50% Pembinaan Vesel', '50% Vessel Contruction Report', '50-vessel-construction-report', '/ppv-ab-tt/50-vessel-construction-report', 11, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Maklumat Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting', '100-vessel-construction-meeting', '/ppv-ab-tt/100-vessel-construction-meeting', 12, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting Confirmation', '100-vessel-construction-confirmation', '/ppv-ab-tt/100-vessel-construction-confirmation', 13, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Laporan Pembinaan Vesel 100%', '100% Vessel Contruction Report', '100-vessel-construction-report', '/ppv-ab-tt/100-vessel-construction-report', 14, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Semakan Laporan 100% Pembinaan Vesel', '100% Vessel Contruction Report Review', '100-vessel-construction-report-review', '/ppv-ab-tt/100-vessel-construction-report-review', 15, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Semakan dan Sokongan', 'Review and Support', 'review-and-support', '/ppv-ab-tt/review-and-support', 16, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Menjana Surat Keputusan', 'Result Letter Generation', 'result-letter-generation', '/ppv-ab-tt/result-letter-generation', 17, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Mengisi Aktivit SLP', 'SLP Activity Declaration', 'slp-activity-declaration', '/ppv-ab-tt/slp-activity-declaration', 18, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Semakan Aktivit SLP', 'SLP Activity Review', 'slp-activity-review', '/ppv-ab-tt/slp-activity-review', 19, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Maklumat Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting', 'vessel-inspection-meeting', '/ppv-ab-tt/vessel-inspection-meeting', 20, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting Decision', 'vessel-inspection-meeting-decision', '/ppv-ab-tt/vessel-inspection-meeting-decision', 21, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Borang LPI 1B/95', 'LPI Form 1B/95', 'lpi-form', '/ppv-ab-tt/lpi-form', 22, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Semakan Borang LPI 1B/95', 'LPI Form 1B/95 Review', 'lpi-review', '/ppv-ab-tt/lpi-review', 23, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Mengisi Nombor SSD lesen dan geran lama bagi Ganti Kulit', 'SSD Number and Old Vessel', 'ssd-number', '/ppv-ab-tt/ssd-number', 24, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Mengisi Nombor Resit Bayaran ', 'Filling Resit Payment', 'payment-filling', '/ppv-ab-tt/payment-filling', 25, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Pengesahan Bayaran', 'Payment Confirmation', 'payment-confirm', '/ppv-ab-tt/payment-confirm', 26, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');
//         Module::seedChild('Cetakan Kad', 'Card Generation', 'generate-card', '/ppv-ab-tt/generate-card', 27, 'Permohonan Vesel Zon A/B (Terpakai Tempatan)');