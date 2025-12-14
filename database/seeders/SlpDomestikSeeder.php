<?php

namespace Database\Seeders;

use App\Models\CodeMaster;
use App\Models\Role;
use App\Models\Systems\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SlpDomestikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resolve created_by user id (username '111111111111') to avoid FK failures
        $creator = DB::table('users')->where('username', '111111111111')->first();
        $createdBy = $creator ? $creator->id : DB::table('users')->value('id');

        // 1. Seed CodeMaster entries for SLP application types
        CodeMaster::seed('slp_application_type', 'PP-SLP-01-A', 'Pendaftaran / Melesen', 'Pendaftaran / Melesen', 1);
        CodeMaster::seed('slp_application_type', 'PP-SLP-01-B', 'Ganti Kulit', 'Ganti Kulit', 2);
        CodeMaster::seed('slp_application_type', 'PP-SLP-01-C', 'Ubah Suai', 'Ubah Suai', 3);
        CodeMaster::seed('slp_application_type', 'PP-SLP-01-D', 'Penyelengaraan', 'Penyelengaraan', 4);
        CodeMaster::seed('slp_application_type', 'PP-SLP-01-E', 'Pemasangan Kelengkapan Kapal', 'Pemasangan Kelengkapan Kapal', 5);

        // 2. Create PARENT MENU - SLP Domestik
        $slpDomestikParent = Module::create([
            'id' => Str::uuid(),
            'parent_id' => null,
            'name' => 'SLP Domestik',
            'name_eng' => 'Domestic Sailing Permit',
            'slug' => 'slp-domestik',
            'url' => '#',
            'icon' => 'fas fa-ship',
            'order' => 100,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 1,
            'created_by' => $createdBy,
            'created_at' => now(),
        ]);

        // 3. Create CHILD MENU - Permohonan (for PEMOHON roles)
        $slpPermohonan = Module::create([
            'id' => Str::uuid(),
            'parent_id' => $slpDomestikParent->id,
            'name' => 'Permohonan',
            'name_eng' => 'Application',
            'slug' => 'permohonan-slp-domestik',
            'url' => '/slp-domestik/permohonan',
            'icon' => 'fas fa-arrow-circle-right',
            'order' => 1,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 0,
            'created_by' => $createdBy,
            'created_at' => now(),
        ]);

        // 4. Create CHILD MENU - Semakan (for PEGAWAI roles)
        $slpSemakan = Module::create([
            'id' => Str::uuid(),
            'parent_id' => $slpDomestikParent->id,
            'name' => 'Semakan',
            'name_eng' => 'Review',
            'slug' => 'slp-domestik-semak',
            'url' => '/slp-domestik/pegawai',
            'icon' => 'fas fa-list-check',
            'order' => 2,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 0,
            'created_by' => $createdBy,
            'created_at' => now(),
        ]);

        // 5. Get all required roles
        $pemohonRoles = Role::whereIn('name', [
            'PEMOHON',
            'PEMOHON KERANG-KERANGAN',
            'PEMOHON LESEN VESEL (NELAYAN DARAT)',
            'PEMOHON LESEN VESEL (NELAYAN LAUT)',
        ])->get();

        $pegawaiRoles = Role::whereIn('name', [
            'FAD(D)',
            'KDP',
            'PENGARAH PERIKANAN NEGERI',
            'PPN',
            'PEMBANTU PERIKANAN NEGERI',
            'PEMBANTU PERIKANAN NEGERI JOHOR',
            'PEMBANTU PERIKANAN NEGERI KEDAH',
            'PEMBANTU PERIKANAN NEGERI KELANTAN',
            'PEMBANTU PERIKANAN NEGERI MELAKA',
            'PEMBANTU PERIKANAN NEGERI PAHANG',
            'PENGARAH PERIKANAN NEGERI (PPN) KELANTAN',
            'PENGARAH PERIKANAN NEGERI JOHOR',
            'PENGARAH PERIKANAN NEGERI KEDAH',
            'PENGARAH PERIKANAN NEGERI KELANTAN',
            'PENGARAH PERIKANAN NEGERI MELAKA',
            'PENGARAH PERIKANAN NEGERI PAHANG',
            'PPL',
            'PPLD',
            'PPT',
            'KCL',
            'KCLD',
            'KCT',
            'PK(SPT)',
            'KCSPT(N)',
            'KCSPT NEGERI PAHANG',
        ])->get();

        // 6. Assign Parent Module (SLP Domestik) to ALL roles (pemohon + pegawai)
        $allSlpRoles = $pemohonRoles->merge($pegawaiRoles);
        foreach ($allSlpRoles as $role) {
            DB::table('role_module')->insert([
                'role_id' => $role->id,
                'module_id' => $slpDomestikParent->id,
            ]);
        }

        // 7. Assign "Permohonan" submenu to PEMOHON roles only
        foreach ($pemohonRoles as $role) {
            DB::table('role_module')->insert([
                'role_id' => $role->id,
                'module_id' => $slpPermohonan->id,
            ]);
        }

        // 8. Assign "Semakan" submenu to PEGAWAI roles only
        foreach ($pegawaiRoles as $role) {
            DB::table('role_module')->insert([
                'role_id' => $role->id,
                'module_id' => $slpSemakan->id,
            ]);
        }

        $this->command->info('SLP Domestik modules and permissions seeded successfully!');
    }
}
