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

<<<<<<< HEAD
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

        // 2 - Modul Profil
        Module::seed('Profil', 'Profile', 'profile', '/profile', 'fas fa-user', 2, true);
			Module::seedChild('Pengguna', 'User', 'user', '/profile/user', 1, 'Profil');
            Module::seedChild('Kakitangan', 'Staff', 'staff', '/profile/staff', 2, 'Profil');
            Module::seedChild('Senarai Kakitangan', 'Staff List', 'stafflist', '/profile/stafflist', 3, 'Profil');
            //Ajim
            Module::seedChild('Pengurus Vesel', 'Vessel Manager', 'vesselmanager', '/profile/vesselmanager', 4, 'Profil');
            Module::seedChild('Pentadbir Harta / Pewaris', 'Inheritance Administrator / Heir', 'inheritance-administrator', '/profile/inheritance-administrator', 5, 'Profil');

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

            Module::seedChild('Jantina', 'Gender', 'genders', '/master-data/genders', 3, 'Data Utama');
                Module::seedChild('Tambah Jantina', 'Add Gender','add-gender', '/master-data/genders/add', 1, 'Jantina', false);
                Module::seedChild('Ubahsuai Jantina', 'Edit Gender','edit-gender', '/master-data/genders/{id}/edit', 2, 'Jantina', false);
                Module::seedChild('Padam Jantina', 'Delete Gender','delete-gender', null, 3, 'Jantina', false);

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

        // DB_Tools
        //  Module::seed('Pangkalan Data Elesen 2.0','Utiliti pangkalan data: senarai jadual & eksport','db-elesen2','/DB','fa fa-database',9999,true);
        //  Module::seedChild('DB Tools', 'Senarai jadual + muat turun (CSV/JSON/SQL & seluruh DB)','db-tools','/DB',1,'Pangkalan Data Elesen 2.0');

        // $this->call(PkModuleSeeder::class);

        // FARIS

