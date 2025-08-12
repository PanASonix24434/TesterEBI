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

        // // Bahasa Melayu & English
        // // 1 - Modul Dashboard
        // Module::seed('Dashboard', 'Dashboard', 'dashboard', '/dashboard', 'fas fa-tachometer-alt', 1);

        // // 2 - Modul Profil
        // Module::seed('Profil', 'Profile', 'profile', '/profile', 'fas fa-user', 2, true);
		// 	Module::seedChild('Pengguna', 'User', 'user', '/profile/user', 1, 'Profil');
        //     Module::seedChild('Kakitangan', 'Staff', 'staff', '/profile/staff', 2, 'Profil');
        //     Module::seedChild('Senarai Kakitangan', 'Staff List', 'stafflist', '/profile/stafflist', 3, 'Profil');
        //     //Ajim
        //     Module::seedChild('Pengurus Vesel', 'Vessel Manager', 'vesselmanager', '/profile/vesselmanager', 4, 'Profil');
        //     Module::seedChild('Pentadbir Harta / Pewaris', 'Inheritance Administrator / Heir', 'inheritance-administrator', '/profile/inheritance-administrator', 5, 'Profil');

        // // 3 - Pengesahan Profil - Ajim
        // Module::seed('Pengesahan Profil', 'Profile Verification', 'profile-verification', '/profile-verification', 'fas fa-user-check', 3, true);
        //     Module::seedChild('Pengurus Vesel', 'Vessel Manager', 'verification-vesselmanager', '/profile-verification/vesselmanager', 1, 'Pengesahan Profil');
        //     Module::seedChild('Pentadbir Harta / Pewaris', 'Inheritance Administrator / Heir', 'verification-inheritance-administrator', '/profile-verification/inheritance-administrator', 2, 'Pengesahan Profil');

        // // 3 - Modul Watikah Pelantikan
        // Module::seed('Watikah Pelantikan', 'User Appointment', 'appointment', '/appointment', 'fas fa-edit', 3, true);
		// 	Module::seedChild('Kelulusan Watikah', 'Appointment Approval', 'approval', '/appointment/approval', 1, 'Watikah Pelantikan');
        //     Module::seedChild('Carian Watikah', 'Appointment List', 'search', '/appointment/search', 2, 'Watikah Pelantikan');

        // // 4 - Modul Permohonan
        // Module::seed('Permohonan', 'Application', 'application', '/application', 'fas fa-edit', 4, true);
		// 	Module::seedChild('Borang Permohonan', 'Application Form', 'form', '/application/form', 1, 'Permohonan');
        //     Module::seedChild('Senarai Permohonan', 'Application List', 'formlist', '/application/formlist', 2, 'Permohonan');

        // // 46 - Modul Hebahan
        // Module::seed('Hebahan', 'Hebahan', 'hebahan', '/hebahan', 'fas fa-paper-plane', 46, true);
        //     Module::seedChild('Kemasukan Hebahan', 'Kemasukan Hebahan', 'hebahanlist', '/hebahan/hebahanlist', 1, 'Hebahan');
        //     Module::seedChild('Kelulusan Hebahan', 'Kelulusan Hebahan', 'hebahanapprovelist', '/hebahan/hebahanapprovelist', 2, 'Hebahan');

        // // 47 - Modul Aduan
        // Module::seed('Aduan', 'Complaint', 'complaint2', '/complaint2', 'fas fa-exclamation-triangle', 47, true);
        //     Module::seedChild('Senarai Aduan', 'Complaint List', 'complaintlist', '/complaint2/complaintlist', 1, 'Aduan');

        // // 48 - Modul Pelaporan
        // Module::seed('Pelaporan', 'Report', 'report', '/report', 'fas fa-database', 48, true);	
        //     Module::seedChild('Senarai Laporan', 'Report List', 'report-list', '/report/report-list', 1, 'Pelaporan');

        // // 49 - Modul Data Utama
        // Module::seed('Data Utama', 'Master Data', 'master-data', '/master-data', 'fas fa-database', 49, true);

        //     Module::seedChild('Bangsa', 'Race', 'races', '/master-data/races', 1, 'Data Utama');
        //         Module::seedChild('Tambah Bangsa', 'Add Race', 'add-race', '/master-data/races/add', 1, 'Bangsa', false);
        //         Module::seedChild('Ubahsuai Bangsa', 'Edit Race', 'edit-race', '/master-data/races/{id}/edit', 2, 'Bangsa', false);
        //         Module::seedChild('Padam Bangsa', 'Delete Race', 'delete-race', null, 3, 'Bangsa', false);

        //     Module::seedChild('Warganegara', 'Citizenship', 'citizenships', '/master-data/citizenships', 2, 'Data Utama');
        //         Module::seedChild('Tambah Warganegara', 'Add Citizenship', 'add-citizenship', '/master-data/citizenships/add', 1, 'Warganegara', false);
        //         Module::seedChild('Ubahsuai Warganegara', 'Edit Citizenship', 'edit-citizenship', '/master-data/citizenships/{id}/edit', 2, 'Warganegara', false);
        //         Module::seedChild('Padam Warganegara', 'Delete Citizenship', 'delete-citizenship', null, 3, 'Warganegara', false);

        //     Module::seedChild('Jantina', 'Gender', 'genders', '/master-data/genders', 3, 'Data Utama');
        //         Module::seedChild('Tambah Jantina', 'Add Gender','add-gender', '/master-data/genders/add', 1, 'Jantina', false);
        //         Module::seedChild('Ubahsuai Jantina', 'Edit Gender','edit-gender', '/master-data/genders/{id}/edit', 2, 'Jantina', false);
        //         Module::seedChild('Padam Jantina', 'Delete Gender','delete-gender', null, 3, 'Jantina', false);

        //     Module::seedChild('Daerah', 'District','districts', '/master-data/districts', 4, 'Data Utama');
        //         Module::seedChild('Tambah Daerah', 'Add District','add-district', '/master-data/districts/add', 1, 'Daerah', false);
        //         Module::seedChild('Ubahsuai Daerah', 'Edit District','edit-district', '/master-data/districts/{id}/edit', 2, 'Daerah', false);
        //         Module::seedChild('Padam Daerah', 'Delete District','delete-district', null, 3, 'Daerah', false);

        //     Module::seedChild('DUN', 'DUN', 'aduns', '/master-data/aduns', 5, 'Data Utama');
        //         Module::seedChild('Tambah DUN', 'Add DUN', 'add-adun', '/master-data/aduns/add', 1, 'DUN', false);
        //         Module::seedChild('Ubahsuai DUN', 'Edit DUN','edit-adun', '/master-data/aduns/{id}/edit', 2, 'DUN', false);
        //         Module::seedChild('Padam DUN', 'Delete DUN','delete-adun', null, 3, 'DUN', false);

        //     Module::seedChild('Parlimen', 'Parliament','parliaments', '/master-data/parliaments', 6, 'Data Utama');
        //         Module::seedChild('Tambah Parlimen', 'Add Parliament','add-parliament', '/master-data/parliaments/add', 1, 'Parlimen', false);
        //         Module::seedChild('Ubahsuai Parlimen', 'Edit Parliament','edit-parliament', '/master-data/parliaments/{id}/edit', 2, 'Parlimen', false);
        //         Module::seedChild('Padam Parlimen', 'Delete Parliament','delete-parliament', null, 3, 'Parlimen', false);

        //     Module::seedChild('Negeri', 'State','states', '/master-data/states', 7, 'Data Utama');
        //         Module::seedChild('Tambah Negeri', 'Add State','add-state', '/master-data/states/add', 1, 'Negeri', false);
        //         Module::seedChild('Ubahsuai Negeri', 'Edit State','edit-state', '/master-data/states/{id}/edit', 2, 'Negeri', false);
        //         Module::seedChild('Padam Negeri', 'Delete State','delete-state', null, 3, 'Negeri', false); 
            
        //     Module::seedChild('Konfigurasi Lesen', 'License Configuration','licenses', '/master-data/licenses', 7, 'Data Utama');

        //     Module::seedChild('Sungai', 'River','rivers', '/master-data/rivers', 10, 'Data Utama');

        // // 50 - Modul Pentadbiran
        // Module::seed('Pentadbiran', 'Administration', 'administration', '/administration', 'fas fa-cogs', 50, true);
            
        //     Module::seedChild('Pengumuman', 'Announcement', 'announcement', '/administration/announcement', 1, 'Pentadbiran');
        //     Module::seedChild('Pekeliling', 'Pekeliling', 'pekeliling', '/administration/pekeliling', 2, 'Pentadbiran');
        //     Module::seedChild('Peranan', 'Role', 'roles', '/administration/roles', 3, 'Pentadbiran');
        //         //Module::seedChild('Tambah Peranan', 'Add role', 'create-role', '/administration/roles/create', 1, 'Peranan', false);
        //         //Module::seedChild('Ubahsuai Peranan', 'Edit Role', 'edit-role', '/administration/roles/{id}/edit', 2, 'Peranan', false);
        //         //Module::seedChild('Padam Peranan', 'Delete Role', 'delete-role', null, 3, 'Peranan', false);
                
        //     Module::seedChild('Pengguna', 'User', 'users', '/administration/users', 4, 'Pentadbiran');
        //         //Module::seedChild('Tambah Pengguna', 'Add User', 'create-user', '/administration/users/create', 1, 'Pengguna', false);
        //         //Module::seedChild('Ubahsuai Pengguna', 'Edit User', 'edit-user', '/administration/users/{id}/edit', 2, 'Pengguna', false);
        //         //Module::seedChild('Padam Pengguna', 'Delete User', 'delete-user', null, 3, 'Pengguna', false);
        //         //Module::seedChild('Eksport Pengguna', 'Export User', 'export-user', null, 4, 'Pengguna', false);
                
        //     Module::seedChild('Log Audit', 'Audit Logs', 'audit-logs', '/administration/audit-logs', 5, 'Pentadbiran');
                
        //     Module::seedChild('Caches', 'Caches', 'caches', '/administration/caches', 6, 'Pentadbiran');

        // // 51 - Modul Sampan
        // Module::seed('Permohonan Sampan', 'Sampan Application', 'sampan-application', '/sampan-application', 'fas fa-ship', 51, true);
        
        //  //   //Dev 
        //  //     Module::seedChild('(DEV) Senarai Permohonan', 'Application List', 'application-list', '/sampan-application/test/application-list', 1, 'Permohonan Sampan');

        //     // Pemohon
        //     Module::seedChild('Permohonan Pendaftaran Baru', 'New Registration Application', 'new-registration-application', '/sampan-application/new-application', 2, 'Permohonan Sampan');
        //     Module::seedChild('Senarai Permohonan', 'Application List', 'application-list', '/sampan-application/applications_list', 3, 'Permohonan Sampan');

        //     // FAD
        //     Module::seedChild('Semakan Dokumen', 'Review Comment', 'review-comment-list', '/sampan-application/review_comment_list', 4, 'Permohonan Sampan');
        //     Module::seedChild('Tetapkan Tarikh LPI', 'LPI Date Set', 'lpi-date-list', '/sampan-application/lpi_date_list', 5, 'Permohonan Sampan');
        //     Module::seedChild('Resit Bayaran', 'Payment Receipt No', 'payment-receipt-no-list', '/sampan-application/payment_receipt_no_list', 11, 'Permohonan Sampan');

        //     // FAD or KDP
        //     Module::seedChild('Pengesahan Tarikh LPI', 'LPI Date Verification List', 'lpi_date_verification_list', '/sampan-application/lpi_date_verification_list', 6, 'Permohonan Sampan');
        //     Module::seedChild('Borang LPI', 'LPI Form ', 'lpi-form-list', '/sampan-application/lpi_form_list', 7, 'Permohonan Sampan');

        //     // KDP
        //     Module::seedChild('Semakan Sokongan', 'Review Support', 'review-support-list', '/sampan-application/review_support_list', 8, 'Permohonan Sampan');
        //     Module::seedChild('Serahan SSD', 'SSD Number ', 'ssd-number-list', '/sampan-application/ssd_number_list', 10, 'Permohonan Sampan');
        //     Module::seedChild('Pengesahan Bayaran', 'Payment Verification', 'payment-verification-list', '/sampan-application/payment_verification_list', 12, 'Permohonan Sampan');
        //     Module::seedChild('Cetakan Kad', 'Card Print ', 'card-print-list', '/sampan-application/card_print_list', 13, 'Permohonan Sampan');

        //     // PPN
        //     Module::seedChild('Surat Keputusan', 'Decision Letter', 'decision-letter-list', '/sampan-application/decision_letter_list', 9, 'Permohonan Sampan');

        // // PPL 
        // Module::seedChild('(PPL) Semakan Sokongan', 'Review Support (PPL)', 'ppl-review-support-list', '/sampan-application/ppl_review_support_list', 14, 'Permohonan Sampan');

        // // KCL 
        // Module::seedChild('(KCL) Semakan Sokongan', 'Review Support (KCL)', 'kcl-review-support-list', '/sampan-application/kcl_review_support_list', 15, 'Permohonan Sampan');

        // // PKSPT
        // Module::seedChild('(PK (SPT)) Surat Keputusan', 'Decision letter (PK (SPT))', 'pkspt-decision-letter-list', '/sampan-application/pkspt_decision_letter_list', 16, 'Permohonan Sampan');

        // PPN, for appeal
        Module::seedChild('(PPN) Semakan Sokongan', 'Review Support (PPN)', 'ppn-review-support-list', '/sampan-application/ppn_review_support_list', 17, 'Permohonan Sampan');


            

            


    }
}