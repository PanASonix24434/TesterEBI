<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Systems\Module;
use Illuminate\Support\Str;
use App\Models\CodeMaster;
use App\Models\Authorization\Role;
use Illuminate\Support\Facades\DB;

class SlpLuarNegaraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a valid user ID for created_by field
        $validUserId = \App\Models\User::first()->id ?? null;

        // 1. PARENT MENU - SLP Luar Negara
        $slpLuarNegaraParent = Module::create([
            'id' => Str::uuid(),
            'parent_id' => null,
            'name' => 'SLP Luar Negara',
            'name_eng' => 'Foreign Sailing Permit',
            'slug' => 'slp-luar-negara',
            'url' => '#',
            'icon' => 'fas fa-globe',
            'order' => 101,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 1,
            'created_by' => $validUserId,
            'created_at' => now(),
        ]);

        // 2. CHILD MENU - Permohonan (for PEMOHON roles)
        $slpPermohonan = Module::create([
            'id' => Str::uuid(),
            'parent_id' => $slpLuarNegaraParent->id,
            'name' => 'Permohonan',
            'name_eng' => 'Application',
            'slug' => 'permohonan-slp-luar-negara',
            'url' => '/slp-luar-negara/permohonan',
            'icon' => 'fas fa-arrow-circle-right',
            'order' => 1,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 0,
            'created_by' => $validUserId,
            'created_at' => now(),
        ]);

        // 3. CHILD MENU - Semakan (for PEGAWAI roles)
        $slpSemakan = Module::create([
            'id' => Str::uuid(),
            'parent_id' => $slpLuarNegaraParent->id,
            'name' => 'Semakan',
            'name_eng' => 'Review',
            'slug' => 'slp-luar-negara-semak',
            'url' => '/slp-luar-negara/pegawai',
            'icon' => 'fas fa-list-check',
            'order' => 2,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 0,
            'created_by' => $validUserId,
            'created_at' => now(),
        ]);

        // 4. Get all required roles
        $pemohonRoles = Role::whereIn('name', [
            'PEMOHON',
            'PEMOHON KERANG-KERANGAN',
            'PEMOHON LESEN VESEL (NELAYAN DARAT)',
            'PEMOHON LESEN VESEL (NELAYAN LAUT)',
        ])->get();

        // PEGAWAI roles for SLP Luar Negara workflow
        $pegawaiRoles = Role::whereIn('name', [
            'PPLD',
            'PPT',
            'KCLD',
            'KCT',
            'PK(SPT)',
            'FAD(D)',
            'FA(D)',
            'KDP',
        ])->get();

        // 5. Assign Parent Module (SLP Luar Negara) to ALL roles (pemohon + pegawai)
        $allSlpRoles = $pemohonRoles->merge($pegawaiRoles);
        foreach ($allSlpRoles as $role) {
            DB::table('role_module')->insert([
                'role_id' => $role->id,
                'module_id' => $slpLuarNegaraParent->id,
            ]);
        }

        // 6. Assign "Permohonan" submenu to PEMOHON roles only
        foreach ($pemohonRoles as $role) {
            DB::table('role_module')->insert([
                'role_id' => $role->id,
                'module_id' => $slpPermohonan->id,
            ]);
        }

        // 7. Assign "Semakan" submenu to PEGAWAI roles only
        foreach ($pegawaiRoles as $role) {
            DB::table('role_module')->insert([
                'role_id' => $role->id,
                'module_id' => $slpSemakan->id,
            ]);
        }

        $this->command->info('SLP Luar Negara modules and permissions seeded successfully!');
    }
}
