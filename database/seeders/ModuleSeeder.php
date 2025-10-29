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

            Module::seedChild('Negeri', 'State','states', '/master-data/states', 7, 'Data Utama');
                Module::seedChild('Tambah Negeri', 'Add State','add-state', '/master-data/states/add', 1, 'Negeri', false);
                Module::seedChild('Ubahsuai Negeri', 'Edit State','edit-state', '/master-data/states/{id}/edit', 2, 'Negeri', false);
                Module::seedChild('Padam Negeri', 'Delete State','delete-state', null, 3, 'Negeri', false); 
            
            Module::seedChild('Konfigurasi Lesen', 'License Configuration','licenses', '/master-data/licenses', 7, 'Data Utama');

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

    }
}