//        require __DIR__ . '/ModuleSeederByModule/PP-PVP.php';
        // require __DIR__ . '/ModuleSeederByModule/PP-PPV.php';

        // require __DIR__ . '/ModuleSeederByModule/PP_GE_01.php';
        //Bahasa Melayu & English
        // 1 - Modul Dashboard
        Module::seed('Dashboard', 'Dashboard', 'dashboard', '/dashboard', 'fas fa-tachometer-alt', 1);

        // 2 - Modul Profil
        Module::seed('Profil', 'Profile', 'profile', '/profile', 'fas fa-user', 2, true);
			Module::seedChild('Pengguna', 'User', 'user', '/profile/user', 1, 'Profil');
            Module::seedChild('Kakitangan', 'Staff', 'staff', '/profile/staff', 2, 'Profil');
            Module::seedChild('Senarai Kakitangan', 'Staff List', 'stafflist', '/profile/stafflist', 3, 'Profil');
            //Ajim
            Module::seedChild('Pengurus Vesel', 'Vessel Manager', 'vesselmanager', '/profile/vesselmanager', 4, 'Profil');
            Module::seedChild('Pentadbir Harta / Pewaris', 'Inheritance Administrator / Heir', 'inheritance-administrator', '/profile/inheritance-administrator', 5, 'Profil');

        // 3 - Pengesahan Profil - Ajim
        Module::seed('Pengesahan Profil', 'Profile Verification', 'profile-verification', '/profile-verification', 'fas fa-user-check', 3, true);
            Module::seedChild('Pengurus Vesel', 'Vessel Manager', 'verification-vesselmanager', '/profile-verification/vesselmanager', 1, 'Pengesahan Profil');
            Module::seedChild('Pentadbir Harta / Pewaris', 'Inheritance Administrator / Heir', 'verification-inheritance-administrator', '/profile-verification/inheritance-administrator', 2, 'Pengesahan Profil');

        // 3 - Modul Watikah Pelantikan
        Module::seed('Watikah Pelantikan', 'User Appointment', 'appointment', '/appointment', 'fas fa-edit', 3, true);
			Module::seedChild('Kelulusan Watikah', 'Appointment Approval', 'approval', '/appointment/approval', 1, 'Watikah Pelantikan');
            Module::seedChild('Carian Watikah', 'Appointment List', 'search', '/appointment/search', 2, 'Watikah Pelantikan');

        // 4 - Modul Permohonan
        Module::seed('Permohonan', 'Application', 'application', '/application', 'fas fa-edit', 4, true);
			Module::seedChild('Borang Permohonan', 'Application Form', 'form', '/application/form', 1, 'Permohonan');
            Module::seedChild('Senarai Permohonan', 'Application List', 'formlist', '/application/formlist', 2, 'Permohonan');

        // 46 - Modul Hebahan
        Module::seed('Hebahan', 'Hebahan', 'hebahan', '/hebahan', 'fas fa-paper-plane', 46, true);
            Module::seedChild('Kemasukan Hebahan', 'Kemasukan Hebahan', 'hebahanlist', '/hebahan/hebahanlist', 1, 'Hebahan');
            Module::seedChild('Kelulusan Hebahan', 'Kelulusan Hebahan', 'hebahanapprovelist', '/hebahan/hebahanapprovelist', 2, 'Hebahan');

        // 47 - Modul Aduan
        Module::seed('Aduan', 'Complaint', 'complaint2', '/complaint2', 'fas fa-exclamation-triangle', 47, true);
            Module::seedChild('Senarai Aduan', 'Complaint List', 'complaintlist', '/complaint2/complaintlist', 1, 'Aduan');

        // 48 - Modul Pelaporan
        Module::seed('Pelaporan', 'Report', 'report', '/report', 'fas fa-database', 48, true);	
            Module::seedChild('Senarai Laporan', 'Report List', 'report-list', '/report/report-list', 1, 'Pelaporan');

        // 49 - Modul Data Utama
        Module::seed('Data Utama', 'Master Data', 'master-data', '/master-data', 'fas fa-database', 49, true);

            Module::seedChild('Bangsa', 'Race', 'races', '/master-data/races', 1, 'Data Utama');
                Module::seedChild('Tambah Bangsa', 'Add Race', 'add-race', '/master-data/races/add', 1, 'Bangsa', false);
                Module::seedChild('Ubahsuai Bangsa', 'Edit Race', 'edit-race', '/master-data/races/{id}/edit', 2, 'Bangsa', false);
                Module::seedChild('Padam Bangsa', 'Delete Race', 'delete-race', null, 3, 'Bangsa', false);

            Module::seedChild('Warganegara', 'Citizenship', 'citizenships', '/master-data/citizenships', 2, 'Data Utama');
                Module::seedChild('Tambah Warganegara', 'Add Citizenship', 'add-citizenship', '/master-data/citizenships/add', 1, 'Warganegara', false);
                Module::seedChild('Ubahsuai Warganegara', 'Edit Citizenship', 'edit-citizenship', '/master-data/citizenships/{id}/edit', 2, 'Warganegara', false);
                Module::seedChild('Padam Warganegara', 'Delete Citizenship', 'delete-citizenship', null, 3, 'Warganegara', false);

            Module::seedChild('Jantina', 'Gender', 'genders', '/master-data/genders', 3, 'Data Utama');
                Module::seedChild('Tambah Jantina', 'Add Gender','add-gender', '/master-data/genders/add', 1, 'Jantina', false);
                Module::seedChild('Ubahsuai Jantina', 'Edit Gender','edit-gender', '/master-data/genders/{id}/edit', 2, 'Jantina', false);
                Module::seedChild('Padam Jantina', 'Delete Gender','delete-gender', null, 3, 'Jantina', false);

            Module::seedChild('Daerah', 'District','districts', '/master-data/districts', 4, 'Data Utama');
                Module::seedChild('Tambah Daerah', 'Add District','add-district', '/master-data/districts/add', 1, 'Daerah', false);
                Module::seedChild('Ubahsuai Daerah', 'Edit District','edit-district', '/master-data/districts/{id}/edit', 2, 'Daerah', false);
                Module::seedChild('Padam Daerah', 'Delete District','delete-district', null, 3, 'Daerah', false);

            Module::seedChild('DUN', 'DUN', 'aduns', '/master-data/aduns', 5, 'Data Utama');
                Module::seedChild('Tambah DUN', 'Add DUN', 'add-adun', '/master-data/aduns/add', 1, 'DUN', false);
                Module::seedChild('Ubahsuai DUN', 'Edit DUN','edit-adun', '/master-data/aduns/{id}/edit', 2, 'DUN', false);
                Module::seedChild('Padam DUN', 'Delete DUN','delete-adun', null, 3, 'DUN', false);

            Module::seedChild('Parlimen', 'Parliament','parliaments', '/master-data/parliaments', 6, 'Data Utama');
                Module::seedChild('Tambah Parlimen', 'Add Parliament','add-parliament', '/master-data/parliaments/add', 1, 'Parlimen', false);
                Module::seedChild('Ubahsuai Parlimen', 'Edit Parliament','edit-parliament', '/master-data/parliaments/{id}/edit', 2, 'Parlimen', false);
                Module::seedChild('Padam Parlimen', 'Delete Parliament','delete-parliament', null, 3, 'Parlimen', false);

