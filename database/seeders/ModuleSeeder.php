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

        // // PP-PPV-03-A - VeselZonAB
        //         Module::seed('Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)', 'Zon A/B Vessel Application (Build In Country)', 'ppv-ab', '/ppv-ab', 'fas fa-edit', 91, true);
        //         Module::seedChild('Borang Permohonan', 'Vessel Application Form', 'form', '/ppv-ab/form', 1, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Comment', 'form-review', '/ppv-ab/form-review', 2, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Dokumen General Arrangement(GA)', 'General Arrangement(GA) Document Approval', 'ga-review', '/ppv-ab/ga-review', 3, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Mesyuarat', 'Kickoff Meeting Information', 'kickoff-meeting', '/ppv-ab/kickoff-meeting', 4, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Mesyuarat', 'Kickoff Meeting Confirmation', 'confirm-meeting', '/ppv-ab/confirm-meeting', 5, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-meeting', '/ppv-ab/kickoff-minute-meeting', 6, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Review', 'kickoff-minute-review', '/ppv-ab/kickoff-minute-review', 7, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-decision', '/ppv-ab/kickoff-minute-decision', 8, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting', '50-vessel-construction-meeting', '/ppv-ab/50-vessel-construction-meeting', 9, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting Confirmation', '50-vessel-construction-meeting-confirm', '/ppv-ab/50-vessel-construction-meeting-confirm', 10, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Laporan Pemantauan Kemajuan 50% Pembinaan Vesel', '50% Vessel Contruction Report', '50-vessel-construction-report', '/ppv-ab/50-vessel-construction-report', 11, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting', '100-vessel-construction-meeting', '/ppv-ab/100-vessel-construction-meeting', 12, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting Confirmation', '100-vessel-construction-confirmation', '/ppv-ab/100-vessel-construction-confirmation', 13, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Laporan Pembinaan Vesel 100%', '100% Vessel Contruction Report', '100-vessel-construction-report', '/ppv-ab/100-vessel-construction-report', 14, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Laporan 100% Pembinaan Vesel', '100% Vessel Contruction Report Review', '100-vessel-construction-report-review', '/ppv-ab/100-vessel-construction-report-review', 15, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan dan Sokongan', 'Review and Support', 'review-and-support', '/ppv-ab/review-and-support', 16, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Menjana Surat Keputusan', 'Result Letter Generation', 'result-letter-generation', '/ppv-ab/result-letter-generation', 17, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Aktivit SLP', 'SLP Activity Declaration', 'slp-activity-declaration', '/ppv-ab/slp-activity-declaration', 18, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Aktivit SLP', 'SLP Activity Review', 'slp-activity-review', '/ppv-ab/slp-activity-review', 19, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting', 'vessel-inspection-meeting', '/ppv-ab/vessel-inspection-meeting', 20, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting Decision', 'vessel-inspection-meeting-decision', '/ppv-ab/vessel-inspection-meeting-decision', 21, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Borang LPI 1B/95', 'LPI Form 1B/95', 'lpi-form', '/ppv-ab/lpi-form', 22, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Borang LPI 1B/95', 'LPI Form 1B/95 Review', 'lpi-review', '/ppv-ab/lpi-review', 23, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Nombor SSD lesen dan geran lama bagi Ganti Kulit', 'SSD Number and Old Vessel', 'ssd-number', '/ppv-ab/ssd-number', 24, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Nombor Resit Bayaran ', 'Filling Resit Payment', 'payment-filling', '/ppv-ab/payment-filling', 25, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Bayaran', 'Payment Confirmation', 'payment-confirm', '/ppv-ab/payment-confirm', 26, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');
        //         Module::seedChild('Cetakan Kad', 'Card Generation', 'generate-card', '/ppv-ab/generate-card', 27, 'Permohonan Vesel Zon A/B (Bina Baru Dalam Negara)');

        //         // PP-PPV-05-A - VeselMppi
        //         Module::seed('Permohonan Vesel MPPI (Bina Baru Dalam Negara)', 'MPPI Vessel Application (Build In Country)', 'ppv-mppi', '/ppv-mppi', 'fas fa-edit', 92, true);
        //         Module::seedChild('Borang Permohonan', 'Vessel Application Form', 'form', '/ppv-mppi/form', 1, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Dokumen & Ulasan', 'Document Review & Comment', 'form-review', '/ppv-mppi/form-review', 2, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Dokumen General Arrangement(GA)', 'General Arrangement(GA) Document Approval', 'ga-review', '/ppv-mppi/ga-review', 3, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Mesyuarat', 'Kickoff Meeting Information', 'kickoff-meeting', '/ppv-mppi/kickoff-meeting', 4, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Mesyuarat', 'Kickoff Meeting Confirmation', 'confirm-meeting', '/ppv-mppi/confirm-meeting', 5, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-meeting', '/ppv-mppi/kickoff-minute-meeting', 6, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Review', 'kickoff-minute-review', '/ppv-mppi/kickoff-minute-review', 7, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Keputusan Minit Mesyuarat Kickoff', 'Kickoff Meeting Decision', 'kickoff-minute-decision', '/ppv-mppi/kickoff-minute-decision', 8, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting', '50-vessel-construction-meeting', '/ppv-mppi/50-vessel-construction-meeting', 9, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 50% Mesyuarat', '50% Vessel Contruction Meeting Confirmation', '50-vessel-construction-meeting-confirm', '/ppv-mppi/50-vessel-construction-meeting-confirm', 10, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Laporan Pemantauan Kemajuan 50% Pembinaan Vesel', '50% Vessel Contruction Report', '50-vessel-construction-report', '/ppv-mppi/50-vessel-construction-report', 11, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting', '100-vessel-construction-meeting', '/ppv-mppi/100-vessel-construction-meeting', 12, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Pembinaan Vesel 100% Mesyuarat', '100% Vessel Contruction Meeting Confirmation', '100-vessel-construction-confirmation', '/ppv-mppi/100-vessel-construction-confirmation', 13, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Laporan Pembinaan Vesel 100%', '100% Vessel Contruction Report', '100-vessel-construction-report', '/ppv-mppi/100-vessel-construction-report', 14, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Laporan 100% Pembinaan Vesel', '100% Vessel Contruction Report Review', '100-vessel-construction-report-review', '/ppv-mppi/100-vessel-construction-report-review', 15, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan dan Sokongan', 'Review and Support', 'review-and-support', '/ppv-mppi/review-and-support', 16, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Menjana Surat Keputusan', 'Result Letter Generation', 'result-letter-generation', '/ppv-mppi/result-letter-generation', 17, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Aktivit SLP', 'SLP Activity Declaration', 'slp-activity-declaration', '/ppv-mppi/slp-activity-declaration', 18, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Aktivit SLP', 'SLP Activity Review', 'slp-activity-review', '/ppv-mppi/slp-activity-review', 19, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Maklumat Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting', 'vessel-inspection-meeting', '/ppv-mppi/vessel-inspection-meeting', 20, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'Vessel Inspection Meeting Decision', 'vessel-inspection-meeting-decision', '/ppv-mppi/vessel-inspection-meeting-decision', 21, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Borang LPI 1B/95', 'LPI Form 1B/95', 'lpi-form', '/ppv-mppi/lpi-form', 22, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Semakan Borang LPI 1B/95', 'LPI Form 1B/95 Review', 'lpi-review', '/ppv-mppi/lpi-review', 23, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Nombor SSD lesen dan geran lama bagi Ganti Kulit', 'SSD Number and Old Vessel', 'ssd-number', '/ppv-mppi/ssd-number', 24, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Mengisi Nombor Resit Bayaran ', 'Filling Resit Payment', 'payment-filling', '/ppv-mppi/payment-filling', 25, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Pengesahan Bayaran', 'Payment Confirmation', 'payment-confirm', '/ppv-mppi/payment-confirm', 26, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');
        //         Module::seedChild('Cetakan Kad', 'Card Generation', 'generate-card', '/ppv-mppi/generate-card', 27, 'Permohonan Vesel MPPI (Bina Baru Dalam Negara)');

        // pp-ppv-04-A
        // //  Parent
        // Module::seed('Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara','Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara','permohonan-vesel',                 '/permohonan-vesel','fas fa-ship',100,true);
        // // Child 1
        // Module::seedChild(
        //     'Permohonan','Application Form','permohonan','/permohonan-vesel/permohonan',     1,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // Child 2 (fixed URL to match slug)
        // Module::seedChild(
        //     'Semakan Dokumen Permohonan','Document Review & Comments','semakan-dokumen','/permohonan-vesel/semakan-dokumen',2,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // Child 3
        // Module::seedChild('Pengesahan GA','GA Verification','pengesahan-ga','/permohonan-vesel/pengesahan-ga',3,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 5
        // Module::seedChild('Sah Pinda Tarikh Kickoff ','Confirm / Amend Date','tarikh-kickoff-pinda','/permohonan-vesel/tarikh-kickoff-pinda',5,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 7
        // Module::seedChild('Keputusan Minit Mesyuarat Kickoff','Meeting Minutes Decision','keputusan-minit-mesyuarat','/permohonan-vesel/keputusan-minit-mesyuarat',7,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 8
        // Module::seedChild('Semakan Minit Mesyuarat','Review & Feedback','semakan-ulasan','/permohonan-vesel/semakan-ulasan',8,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 9
        // Module::seedChild('Pengesahan Minit Mesyuarat','Verify Meeting Minutes','pengesahan-minit-mesyuarat','/permohonan-vesel/pengesahan-minit-mesyuarat',9,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 11
        // Module::seedChild('Sah Pinda Tarikh Pemeriksaan 50%','Confirm / Amend Date & Generate Letter','surat-jemputan-50','/permohonan-vesel/surat-jemputan-50',11,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 13
        // Module::seedChild('Laporan Kemajuan Pembinaan 50%','Construction Progress Report','kemajuan-50','/permohonan-vesel/kemajuan-50',13,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 15
        // Module::seedChild('Sah Pinda Tarikh Pemeriksaan 100%','Confirm / Amend Date & Generate Letter 100%','surat-jemputan-100','/permohonan-vesel/surat-jemputan-100',15,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 16
        // Module::seedChild('Laporan Kemajuan Pembinaan 100%','Construction Progress Report 100%','kemajuan-100','/permohonan-vesel/kemajuan-100',16,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 17
        // Module::seedChild('Laporan HOB','HOB Report','laporan-hob','/permohonan-vesel/laporan-hob',17,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 18
        // Module::seedChild('Semakan','Review & Feedback FA','semakan-ulasan-fa','/permohonan-vesel/semakan-ulasan-fa',18,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 19
        // Module::seedChild('Semakan dan Sokongan','Review & Feedback KCSPT','semakan-ulasan-kcspt','/permohonan-vesel/semakan-ulasan-kcspt',19,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 23
        // Module::seedChild('Keputusan','Review & Feedback PKSPT','semakan-ulasan-pkspt','/permohonan-vesel/semakan-ulasan-pkspt',23,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 25
        // Module::seedChild('Semakan Borang Aktiviti','Activity Review','semakan-aktiviti','/permohonan-vesel/semakan-aktiviti',25,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 27
        // Module::seedChild('Sah Pinda Tarikh Laporan LPI','Inspection Attendance Date','tarikh-hadir-pemeriksaan','/permohonan-vesel/tarikh-hadir-pemeriksaan',27,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 28
        // Module::seedChild('Laporan LPI','LPI Report','laporan-lpi','/permohonan-vesel/laporan-lpi',28,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 29
        // Module::seedChild('Semakan Laporan LPI','Final Review & Feedback KPP','semakan-ulasan-kpp','/permohonan-vesel/semakan-ulasan-kpp',29,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 31
        // Module::seedChild('Serah Lesen & Geran Lama','SSD License & Grant Number','no-ssd-geran','/permohonan-vesel/no-ssd-geran',31,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 32
        // Module::seedChild('Resit Pembayaran','Payment Receipt & Tinplate Installation','resit-pemasangan-tinplate','/permohonan-vesel/resit-pemasangan-tinplate',32,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 33
        // Module::seedChild('Semakan Resit Pembayaran','Review and Verification','semakan-pengesahan','/permohonan-vesel/semakan-pengesahan',33,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');
        // // child 34
        // Module::seedChild('Cetakan Lesen & Geran','Physical License & Grant','lesen-geran-fizikal','/permohonan-vesel/lesen-geran-fizikal',34,'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Bina Baru Dalam Negara');

        // muhaimin ppv04b
        // // Parent
        // Module::seed(
        //     'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan',
        //     'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan',
        //     'PP-PPV-04-B',
        //     '/PP-PPV-04-B',
        //     'fas fa-fish',
        //     101,
        //     true
        // );
        // // 1
        // Module::seedChild('Permohonan', 'Application', 'Permohonan', '/PP-PPV-04-B/Permohonan', 1, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 2
        // Module::seedChild('Semakan Dokumen & Ulasan', 'FAD Document Review', 'SemakanDokumen', '/PP-PPV-04-B/SemakanDokumen', 2, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 3
        // Module::seedChild('Semakan Dokumen & Ulasan', 'KDP Review', 'SokonganUlasan', '/PP-PPV-04-B/SokonganUlasan', 3, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // //pemohon bgi tarikh
        // // 4
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan', 'FAD Inspection Input', 'PindaTarikh', '/PP-PPV-04-B/PindaTarikh', 4, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 5
        // Module::seedChild('Menjana Surat Tarikh Pemeriksaan', 'KDP Call Officer', 'SuratPemeriksaan', '/PP-PPV-04-B/SuratPemeriksaan', 5, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 6
        // Module::seedChild('Laporan Pemeriksaan 1', 'PKEJ Inspection Report', 'LaporanPemeriksaan', '/PP-PPV-04-B/LaporanPemeriksaan', 6, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 7
        // Module::seedChild('Semakan Laporan Pemeriksaan 1', 'KCSPT Review', 'SokonganUlasan-1', '/PP-PPV-04-B/SokonganUlasan-1', 7, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 8
        // Module::seedChild('Semakan Laporan Pemeriksaan 1', 'PPN/JPLS Review', 'SokonganUlasan-2', '/PP-PPV-04-B/SokonganUlasan-2', 8, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 9
        // Module::seedChild('Maklumat Tarikh Pemeriksaan Laporan HOB', 'KCSPT HOB Scheduling', 'CadangHOB', '/PP-PPV-04-B/CadangHOB', 9, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 10
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan Laporan HOB', 'KCBIO Confirm Date', 'PindaHOB', '/PP-PPV-04-B/PindaHOB', 10, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 11
        // Module::seedChild('Menjana Surat Tarikh Pemeriksaan Laporan HOB', 'KCSPT Generate HOB 1 Letter', 'JanaSuratHOB', '/PP-PPV-04-B/JanaSuratHOB', 11, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 12
        // Module::seedChild('Laporan HOB 1', 'KCBIO HOB 1', 'LaporanHOB', '/PP-PPV-04-B/LaporanHOB', 12, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 13
        // Module::seedChild('Semakan & Ulasan', 'KCSPT Review 2', 'SemakanUlasan', '/PP-PPV-04-B/SemakanUlasan', 13, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // //pemohon isi tarikh hob 2
        // // 14
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'PKEJ Confirm HOB Date', 'PindaHOB-2', '/PP-PPV-04-B/PindaHOB-2', 14, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 15
        // Module::seedChild('Menjana Surat Tarikh Pemeriksaan Laporan HOB 2', 'KCSPT Generate HOB 2 Letter', 'JanaSuratHOB-2', '/PP-PPV-04-B/JanaSuratHOB-2', 15, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 16
        // Module::seedChild('Laporan Pemeriksaan Vesel', 'PKEJ Vessel Report', 'LaporanGA-2', '/PP-PPV-04-B/LaporanGA-2', 16, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 17
        // Module::seedChild('Pengesahan GA', 'PKEJ GA Verification', 'PengesahanGA', '/PP-PPV-04-B/PengesahanGA', 17, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 18
        // Module::seedChild('Semakan Laporan Pemeriksaan Vesel', 'PKEJ Review', 'SemakanUlasan-3', '/PP-PPV-04-B/SemakanUlasan-3', 18, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 19
        // Module::seedChild('Laporan HOB 2', 'KCBIO HOB 2', 'LaporanHOB-2', '/PP-PPV-04-B/LaporanHOB-2', 19, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 20
        // Module::seedChild('Semakan Peringkat Negeri', 'PPN/JPLS Review', 'SokonganUlasan-3', '/PP-PPV-04-B/SokonganUlasan-3', 20, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 21
        // Module::seedChild('Semakan Peringkat Ibu Pejabat', 'PPL Review', 'SokonganUlasan-4', '/PP-PPV-04-B/SokonganUlasan-4', 21, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 22
        // Module::seedChild('Semakan Peringkat Ibu Pejabat', 'KCPL Support', 'SokonganUlasan-5', '/PP-PPV-04-B/SokonganUlasan-5', 22, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 23
        // Module::seedChild('Keputusan', 'PKSPT Decision', 'Keputusan', '/PP-PPV-04-B/Keputusan', 23, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 24
        // Module::seedChild('Sah Pinda Tarikh Laporan LPI', 'KDP Confirm Report', 'PindaLpi-2', '/PP-PPV-04-B/PindaLpi-2', 24, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 25
        // Module::seedChild('Laporan LPI', 'FAD LPI Report', 'LaporanPemeriksaan-2', '/PP-PPV-04-B/LaporanPemeriksaan-2', 25, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 26
        // Module::seedChild('Semakan Laporan LPI', 'KDP Review', 'SemakanUlasan-2', '/PP-PPV-04-B/SemakanUlasan-2', 26, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 27
        // Module::seedChild('Serah Lesen & Geran Lama', 'FAN Old License & Grant', 'LesenGeranLama', '/PP-PPV-04-B/LesenGeranLama', 27, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 28
        // Module::seedChild('Resit Pembayaran', 'FAD Payment Receipt', 'ResitBayaran', '/PP-PPV-04-B/ResitBayaran', 28, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 29
        // Module::seedChild('Semakan Resit Pembayaran', 'KDP Payment Verification', 'PengesahanBayaran', '/PP-PPV-04-B/PengesahanBayaran', 29, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');
        // // 30
        // Module::seedChild('Cetakan Lesen & Geran', 'KDP Print License & Grant', 'CetakLesenGeran', '/PP-PPV-04-B/CetakLesenGeran', 30, 'Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - Terpakai Tempatan');

        // // pp-ppv-08-A
        // //  Parent
        // Module::seed('Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara','Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara','special-vessel-application-new',                 '/special-vessel-application-new','fas fa-ship',102,true);
        // // Child 1
        // Module::seedChild(
        //     'Permohonan','Application Form','permohonan','/special-vessel-application-new/permohonan',     1,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // Child 2 (fixed URL to match slug)
        // Module::seedChild(
        //     'Semakan Dokumen Permohonan','Document Review & Comments','semakan-dokumen','/special-vessel-application-new/semakan-dokumen',2,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // Child 3
        // Module::seedChild('Pengesahan GA','GA Verification','pengesahan-ga','/special-vessel-application-new/pengesahan-ga',3,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 5
        // Module::seedChild('Sah Pinda Tarikh Kickoff ','Confirm / Amend Date','tarikh-kickoff-pinda','/special-vessel-application-new/tarikh-kickoff-pinda',5,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 7
        // Module::seedChild('Keputusan Minit Mesyuarat Kickoff','Meeting Minutes Decision','keputusan-minit-mesyuarat','/special-vessel-application-new/keputusan-minit-mesyuarat',7,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 8
        // Module::seedChild('Semakan Minit Mesyuarat','Review & Feedback','semakan-ulasan','/special-vessel-application-new/semakan-ulasan',8,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 9
        // Module::seedChild('Pengesahan Minit Mesyuarat','Verify Meeting Minutes','pengesahan-minit-mesyuarat','/special-vessel-application-new/pengesahan-minit-mesyuarat',9,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 11
        // Module::seedChild('Sah Pinda Tarikh Pemeriksaan 50%','Confirm / Amend Date & Generate Letter','surat-jemputan-50','/special-vessel-application-new/surat-jemputan-50',11,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 13
        // Module::seedChild('Laporan Kemajuan Pembinaan 50%','Construction Progress Report','kemajuan-50','/special-vessel-application-new/kemajuan-50',13,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 15
        // Module::seedChild('Sah Pinda Tarikh Pemeriksaan 100%','Confirm / Amend Date & Generate Letter 100%','surat-jemputan-100','/special-vessel-application-new/surat-jemputan-100',15,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 16
        // Module::seedChild('Laporan Kemajuan Pembinaan 100%','Construction Progress Report 100%','kemajuan-100','/special-vessel-application-new/kemajuan-100',16,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 17
        // Module::seedChild('Laporan HOB','HOB Report','laporan-hob','/special-vessel-application-new/laporan-hob',17,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 18
        // Module::seedChild('Semakan','Review & Feedback FA','semakan-ulasan-fa','/special-vessel-application-new/semakan-ulasan-fa',18,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 19
        // Module::seedChild('Semakan dan Sokongan','Review & Feedback KCSPT','semakan-ulasan-kcspt','/special-vessel-application-new/semakan-ulasan-kcspt',19,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 23
        // Module::seedChild('Keputusan','Review & Feedback PKSPT','semakan-ulasan-pkspt','/special-vessel-application-new/semakan-ulasan-pkspt',23,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 25
        // Module::seedChild('Semakan Borang Aktiviti','Activity Review','semakan-aktiviti','/special-vessel-application-new/semakan-aktiviti',25,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 27
        // Module::seedChild('Sah Pinda Tarikh Laporan LPI','Inspection Attendance Date','tarikh-hadir-pemeriksaan','/special-vessel-application-new/tarikh-hadir-pemeriksaan',27,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 28
        // Module::seedChild('Laporan LPI','LPI Report','laporan-lpi','/special-vessel-application-new/laporan-lpi',28,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 29
        // Module::seedChild('Semakan Laporan LPI','Final Review & Feedback KPP','semakan-ulasan-kpp','/special-vessel-application-new/semakan-ulasan-kpp',29,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 31
        // Module::seedChild('Serah Lesen & Geran Lama','SSD License & Grant Number','no-ssd-geran','/special-vessel-application-new/no-ssd-geran',31,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 32
        // Module::seedChild('Resit Pembayaran','Payment Receipt & Tinplate Installation','resit-pemasangan-tinplate','/special-vessel-application-new/resit-pemasangan-tinplate',32,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 33
        // Module::seedChild('Semakan Resit Pembayaran','Review and Verification','semakan-pengesahan','/special-vessel-application-new/semakan-pengesahan',33,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');
        // // child 34
        // Module::seedChild('Cetakan Lesen & Geran','Physical License & Grant','lesen-geran-fizikal','/special-vessel-application-new/lesen-geran-fizikal',34,'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara');

        // muhaimin ppv08b
        // Parent
        // Module::seed(
        //         'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan',
        //         'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan',
        //         'special-vessel-application-used',
        //         '/special-vessel-application-used',
        //         'fas fa-fish',
        //         101,
        //         true
        // );
        // // 1
        // Module::seedChild('Permohonan', 'Application', 'Permohonan', '/special-vessel-application-used/Permohonan', 1, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 2
        // Module::seedChild('Semakan Dokumen & Ulasan', 'FAD Document Review', 'SemakanDokumen', '/special-vessel-application-used/SemakanDokumen', 2, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 3
        // Module::seedChild('Semakan Dokumen & Ulasan', 'KDP Review', 'SokonganUlasan', '/special-vessel-application-used/SokonganUlasan', 3, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // //pemohon bgi tarikh
        // // 4
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan', 'FAD Inspection Input', 'PindaTarikh', '/special-vessel-application-used/PindaTarikh', 4, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 5
        // Module::seedChild('Menjana Surat Tarikh Pemeriksaan', 'KDP Call Officer', 'SuratPemeriksaan', '/special-vessel-application-used/SuratPemeriksaan', 5, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 6
        // Module::seedChild('Laporan Pemeriksaan 1', 'PKEJ Inspection Report', 'LaporanPemeriksaan', '/special-vessel-application-used/LaporanPemeriksaan', 6, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 7
        // Module::seedChild('Semakan Laporan Pemeriksaan 1', 'KCSPT Review', 'SokonganUlasan-1', '/special-vessel-application-used/SokonganUlasan-1', 7, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 8
        // Module::seedChild('Semakan Laporan Pemeriksaan 1', 'PPN/JPLS Review', 'SokonganUlasan-2', '/special-vessel-application-used/SokonganUlasan-2', 8, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 9
        // Module::seedChild('Maklumat Tarikh Pemeriksaan Laporan HOB', 'KCSPT HOB Scheduling', 'CadangHOB', '/special-vessel-application-used/CadangHOB', 9, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 10
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan Laporan HOB', 'KCBIO Confirm Date', 'PindaHOB', '/special-vessel-application-used/PindaHOB', 10, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 11
        // Module::seedChild('Menjana Surat Tarikh Pemeriksaan Laporan HOB', 'KCSPT Generate HOB 1 Letter', 'JanaSuratHOB', '/special-vessel-application-used/JanaSuratHOB', 11, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 12
        // Module::seedChild('Laporan HOB 1', 'KCBIO HOB 1', 'LaporanHOB', '/special-vessel-application-used/LaporanHOB', 12, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 13
        // Module::seedChild('Semakan & Ulasan', 'KCSPT Review 2', 'SemakanUlasan', '/special-vessel-application-used/SemakanUlasan', 13, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // //pemohon isi tarikh hob 2
        // // 14
        // Module::seedChild('Pengesahan Tarikh Pemeriksaan Vesel', 'PKEJ Confirm HOB Date', 'PindaHOB-2', '/special-vessel-application-used/PindaHOB-2', 14, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 15
        // Module::seedChild('Menjana Surat Tarikh Pemeriksaan Laporan HOB 2', 'KCSPT Generate HOB 2 Letter', 'JanaSuratHOB-2', '/special-vessel-application-used/JanaSuratHOB-2', 15, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 16
        // Module::seedChild('Laporan Pemeriksaan Vesel', 'PKEJ Vessel Report', 'LaporanGA-2', '/special-vessel-application-used/LaporanGA-2', 16, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 17
        // Module::seedChild('Pengesahan GA', 'PKEJ GA Verification', 'PengesahanGA', '/special-vessel-application-used/PengesahanGA', 17, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 18
        // Module::seedChild('Semakan Laporan Pemeriksaan Vesel', 'PKEJ Review', 'SemakanUlasan-3', '/special-vessel-application-used/SemakanUlasan-3', 18, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 19
        // Module::seedChild('Laporan HOB 2', 'KCBIO HOB 2', 'LaporanHOB-2', '/special-vessel-application-used/LaporanHOB-2', 19, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 20
        // Module::seedChild('Semakan Peringkat Negeri', 'PPN/JPLS Review', 'SokonganUlasan-3', '/special-vessel-application-used/SokonganUlasan-3', 20, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 21
        // Module::seedChild('Semakan Peringkat Ibu Pejabat', 'PPL Review', 'SokonganUlasan-4', '/special-vessel-application-used/SokonganUlasan-4', 21, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 22
        // Module::seedChild('Semakan Peringkat Ibu Pejabat', 'KCPL Support', 'SokonganUlasan-5', '/special-vessel-application-used/SokonganUlasan-5', 22, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 23
        // Module::seedChild('Keputusan', 'PKSPT Decision', 'Keputusan', '/special-vessel-application-used/Keputusan', 23, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 24
        // Module::seedChild('Sah Pinda Tarikh Laporan LPI', 'KDP Confirm Report', 'PindaLpi-2', '/special-vessel-application-used/PindaLpi-2', 24, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 25
        // Module::seedChild('Laporan LPI', 'FAD LPI Report', 'LaporanPemeriksaan-2', '/special-vessel-application-used/LaporanPemeriksaan-2', 25, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 26
        // Module::seedChild('Semakan Laporan LPI', 'KDP Review', 'SemakanUlasan-2', '/special-vessel-application-used/SemakanUlasan-2', 26, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 27
        // Module::seedChild('Serah Lesen & Geran Lama', 'FAN Old License & Grant', 'LesenGeranLama', '/special-vessel-application-used/LesenGeranLama', 27, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 28
        // Module::seedChild('Resit Pembayaran', 'FAD Payment Receipt', 'ResitBayaran', '/special-vessel-application-used/ResitBayaran', 28, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 29
        // Module::seedChild('Semakan Resit Pembayaran', 'KDP Payment Verification', 'PengesahanBayaran', '/special-vessel-application-used/PengesahanBayaran', 29, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');
        // // 30
        // Module::seedChild('Cetakan Lesen & Geran', 'KDP Print License & Grant', 'CetakLesenGeran', '/special-vessel-application-used/CetakLesenGeran', 30, 'Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - - Terpakai Tempatan');

        // DB_Tools
        //  Module::seed('Pangkalan Data Elesen 2.0','Utiliti pangkalan data: senarai jadual & eksport','db-elesen2','/DB','fa fa-database',9999,true);
        //  Module::seedChild('DB Tools', 'Senarai jadual + muat turun (CSV/JSON/SQL & seluruh DB)','db-tools','/DB',1,'Pangkalan Data Elesen 2.0');

        // $this->call(PkModuleSeeder::class);

        // FARIS
        // require __DIR__ . '/ModuleSeederByModule/PP-PVP.php';
        // require __DIR__ . '/ModuleSeederByModule/PP-PPV.php';
        // require __DIR__ . '/ModuleSeederByModule/PP_GE_01.php';

        // //Adly

        // Module::seed('Maklumat Sokongan', 'Support Information', 'support-information', '/support-information', 'fas fa-edit', 78, true);
        // Module::seedChild('Pengiraan Mata Kesalahan', 'Merits Calculation', 'fishermanMerits', '/fishermanMerits', 1, 'Maklumat Sokongan');
        // Module::seedChild('Sijil Pantas', 'Fast Certificate', 'fastCertificate', 'fastCertificate', 2, 'Maklumat Sokongan');
        // Module::seedChild('Surat Tunjuk Sebab', 'Show Cause Letter', 'causeLetter', 'causeLetter', 3, 'Maklumat Sokongan');


        // ++++++++++ (PP-GE-01-A) GANTI ENJIN SAMPAN ++++++++++
       //  Module::seed('Ganti Enjin - Sampan', 'Ganti Enjin - Sampan', 'PP-GE-01-A', '/PP-GE-01-A', 'fas fa-cogs', 1100, true);
       //  Module::seedChild('Permohonan', 'Permohonan', 'Permohonan', '/PP-GE-01-A/Permohonan', 1, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Dokumen', 'Semakan Dokumen', 'SemakanDokumen', '/PP-GE-01-A/SemakanDokumen', 2, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'PindaTarikhJemputan', '/PP-GE-01-A/PindaTarikhJemputan', 3, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pemeriksaan LPI', 'Pemeriksaan LPI', 'PemeriksaanLPI', '/PP-GE-01-A/PemeriksaanLPI', 4, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Keputusan', 'Keputusan', 'Keputusan', '/PP-GE-01-A/Keputusan', 5, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Serah Lesen & Geran Lama', 'Serah Lesen & Geran Lama', 'SerahLesenGeran', '/PP-GE-01-A/SerahLesenGeran', 6, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-A/ResitPembayaran', 7, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-A/PengesahanBayaran', 8, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-A/CetakLesen', 9, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-A/SemakanUlasan', 10, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Ulasan - KCSPT(N)', 'Semakan Ulasan - KCSPT(N)', 'SemakanUlasanKCSPTN', '/PP-GE-01-A/SemakanUlasanKCSPTN', 11, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pemeriksaan LPI - 2', 'Pemeriksaan LPI - 2', 'PemeriksaanLPI-2', '/PP-GE-01-A/PemeriksaanLPI-2', 12, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Sokongan Ulasan - KCSPT(N)', 'Sokongan Ulasan - KCSPT(N)', 'SokonganUlasanKCSPTN', '/PP-GE-01-A/SokonganUlasanKCSPTN', 13, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Keputusan Rayuan - PPN', 'Keputusan Rayuan - PPN', 'KeputusanRayuanPPN', '/PP-GE-01-A/KeputusanRayuanPPN', 14, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Ulasaan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-A/SemakanUlasan', 15, 'Ganti Enjin - Sampan');

        // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


       //  ++++++++++ (PP-GE-01-B) GANTI ENJIN VESEL ZON A ++++++++++
       //  Module::seed('Ganti Enjin - Vesel Zon A', 'Ganti Enjin - Vesel Zon A', 'PP-GE-01-B', '/PP-GE-01-B', 'fas fa-cogs', 1101, true);
       //  Module::seedChild('Permohonan', 'Permohonan', 'Permohonan', '/PP-GE-01-B/Permohonan', 1, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Dokumen', 'Semakan Dokumen', 'SemakanDokumen', '/PP-GE-01-B/SemakanDokumen', 2, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'PindaTarikhJemputan', '/PP-GE-01-B/PindaTarikhJemputan', 3, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pemeriksaan LPI', 'Pemeriksaan LPI', 'PemeriksaanLPI', '/PP-GE-01-B/PemeriksaanLPI', 4, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Keputusan', 'Keputusan', 'Keputusan', '/PP-GE-01-B/Keputusan', 5, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-B/SemakanUlasan', 7, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Serah Lesen & Geran Lama', 'Serah Lesen & Geran Lama', 'SerahLesenGeran', '/PP-GE-01-B/SerahLesenGeran', 9, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pinda Tarikh Pemeriksaan 100%', 'Pinda Tarikh Pemeriksaan 100%', 'PindaTarikhJemputan-2', '/PP-GE-01-B/PindaTarikhJemputan-2', 10, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Laporan Pemeriksaan 100%', 'Laporan Pemeriksaan 100%', 'LaporanPemeriksaan100', '/PP-GE-01-B/LaporanPemeriksaan100', 11, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pemeriksaan LPI - 2', 'Pemeriksaan LPI - 2', 'PemeriksaanLPI-2', '/PP-GE-01-B/PemeriksaanLPI-2', 12, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan & Pengesahan 100%', 'Semakan & Pengesahan 100%', 'SemakanPengesahan100', '/PP-GE-01-B/SemakanPengesahan100', 13, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pematuhan Pelesenan', 'Pematuhan Pelesenan', 'PengesahanPematuhanPelesenan', '/PP-GE-01-B/PengesahanPematuhanPelesenan', 14, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-B/ResitPembayaran', 15, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-B/PengesahanBayaran', 16, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-B/CetakLesen', 17, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Dokumen - 2', 'Semakan Dokumen - 2', 'SemakanDokumen-2', '/PP-GE-01-B/SemakanDokumen-2', 18, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Sokongan Ulasan', 'Sokongan Ulasan', 'SokonganUlasan', '/PP-GE-01-B/SokonganUlasan', 19, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan - PPW', 'Semakan Ulasan - PPW', 'SemakanUlasanPPW', '/PP-GE-01-B/SemakanUlasanPPW', 20, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan - FA(N)',  'Semakan Ulasan - FA(N)', 'SemakanUlasanFAN', '/PP-GE-01-B/SemakanUlasanFAN', 21, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan - KCSPT(N)', 'Semakan Ulasan - KCSPT(N)', 'SemakanUlasanKCSPTN', '/PP-GE-01-B/SemakanUlasanKCSPTN', 22, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pemeriksaan LPI - 3', 'Pemeriksaan LPI - 3', 'LaporanLPI-3', '/PP-GE-01-B/LaporanLPI-3', 23, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Sokongan Ulasan - KCSPT(N)', 'Sokongan Ulasan - KCSPT(N)', 'SokonganUlasanKCSPTN', '/PP-GE-01-B/SokonganUlasanKCSPTN', 24, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Keputusan Rayuan - PPN', 'Keputusan Rayuan - PPN', 'KeputusanRayuanPPN', '/PP-GE-01-B/KeputusanRayuanPPN', 25, 'Ganti Enjin - Vesel Zon A');
       // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

       // ++++++++++ (PP-GE-01-C) GANTI ENJIN VESEL ZON B/C/C2/MPPI/SKL ++++++++++
        // Module::seed('Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL', 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL', 'PP-GE-01-C', '/PP-GE-01-B', 'fas fa-cogs', 1102, true);
        // Module::seedChild('Permohonan', 'Permohonan', 'Permohonan', '/PP-GE-01-C/Permohonan', 1, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Dokumen', 'Semakan Dokumen', 'SemakanDokumen', '/PP-GE-01-C/SemakanDokumen', 2, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'PindaTarikhJemputan', '/PP-GE-01-C/PindaTarikhJemputan', 3, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pemeriksaan LPI', 'Pemeriksaan LPI', 'PemeriksaanLPI', '/PP-GE-01-C/PemeriksaanLPI', 4, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan', 'Sokongan Ulasan', 'SokonganUlasan', '/PP-GE-01-C/SokonganUlasan', 5, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-C/SemakanUlasan', 6, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan - 2', 'Sokongan Ulasan -2 ', 'SokonganUlasan-2', '/PP-GE-01-C/SokonganUlasan-2', 8, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan - PPN', 'Keputusan - PPN', 'KeputusanPPN', '/PP-GE-01-C/KeputusanPPN', 9, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Serah Lesen & Geran Lama', 'Serah Lesen & Geran Lama', 'SerahLesenGeran', '/PP-GE-01-C/SerahLesenGeran', 10, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan 100% Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan 100% Vesel & Penetapan Pegawai', 'PindaTarikhJemputan-2', '/PP-GE-01-C/PindaTarikhJemputan-2', 11, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pemeriksaan LPI - 2', 'Pemeriksaan LPI - 2', 'PemeriksaanLPI-2', '/PP-GE-01-C/PemeriksaanLPI-2', 12, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Pengesahan Pemeriksaan 100%', 'Semakan Pengesahan Pemeriksaan 100%', 'SemakanPengesahan100', '/PP-GE-01-C/SemakanPengesahan100', 13, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pematuhan Pelesenan', 'Pematuhan Pelesenan', 'PematuhanPelesenan', '/PP-GE-01-C/PematuhanPelesenan', 14, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan - 2', 'Semakan Ulasan', 'SemakanUlasan-2', '/PP-GE-01-C/SemakanUlasan-2', 15, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan - 3', 'Sokongan Ulasan - 3 ', 'SokonganUlasan-3', '/PP-GE-01-C/SokonganUlasan-3', 16, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan PPN - 2', 'Keputusan PPN - 2', 'KeputusanPPN-2', '/PP-GE-01-C/KeputusanPPN-2', 20, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-C/ResitPembayaran', 21, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-C/PengesahanBayaran', 22, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-C/CetakLesen', 23, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan Sarawak - PPW', 'Keputusan Sarawak - PPW', '  PPW', '/PP-GE-01-B/KeputusanPPW', 24, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Sarawak - 3', 'Semakan Ulasan Sarawak - 3', 'SemakanUlasan-3', '/PP-GE-01-C/SemakanUlasan-3', 25, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
         // ++++ RAYUAN +++
        // Module::seedChild('Semakan Ulasan Rayuan PPL/PPPLD', 'Semakan Ulasan Rayuan PPL/PPPLD', 'SemakanUlasanRayuanPPL_PPPLD', '/PP-GE-01-C/SemakanUlasanRayuanPPL_PPPLD', 27, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Rayuan KCL/KCLD', 'Semakan Ulasan Rayuan KCL/KCLD', 'SemakanUlasanRayuanKCL_KCLD', '/PP-GE-01-C/SemakanUlasanRayuanKCL_KCLD', 31, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        //  Module::seedChild('Pemeriksaan LPI/Pemeriksaan Kejuruteraan Rayuan - 3', 'Pemeriksaan LPI Rayuan - 3', 'PemeriksaanLPIRayuan-3', '/PP-GE-01-C/PemeriksaanLPIRayuan-3', 32, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan KCl/KCLD', 'Sokongan Ulasan Rayuan KCl/KCLD', 'SokonganUlasanRayuanKCL_KCLD', '/PP-GE-01-C/SokonganUlasanRayuanKCL_KCLD', 33, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan Rayuan PK(SPT)', 'Keputusan Rayuan PK(SPT)', 'KeputusanRayuanPKSPT', '/PP-GE-01-C/KeputusanRayuanPKSPT', 34, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan PPN/JPLS', 'Sokongan Ulasan Rayuan PPN/JPLS', 'SokonganUlasanRayuanPPN_JPLS', '/PP-GE-01-C/SokonganUlasanRayuanPPN_JPLS', 35, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan KCSPT(N)', 'Sokongan Ulasan Rayuan KCSPT(N)', 'SokonganUlasanRayuanKCSPTN', '/PP-GE-01-C/SokonganUlasanRayuanKCSPTN', 36, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Rayuan FA(N)', 'Semakan Ulasan Rayuan FA(N)', 'SemakanUlasanRayuanFAN', '/PP-GE-01-C/SemakanUlasanRayuanFAN', 37, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan Rayuan PPW', 'Keputusan Rayuan PPW', 'KeputusanRayuanPPW', '/PP-GE-01-C/KeputusanRayuanPPW', 38, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan KDP', 'Sokongan Ulasan Rayuan KDP', 'SokonganUlasanRayuanKDP', '/PP-GE-01-C/SokonganUlasanRayuanKDP', 39, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Dokumen Rayuan FA(D)', 'Semakan Dokumen Rayuan FA(D)', 'SemakanDokumenRayuanFAD', '/PP-GE-01-C/SemakanDokumenRayuanFAD', 40, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-C/SemakanUlasan', 6, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Sawarak - 2', 'Semakan Ulasan', 'SemakanUlasan-2', '/PP-GE-01-C/SemakanUlasan-2', 7, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan Sarawak - PPW', 'Keputusan Sarawak - PPW', '  PPW', '/PP-GE-01-B/KeputusanPPW', 10, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Serah Lesen & Geran Lama', 'Serah Lesen & Geran Lama', 'SerahLesenGeran', '/PP-GE-01-C/SerahLesenGeran', 11, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan 100% Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan 100% Vesel & Penetapan Pegawai', 'PindaTarikhJemputan-2', '/PP-GE-01-C/PindaTarikhJemputan-2', 12, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pemeriksaan LPI - 2', 'Pemeriksaan LPI - 2', 'PemeriksaanLPI-2', '/PP-GE-01-C/PemeriksaanLPI-2', 13, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pemeriksaan 100%', 'Pemeriksaan Laporan 100%', 'Pemeriksaan100', '/PP-GE-01-C/Pemeriksaan100', 14, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Pengesahan Pemeriksaan 100%', 'Semakan Pengesahan Pemeriksaan 100%', 'SemakanPengesahan100', '/PP-GE-01-C/SemakanPengesahan100', 15, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pematuhan Pelesenan', 'Pematuhan Pelesenan', 'PematuhanPelesenan', '/PP-GE-01-C/PematuhanPelesenan', 16, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Sarawak - 3', 'Semakan Ulasan Sarawak - 3', 'SemakanUlasan-3', '/PP-GE-01-C/SemakanUlasan-3', 17, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan - 4', 'Semakan Ulasan - 4', 'SemakanUlasan-4', '/PP-GE-01-C/SemakanUlasan-4', 18, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan - 3', 'Sokongan Ulasan - 3 ', 'SokonganUlasan-3', '/PP-GE-01-C/SokonganUlasan-3', 19, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan PPN - 2', 'Keputusan PPN - 2', 'KeputusanPPN-2', '/PP-GE-01-C/KeputusanPPN-2', 20, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-C/ResitPembayaran', 21, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-C/PengesahanBayaran', 22, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-C/CetakLesen', 23, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // ++++ RAYUAN +++
        // Module::seedChild('Keputusan Rayuan PPW', 'Keputusan Rayuan PPW', 'KeputusanRayuanPPW', '/PP-GE-01-C/KeputusanRayuanPPW', 24, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan KDP', 'Sokongan Ulasan Rayuan KDP', 'SokonganUlasanRayuanKDP', '/PP-GE-01-C/SokonganUlasanRayuanKDP', 25, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Dokumen Rayuan FA(D)', 'Semakan Dokumen Rayuan FA(D)', 'SemakanDokumenRayuanFAD', '/PP-GE-01-C/SemakanDokumenRayuanFAD', 26, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Rayuan PPL/PPPLD', 'Semakan Ulasan Rayuan PPL/PPPLD', 'SemakanUlasanRayuanPPL_PPPLD', '/PP-GE-01-C/SemakanUlasanRayuanPPL_PPPLD', 27, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan PPN/JPLS', 'Sokongan Ulasan Rayuan PPN/JPLS', 'SokonganUlasanRayuanPPN_JPLS', '/PP-GE-01-C/SokonganUlasanRayuanPPN_JPLS', 28, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan KCSPT(N)', 'Sokongan Ulasan Rayuan KCSPT(N)', 'SokonganUlasanRayuanKCSPTN', '/PP-GE-01-C/SokonganUlasanRayuanKCSPTN', 29, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Rayuan FA(N)', 'Semakan Ulasan Rayuan FA(N)', 'SemakanUlasanRayuanFAN', '/PP-GE-01-C/SemakanUlasanRayuanFAN', 30, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Semakan Ulasan Rayuan KCL/KCLD', 'Semakan Ulasan Rayuan KCL/KCLD', 'SemakanUlasanRayuanKCL_KCLD', '/PP-GE-01-C/SemakanUlasanRayuanKCL_KCLD', 31, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Pemeriksaan LPI/Pemeriksaan Kejuruteraan Rayuan - 3', 'Pemeriksaan LPI Rayuan - 3', 'PemeriksaanLPIRayuan-3', '/PP-GE-01-C/PemeriksaanLPIRayuan-3', 32, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Sokongan Ulasan Rayuan KCl/KCLD', 'Sokongan Ulasan Rayuan KCl/KCLD', 'SokonganUlasanRayuanKCL_KCLD', '/PP-GE-01-C/SokonganUlasanRayuanKCL_KCLD', 33, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // Module::seedChild('Keputusan Rayuan PK(SPT)', 'Keputusan Rayuan PK(SPT)', 'KeputusanRayuanPKSPT', '/PP-GE-01-C/KeputusanRayuanPKSPT', 34, 'Ganti Enjin - Vesel Zon B/C/C2/MPPI/SKL');
        // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

         // ++++++++++ (PP-GE-01-D) GANTI ENJIN VESEL ZON C3/ANGKUT ++++++++++
        // Module::seed('Ganti Enjin - Vesel Zon C3/Angkut', 'Ganti Enjin - Vesel Zon C3/Angkut', 'PP-GE-01-D', '/PP-GE-01-D', 'fas fa-cogs', 1103, true);
        // Module::seedChild('Permohonan', 'Permohonan', 'Permohonan', '/PP-GE-01-D/Permohonan', 1, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-D/SemakanUlasan', 2, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Resit', 'Semakan Resit', 'SemakanResit', '/PP-GE-01-D/SemakanResit', 3, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan - 2', 'Semakan Ulasan - 2', 'SemakanUlasan-2', '/PP-GE-01-D/SemakanUlasan-2', 4, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan', 'Sokongan Ulasan', 'SokonganUlasan', '/PP-GE-01-D/SokonganUlasan', 5, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 2', 'Sokongan Ulasan - 2', 'SokonganUlasan-2', '/PP-GE-01-D/SemakanUlasan-2', 6, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 3', 'Sokongan Ulasan - 3', 'SokonganUlasan-3', '/PP-GE-01-D/SemakanUlasan-3', 7, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Keputusan - KPP', 'Keputusan - KPP', 'KeputusanKPP', '/PP-GE-01-D/KeputusanKPP', 8, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan - 3', 'Semakan Ulasan - 3', 'SemakanUlasan-3', '/PP-GE-01-D/SemakanUlasan-3', 9, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan - 4', 'Semakan Ulasan - 4', 'SemakanUlasan-4', '/PP-GE-01-D/SemakanUlasan-4', 10, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 4', 'Sokongan Ulasan - 4', 'SokonganUlasan-4', '/PP-GE-01-D/SemakanUlasan-4', 11, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 5', 'Sokongan Ulasan - 5', 'SokonganUlasan-5', '/PP-GE-01-D/SemakanUlasan-5', 12, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan - 5', 'Semakan Ulasan - 5', 'SemakanUlasan-5', '/PP-GE-01-D/SemakanUlasan-5', 13, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 6', 'Sokongan Ulasan - 6', 'SokonganUlasan-6', '/PP-GE-01-D/SemakanUlasan-6', 14, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 7', 'Sokongan Ulasan - 7', 'SokonganUlasan-7', '/PP-GE-01-D/SemakanUlasan-7', 15, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Keputusan - KPP 2', 'Keputusan - KPP 2', 'KeputusanKPP2', '/PP-GE-01-D/KeputusanKPP2', 16, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'PindaTarikhJemputan', '/PP-GE-01-D/PindaTarikhJemputan', 17, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Pemeriksaan LPI', 'Pemeriksaan LPI', 'PemeriksaanLPI', '/PP-GE-01-D  /PemeriksaanLPI', 18, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan - 6', 'Semakan Ulasan - 6', 'SemakanUlasan-6', '/PP-GE-01-D/SemakanUlasan-6', 19, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Pengesahan dan Ulasan Laporan Pemeriksaan LPI', 'Pengesahan dan Ulasan Laporan Pemeriksaan LPI', 'PengesahanLPI', '/PP-GE-01-D/PengesahanLPI', 20, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 8', 'Sokongan Ulasan - 8', 'SokonganUlasan-8', '/PP-GE-01-D/SemakanUlasan-8', 21, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan - 7', 'Semakan Ulasan - 7', 'SemakanUlasan-7', '/PP-GE-01-D/SemakanUlasan-7', 22, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan - 9', 'Sokongan Ulasan - 9', 'SokonganUlasan-9', '/PP-GE-01-D/SemakanUlasan-9', 23, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Keputusan - PK(SPT)', 'Keputusan - PK(SPT)', 'KeputusanPKSPT', '/PP-GE-01-D/KeputusanPKSPT', 24, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-D/ResitPembayaran', 25, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-D/PengesahanBayaran', 26, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-D/CetakLesen', 27, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan ATF', 'Semakan Ulasan ATF', 'SemakanUlasanATF', '/PP-GE-01-D/SemakanUlasanATF', 28, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan ATF', 'Sokongan Ulasan ATF', 'SokonganUlasanATF', '/PP-GE-01-D/SokonganUlasanATF', 29, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Keputusan ATF', 'Keputusan ATF', 'KeputusanUlasanATF', '/PP-GE-01-D/KeputusanATF', 30, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Cetak Sijil ATF', 'Cetak Sijil ATF', 'CetakSijilATF', '/PP-GE-01-D/CetakSijilATF', 31, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Resit Pembayaran - 2', 'Resit Pembayaran - 2', 'ResitPembayaran-2', '/PP-GE-01-D/ResitPembayaran-2', 32, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // ++++RAYUAN++++
        // Module::seedChild('Semakan Ulasan Rayuan PPT', 'Sokongan Ulasan Rayuan PPT', 'SokonganUlasanRayuanPPT', '/PP-GE-01-D/SokonganUlasanRayuanPPT', 33, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan Rayuan KCT', 'Sokongan Ulasan Rayuan KCT', 'SokonganUlasanRayuanKCT', '/PP-GE-01-D/SokonganUlasanRayuanKCT', 34, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan Rayuan PK(SPT)', 'Sokongan Ulasan Rayuan PK(SPT)', 'SokonganUlasanRayuanPKSPT', '/PP-GE-01-D/SokonganUlasanRayuanPKSPT', 35, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Keputusan Rayuan PK(SPT)', 'Keputusan Rayuan PK(SPT)', 'KeputusanRayuanPKSPT', '/PP-GE-01-D/KeputusanRayuanPKSPT', 36, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan Rayuan FA(D)', 'Semakan Ulasan Rayuan FA(D)', 'SemakanUlasanRayuanFAD', '/PP-GE-01-D/SemakanUlasanRayuanFAD', 37, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan Rayuan KDP', 'Sokongan Ulasan Rayuan KDP', 'SokonganUlasanRayuanKDP', '/PP-GE-01-D/SokonganUlasanRayuanKDP', 38, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Semakan Ulasan Rayuan FA(N)', 'Semakan Ulasan Rayuan FA(N)', 'SemakanUlasanRayuanFAN', '/PP-GE-01-D/SemakanUlasanRayuanFAN', 39, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan Rayuan KCSPT(N)', 'Sokongan Ulasan Rayuan KCSPT(N)', 'SokonganUlasanRayuanKCSPTN', '/PP-GE-01-D/SokonganUlasanRayuanKCSPTN', 40, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // Module::seedChild('Sokongan Ulasan Rayuan PPN/JPLS', 'Sokongan Ulasan Rayuan PPN/JPLS', 'SokonganUlasanRayuanPPN_JPLS', '/PP-GE-01-D/SokonganUlasanRayuanKCL_KCLD', 41, 'Ganti Enjin - Vesel Zon C3/Angkut');
        // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


    }
}
