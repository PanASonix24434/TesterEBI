<?php

namespace Database\Seeders;

use App\Models\Systems\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VesselChangeRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        // Module::seed(name: 'Vessel', 'Vessel', 'vessel', '/vessel', 'fas fa-ship', 4, true);
        Module::seed('Permohonan Tukar No. Vesel', 'Vessel Change Request', 'vessel-change-request', '/vessel/vessel-change-request', 'fas fa-ship', 16, true);
        Module::seed('Tambah No. Vesel', 'Add Vessel', 'predefined-vessels', '/vessel/predefined-vessels', 'fas fa-ship', 16, true);

             // Assign module permissions to roles
                $roleModulePermissions = [
                    'Pemohon' => [
                        'Permohonan Tukar No. Vesel',
                    ],
                    'PPL' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'PPN' => [
                        'Tambah No. Vesel'                        
                    ],
                    'PPPLD' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'PPT' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'KCL' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'KCLD' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'KCT' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'PK(SPT)' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'FA (D)' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                    'KDP' => [
                        'Permohonan Tukar No. Vesel'
                    ],
                ];
        
                foreach ($roleModulePermissions as $roleName => $moduleNames) {
                    $role = \App\Models\Authorization\Role::where('name', $roleName)->first();
                    
                    if ($role) {
                        foreach ($moduleNames as $moduleName) {
                            $module = Module::where('name', $moduleName)->first();
                            
                            if ($module) {
                                // Check if role-module relationship already exists
                                $existingRelation = \DB::table('role_module')
                                    ->where('role_id', $role->id)
                                    ->where('module_id', $module->id)
                                    ->exists();
                                
                                if (!$existingRelation) {
                                    \DB::table('role_module')->insert([
                                        'role_id' => $role->id,
                                        'module_id' => $module->id
                                    ]);
                                }
                            }
                        }
                    }
                }
        
                $this->command->info('Vessel Change Request module seeded successfully!');
    }
}