=======
        // Bahasa Melayu & English
        // 1 - Modul Dashboard
        Module::seed('Dashboard', 'Dashboard', 'dashboard', '/dashboard', 'fas fa-tachometer-alt', 1);

        // 46 - Modul Hebahan
        Module::seed('Hebahan', 'Hebahan', 'hebahan', '/hebahan', 'fas fa-paper-plane', 46, true);
            Module::seedChild('Kemasukan Hebahan', 'Kemasukan Hebahan', 'hebahanlist', '/hebahan/hebahanlist', 1, 'Hebahan');
            Module::seedChild('Kelulusan Hebahan', 'Kelulusan Hebahan', 'hebahanapprovelist', '/hebahan/hebahanapprovelist', 2, 'Hebahan');

        // 47 - Modul Aduan
        Module::seed('Aduan', 'Complaint', 'complaint2', '/complaint2', 'fas fa-exclamation-triangle', 47, true);
            Module::seedChild('Senarai Aduan', 'Complaint List', 'complaintlist', '/complaint2/complaintlist', 1, 'Aduan');

        // 48 - Modul Pelaporan
        Module::seed('Pelaporan', 'Report', 'report', '/report', 'fas fa-database', 48, true);	
            Module::seedChild('Senarai Laporan', 'Report List', 'report-list', '/report/report-list', 1, 'Pelaporan');

        // 49 - Modul Data Utama
        Module::seed('Data Utama', 'Master Data', 'master-data', '/master-data', 'fas fa-database', 49, true);

            Module::seedChild('Bangsa', 'Race', 'races', '/master-data/races', 1, 'Data Utama');
                Module::seedChild('Tambah Bangsa', 'Add Race', 'add-race', '/master-data/races/add', 1, 'Bangsa', false);
                Module::seedChild('Ubahsuai Bangsa', 'Edit Race', 'edit-race', '/master-data/races/{id}/edit', 2, 'Bangsa', false);
                Module::seedChild('Padam Bangsa', 'Delete Race', 'delete-race', null, 3, 'Bangsa', false);

            Module::seedChild('Warganegara', 'Citizenship', 'citizenships', '/master-data/citizenships', 2, 'Data Utama');
                Module::seedChild('Tambah Warganegara', 'Add Citizenship', 'add-citizenship', '/master-data/citizenships/add', 1, 'Warganegara', false);
                Module::seedChild('Ubahsuai Warganegara', 'Edit Citizenship', 'edit-citizenship', '/master-data/citizenships/{id}/edit', 2, 'Warganegara', false);
                Module::seedChild('Padam Warganegara', 'Delete Citizenship', 'delete-citizenship', null, 3, 'Warganegara', false);

            Module::seedChild('Jantina', 'Gender', 'genders', '/master-data/genders', 3, 'Data Utama');
                Module::seedChild('Tambah Jantina', 'Add Gender','add-gender', '/master-data/genders/add', 1, 'Jantina', false);
                Module::seedChild('Ubahsuai Jantina', 'Edit Gender','edit-gender', '/master-data/genders/{id}/edit', 2, 'Jantina', false);
                Module::seedChild('Padam Jantina', 'Delete Gender','delete-gender', null, 3, 'Jantina', false);

            Module::seedChild('Daerah', 'District','districts', '/master-data/districts', 4, 'Data Utama');
                Module::seedChild('Tambah Daerah', 'Add District','add-district', '/master-data/districts/add', 1, 'Daerah', false);
                Module::seedChild('Ubahsuai Daerah', 'Edit District','edit-district', '/master-data/districts/{id}/edit', 2, 'Daerah', false);
                Module::seedChild('Padam Daerah', 'Delete District','delete-district', null, 3, 'Daerah', false);

            Module::seedChild('DUN', 'DUN', 'aduns', '/master-data/aduns', 5, 'Data Utama');
                Module::seedChild('Tambah DUN', 'Add DUN', 'add-adun', '/master-data/aduns/add', 1, 'DUN', false);
                Module::seedChild('Ubahsuai DUN', 'Edit DUN','edit-adun', '/master-data/aduns/{id}/edit', 2, 'DUN', false);
                Module::seedChild('Padam DUN', 'Delete DUN','delete-adun', null, 3, 'DUN', false);

            Module::seedChild('Parlimen', 'Parliament','parliaments', '/master-data/parliaments', 6, 'Data Utama');
                Module::seedChild('Tambah Parlimen', 'Add Parliament','add-parliament', '/master-data/parliaments/add', 1, 'Parlimen', false);
                Module::seedChild('Ubahsuai Parlimen', 'Edit Parliament','edit-parliament', '/master-data/parliaments/{id}/edit', 2, 'Parlimen', false);
                Module::seedChild('Padam Parlimen', 'Delete Parliament','delete-parliament', null, 3, 'Parlimen', false);

>>>>>>> testerebi/pali_MS04&MS05_2
            Module::seedChild('Negeri', 'State','states', '/master-data/states', 7, 'Data Utama');
                Module::seedChild('Tambah Negeri', 'Add State','add-state', '/master-data/states/add', 1, 'Negeri', false);
                Module::seedChild('Ubahsuai Negeri', 'Edit State','edit-state', '/master-data/states/{id}/edit', 2, 'Negeri', false);
                Module::seedChild('Padam Negeri', 'Delete State','delete-state', null, 3, 'Negeri', false); 
            
            Module::seedChild('Konfigurasi Lesen', 'License Configuration','licenses', '/master-data/licenses', 7, 'Data Utama');
<<<<<<< HEAD

            Module::seedChild('Sungai', 'River','rivers', '/master-data/rivers', 10, 'Data Utama');

        // 50 - Modul Pentadbiran
        Module::seed('Pentadbiran', 'Administration', 'administration', '/administration', 'fas fa-cogs', 50, true);
            
            Module::seedChild('Pengumuman', 'Announcement', 'announcement', '/administration/announcement', 1, 'Pentadbiran');
            Module::seedChild('Pekeliling', 'Pekeliling', 'pekeliling', '/administration/pekeliling', 2, 'Pentadbiran');
            Module::seedChild('Peranan', 'Role', 'roles', '/administration/roles', 3, 'Pentadbiran');
                //Module::seedChild('Tambah Peranan', 'Add role', 'create-role', '/administration/roles/create', 1, 'Peranan', false);
                //Module::seedChild('Ubahsuai Peranan', 'Edit Role', 'edit-role', '/administration/roles/{id}/edit', 2, 'Peranan', false);
                //Module::seedChild('Padam Peranan', 'Delete Role', 'delete-role', null, 3, 'Peranan', false);
                
            Module::seedChild('Pengguna', 'User', 'users', '/administration/users', 4, 'Pentadbiran');
                //Module::seedChild('Tambah Pengguna', 'Add User', 'create-user', '/administration/users/create', 1, 'Pengguna', false);
                //Module::seedChild('Ubahsuai Pengguna', 'Edit User', 'edit-user', '/administration/users/{id}/edit', 2, 'Pengguna', false);
                //Module::seedChild('Padam Pengguna', 'Delete User', 'delete-user', null, 3, 'Pengguna', false);
                //Module::seedChild('Eksport Pengguna', 'Export User', 'export-user', null, 4, 'Pengguna', false);
                
            Module::seedChild('Log Audit', 'Audit Logs', 'audit-logs', '/administration/audit-logs', 5, 'Pentadbiran');
                
            Module::seedChild('Caches', 'Caches', 'caches', '/administration/caches', 6, 'Pentadbiran');
=======
>>>>>>> testerebi/pali_MS04&MS05_2

        // 50 - Modul Pentadbiran
        Module::seed('Pentadbiran', 'Administration', 'administration', '/administration', 'fas fa-cogs', 50, true);
            
            Module::seedChild('Pengumuman', 'Announcement', 'announcement', '/administration/announcement', 1, 'Pentadbiran');
            Module::seedChild('Pekeliling', 'Pekeliling', 'pekeliling', '/administration/pekeliling', 2, 'Pentadbiran');
            Module::seedChild('Peranan', 'Role', 'roles', '/administration/roles', 3, 'Pentadbiran');
                Module::seedChild('Tambah Peranan', 'Add role', 'create-role', '/administration/roles/create', 1, 'Peranan', false);
                Module::seedChild('Ubahsuai Peranan', 'Edit Role', 'edit-role', '/administration/roles/{id}/edit', 2, 'Peranan', false);
                Module::seedChild('Padam Peranan', 'Delete Role', 'delete-role', null, 3, 'Peranan', false);
                
            Module::seedChild('Pengguna', 'User', 'users', '/administration/users', 4, 'Pentadbiran');
                Module::seedChild('Tambah Pengguna', 'Add User', 'create-user', '/administration/users/create', 1, 'Pengguna', false);
                Module::seedChild('Ubahsuai Pengguna', 'Edit User', 'edit-user', '/administration/users/{id}/edit', 2, 'Pengguna', false);
                Module::seedChild('Padam Pengguna', 'Delete User', 'delete-user', null, 3, 'Pengguna', false);
                Module::seedChild('Eksport Pengguna', 'Export User', 'export-user', null, 4, 'Pengguna', false);
                
            Module::seedChild('Log Audit', 'Audit Logs', 'audit-logs', '/administration/audit-logs', 5, 'Pentadbiran');
                
            Module::seedChild('Caches', 'Caches', 'caches', '/administration/caches', 6, 'Pentadbiran');

        // SSD STOCK MANAGEMENT MODULE - PP-MS-04
        // Pengurusan Stok SSD (SSD Stock Management) - Workflow for 5 roles: KDP, KCSPT(N), PPN, FA(HQ), PPL
        Module::seed('Pengurusan Stok SSD', 'SSD Stock Management', 'ssd-stock-management', '/ssd-stock-management', 'fas fa-boxes', 56, true);
        
            // Phase 1: Mohon Stok SSD & Kelulusan
            // KDP can request SSD stock
            Module::seedChild('Mohon Stok SSD', 'Request SSD Stock', 'mohon-stok-ssd', '/ssd-stock-management/kdp/mohon-stok', 1, 'Pengurusan Stok SSD');
            
            // KCSPT(N) can provide support/endorsement for SSD stock request
            Module::seedChild('Sokongan Stok SSD', 'SSD Stock Support', 'sokongan-stok-ssd', '/ssd-stock-management/kcstp/sokongan-stok', 2, 'Pengurusan Stok SSD');
            
            // PPL can approve SSD stock request
            Module::seedChild('Kelulusan Stok SSD', 'SSD Stock Approval', 'kelulusan-stok-ssd', '/ssd-stock-management/ppl/kelulusan-stok', 3, 'Pengurusan Stok SSD');
            
            // FA(HQ) can issue SSD stock to PPN
            Module::seedChild('Serahan Stok SSD ke PPN', 'SSD Stock Handover to PPN', 'serahan-stok-ppn', '/ssd-stock-management/fa-hq/serahan-stok-ppn', 4, 'Pengurusan Stok SSD');
            
            // KCSPT(N) can key-in received SSD from FA(HQ)
            Module::seedChild('Terima Stok SSD', 'Receive SSD Stock', 'terima-stok-ssd', '/ssd-stock-management/kcstp/terima-stok', 5, 'Pengurusan Stok SSD');
            
            // KCSPT(N) can key-out to KDP
            Module::seedChild('Serahan Stok ke KDP', 'SSD Stock Handover to KDP', 'serahan-stok-kdp', '/ssd-stock-management/kcstp/serahan-stok-kdp', 6, 'Pengurusan Stok SSD');
            
            // KDP can key-in received SSD
            Module::seedChild('Terima Stok SSD (KDP)', 'Receive SSD Stock (KDP)', 'terima-stok-ssd-kdp', '/ssd-stock-management/kdp/terima-stok', 7, 'Pengurusan Stok SSD');
            
            // KDP can receive SSD stock handover from fishermen
            Module::seedChild('Terima Penyerahan Nelayan', 'Receive Fisherman Handover', 'terima-penyerahan-nelayan', '/ssd-stock-management/kdp/terima-penyerahan', 8, 'Pengurusan Stok SSD');
            
            // KDP can key-in surrendered SSD
            Module::seedChild('Key In Serahan SSD', 'Key In Surrendered SSD', 'key-in-serahan-ssd', '/ssd-stock-management/kdp/key-in-serahan', 9, 'Pengurusan Stok SSD');
            
            // KDP can key-out to KCSPT(N) monthly
            Module::seedChild('Key-Out Bulanan ke KCSPT(N)', 'Monthly Key-Out to KCSPT(N)', 'key-out-bulanan', '/ssd-stock-management/kdp/key-out-bulanan', 10, 'Pengurusan Stok SSD');
            
            // KCSPT(N) can key-in monthly data from KDP
            Module::seedChild('Terima Data Bulanan', 'Receive Monthly Data', 'terima-data-bulanan', '/ssd-stock-management/kcstp/terima-data-bulanan', 11, 'Pengurusan Stok SSD');
            
            // KCSPT(N) can create disposal list
            Module::seedChild('Senarai Pelupusan', 'Disposal List', 'senarai-pelupusan', '/ssd-stock-management/kcstp/senarai-pelupusan', 12, 'Pengurusan Stok SSD');
            
            // KCSPT(N) can key-out disposal
            Module::seedChild('Key-Out Pelupusan', 'Key-Out Disposal', 'key-out-pelupusan', '/ssd-stock-management/kcstp/key-out-pelupusan', 13, 'Pengurusan Stok SSD');
            
            // PPN can confirm SSD disposal
            Module::seedChild('Pengesahan Pelupusan SSD', 'Confirm SSD Disposal', 'pengesahan-pelupusan', '/ssd-stock-management/ppn/pengesahan-pelupusan', 14, 'Pengurusan Stok SSD');

        // STATUS STOK SEMASA MODULE - PP-MS-05
        // Current Stock Status - Workflow for 3 roles: PPL, KCL, PK(SPT)
        Module::seed('Status Stok Semasa', 'Current Stock Status', 'status-stok-semasa', '/status-stok-semasa', 'fas fa-chart-line', 57, true);
        
            // Phase 1: PPL enters KPP decision and uploads approval letter
            Module::seedChild('Key-In Keputusan KPP', 'Key-In KPP Decision', 'key-in-keputusan-kpp', '/status-stok-semasa/ppl/key-in-keputusan', 1, 'Status Stok Semasa');
            
            // Phase 2: KCL reviews KPP recommendation
            Module::seedChild('Semakan Perakuan KPP', 'Review KPP Recommendation', 'semakan-perakuan-kpp', '/status-stok-semasa/kcl/semakan-perakuan', 2, 'Status Stok Semasa');
            
            // Phase 3: PK(SPT) approves KPP decision
            Module::seedChild('Peraku Keputusan KPP', 'Approve KPP Decision', 'peraku-keputusan-kpp', '/status-stok-semasa/pk-spt/peraku-keputusan', 3, 'Status Stok Semasa');

<<<<<<< HEAD
        include __DIR__.'/ModuleSeederByModule/PP_GK_01.php';

        
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing stock modules first (delete children first, then parent)
        \App\Models\Systems\Module::where('name', 'Status Stok')->delete();
        \App\Models\Systems\Module::where('name', 'Pengurusan Stok SSD')->delete();
        \App\Models\Systems\Module::where('name', 'Pengurusan Stok')->delete();
        
        // Clear role-based modules
        \App\Models\Systems\Module::where('name', 'KDP - SSD Management')->delete();
        \App\Models\Systems\Module::where('name', 'KCSPT(N) - SSD Management')->delete();
        \App\Models\Systems\Module::where('name', 'PPN - SSD Management')->delete();
        \App\Models\Systems\Module::where('name', 'FA (HQ) - SSD Management')->delete();
        \App\Models\Systems\Module::where('name', 'PPL - SSD Management')->delete();
        
        // Clear existing Permohonan (Appeals) modules
        \App\Models\Systems\Module::where('name', 'LIKE', 'KPV-%')->delete();
        \App\Models\Systems\Module::where('name', 'Jenis Permohonan')->delete();
        \App\Models\Systems\Module::where('name', 'Senarai Permohonan')->delete();
        \App\Models\Systems\Module::where('name', 'Permohonan')->delete();
        
        // 56 - Modul Pengurusan Stok
        Module::seed('Pengurusan Stok', 'Stock Management', 'stock-management', '/stock-management', 'fas fa-boxes', 56, true);
            Module::seedChild('Status Stok', 'Stock Status', 'status-stock', '/status_stok', 1, 'Pengurusan Stok');
            Module::seedChild('Pengurusan Stok SSD', 'SSD Stock Management', 'ssd-stock-management', '/ssd-stock', 2, 'Pengurusan Stok');
            
        // Role-based SSD Stock Management Modules
        // KDP Role Modules
        Module::seed('KDP - SSD Management', 'KDP SSD Management', 'kdp-ssd-management', '/ssd-stock', 'fas fa-building', 57, true);
            Module::seedChild('Permohonan Stok SSD', 'Apply SSD Stock', 'permohonan-stok-ssd', '/ssd-stock', 1, 'KDP - SSD Management');
            Module::seedChild('Semakan Key In - KDP', 'Key In Review - KDP', 'semakan-key-in-kdp', '/ssd-stock/semakan-key-in-kdp', 2, 'KDP - SSD Management');
            Module::seedChild('Pelupusan SSD - KDP', 'SSD Disposal - KDP', 'pelupusan-ssd-kdp', '/ssd-stock/pelupusan-ssd-kdp', 3, 'KDP - SSD Management');
            
        // KCSPT(N) Role Modules
        Module::seed('KCSPT(N) - SSD Management', 'KCSPT(N) SSD Management', 'kcspt-ssd-management', '/ssd-stock', 'fas fa-warehouse', 58, true);
            Module::seedChild('Semakan Sokongan', 'Support Review', 'semakan-sokongan', '/ssd-stock/semakan-sokongan', 1, 'KCSPT(N) - SSD Management');
            Module::seedChild('Semakan Key In - KCSPT', 'Key In Review - KCSPT', 'semakan-key-in-kcspt', '/ssd-stock/semakan-key-in', 2, 'KCSPT(N) - SSD Management');
            Module::seedChild('Semakan Key Out - KCSPT(N)', 'Key Out Review - KCSPT(N)', 'semakan-key-out-kcspt', '/ssd-stock/semakan-key-out-kcspt', 3, 'KCSPT(N) - SSD Management');
            
        // PPN Role Modules
        Module::seed('PPN - SSD Management', 'PPN SSD Management', 'ppn-ssd-management', '/ssd-stock', 'fas fa-check-circle', 59, true);
            Module::seedChild('Semakan Key Out - PPN', 'Key Out Review - PPN', 'semakan-key-out-ppn', '/ssd-stock/semakan-key-out-ppn', 1, 'PPN - SSD Management');
            
        // FA (HQ) Role Modules
        Module::seed('FA (HQ) - SSD Management', 'FA (HQ) SSD Management', 'fa-hq-ssd-management', '/ssd-stock', 'fas fa-university', 60, true);
            Module::seedChild('Semakan Key Out - FA', 'Key Out Review - FA', 'semakan-key-out-fa', '/ssd-stock/semakan-key-out', 1, 'FA (HQ) - SSD Management');
            
        // PPL Role Modules
        Module::seed('PPL - SSD Management', 'PPL SSD Management', 'ppl-ssd-management', '/ssd-stock', 'fas fa-gavel', 61, true);
            Module::seedChild('Semakan Keputusan', 'Decision Review', 'semakan-keputusan', '/ssd-stock/semakan-keputusan', 1, 'PPL - SSD Management');
        
        // 62 - Modul Permohonan (Appeals)
        Module::seed('Permohonan', 'Appeals', 'appeals', '/appeals', 'fas fa-file-alt', 62, true);
            Module::seedChild('Jenis Permohonan', 'Application Type', 'jenis-permohonan', '/appeals', 1, 'Permohonan');
            Module::seedChild('Senarai Permohonan', 'Application List', 'senarai-permohonan', '/appeals/senarai-permohonan', 2, 'Permohonan');
            
        // KPV-07 - Pinda Syarat
        Module::seed('KPV-07 - Pinda Syarat', 'KPV-07 - Amendment', 'kvp07', '/appeals/kvp07', 'fas fa-edit', 63, true);
            Module::seedChild('Borang Permohonan', 'Application Form', 'kvp07-form', '/appeals/kvp07', 1, 'KPV-07 - Pinda Syarat');
            Module::seedChild('Semakan PPL', 'PPL Review', 'kvp07-ppl-review', '/appeals/kvp07?review=ppl', 2, 'KPV-07 - Pinda Syarat');
            Module::seedChild('Semakan KCL', 'KCL Review', 'kvp07-kcl-review', '/appeals/kvp07?review=kcl', 3, 'KPV-07 - Pinda Syarat');
            Module::seedChild('Semakan PK', 'PK Review', 'kvp07-pk-review', '/appeals/kvp07?review=pk', 4, 'KPV-07 - Pinda Syarat');
            
        // KPV-08 - Lanjutan Tempoh
        Module::seed('KPV-08 - Lanjutan Tempoh', 'KPV-08 - Extension', 'kvp08', '/appeals/kvp08', 'fas fa-clock', 64, true);
            Module::seedChild('Borang Permohonan', 'Application Form', 'kvp08-form', '/appeals/kvp08', 1, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Semakan PPL', 'PPL Review', 'kvp08-ppl-review', '/appeals/kvp08?review=ppl', 2, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Semakan KCL', 'KCL Review', 'kvp08-kcl-review', '/appeals/kvp08?review=kcl', 3, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Semakan PK', 'PK Review', 'kvp08-pk-review', '/appeals/kvp08?review=pk', 4, 'KPV-08 - Lanjutan Tempoh');
            
        // 62 - Jenis Permohonan (Entry Point for Applicants)
        Module::seed('Jenis Permohonan', 'Application Types', 'jenis-permohonan', '/appeals/senarai-permohonan', 'fas fa-th-list', 62, true);
        
        // 63 - KPV-07 Module (Rayuan Pindaan Syarat)
        Module::seed('KPV-07 - Pindaan Syarat', 'KPV-07 Appeals', 'kvp07-module', '/appeals/kvp07', 'fas fa-edit', 63, true);
            Module::seedChild('Buat Permohonan', 'Create Application', 'kvp07-create', '/appeals/create?type=kvp07', 1, 'KPV-07 - Pindaan Syarat');
            Module::seedChild('Senarai Permohonan', 'Application List', 'kvp07-list', '/appeals/kvp07', 2, 'KPV-07 - Pindaan Syarat');
            Module::seedChild('Semakan PPL', 'PPL Review', 'kvp07-ppl-review', '/appeals/kvp07?review=ppl', 3, 'KPV-07 - Pindaan Syarat');
            Module::seedChild('Semakan KCL', 'KCL Review', 'kvp07-kcl-review', '/appeals/kvp07?review=kcl', 4, 'KPV-07 - Pindaan Syarat');
            Module::seedChild('Semakan PK', 'PK Review', 'kvp07-pk-review', '/appeals/kvp07?review=pk', 5, 'KPV-07 - Pindaan Syarat');
            
        // 64 - KPV-08 Module (Lanjutan Tempoh Sah Kelulusan)
        Module::seed('KPV-08 - Lanjutan Tempoh', 'KPV-08 Extension', 'kvp08-module', '/appeals/kvp08', 'fas fa-clock', 64, true);
            Module::seedChild('Buat Permohonan', 'Create Application', 'kvp08-create', '/appeals/create?type=kvp08', 1, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Senarai Permohonan', 'Application List', 'kvp08-list', '/appeals/kvp08', 2, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Semakan PPL', 'PPL Review', 'kvp08-ppl-review', '/appeals/kvp08?review=ppl', 3, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Semakan KCL', 'KCL Review', 'kvp08-kcl-review', '/appeals/kvp08?review=kcl', 4, 'KPV-08 - Lanjutan Tempoh');
            Module::seedChild('Semakan PK', 'PK Review', 'kvp08-pk-review', '/appeals/kvp08?review=pk', 5, 'KPV-08 - Lanjutan Tempoh');
            
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
=======
>>>>>>> testerebi/pali_MS04&MS05_2
    }
}
