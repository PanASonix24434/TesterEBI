<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Systems\Module;

class VesselLicenseTerminationSeeder extends Seeder
{
    public function run()
    {
        // Parent module (menu sisi)
        Module::seed(
            'Penamatan Lesen Vesel',                 // name (BM)
            'Vessel License Termination',            // name_eng
            'vessel-license-termination',            // slug
            '/vessel-license-termination',           // url
            'fas fa-user-slash',                     // icon (boleh tukar)
            16,                                      // order (letak lepas cancellation = 15)
            true                                     // is_active
        );

        // Sub-modules (minimum, simple)
        if (!Module::where('name', 'Senarai Penamatan')->first()) {
            Module::seedChild(
                'Senarai Penamatan',
                'Termination List',
                'vessel-license-termination.index',
                '/vessel-license-termination/index',
                1,
                'Penamatan Lesen Vesel'
            );
        }

        // if (!Module::where('name', 'Mohon Penamatan')->first()) {
        //     Module::seedChild(
        //         'Mohon Penamatan',
        //         'Apply Termination',
        //         'vessel-license-termination.create',
        //         '/vessel-license-termination/create',
        //         2,
        //         'Penamatan Lesen Vesel'
        //     );
        // }

        // // (Opsyenal) Kalau kau nak butang tindakan satu skrin generik
        // if (!Module::where('name', 'Semakan')->first()) {
        //     Module::seedChild(
        //         'Semakan',
        //         'Review',
        //         'vessel-license-termination.review',
        //         '/vessel-license-termination/review',
        //         3,
        //         'Penamatan Lesen Vesel'
        //     );
        // }

        // Assign module → roles (simple; bagi akses asas)
        $roleModulePermissions = [
            'Pemohon'   => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Mohon Penamatan'],
            'FA (D)'    => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'KDP'       => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'], // kalau nanti tukar ke KDP
            'PPW'       => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'PPT'       => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'FA (N)'    => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'KCSPT(N)'  => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'PPN'       => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'PPT'       => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'KCT'       => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'PK(SPT)'   => ['Penamatan Lesen Vesel', 'Senarai Penamatan', 'Semakan'],
            'BKOPP'     => ['Penamatan Lesen Vesel', 'Senarai Penamatan'], // view saja
        ];

        foreach ($roleModulePermissions as $roleName => $moduleNames) {
            $role = \App\Models\Authorization\Role::where('name', $roleName)->first();
            if (!$role) continue;

            foreach ($moduleNames as $moduleName) {
                $module = Module::where('name', $moduleName)->first();
                if (!$module) continue;

                $exists = DB::table('role_module')
                    ->where('role_id', $role->id)
                    ->where('module_id', $module->id)
                    ->exists();

                if (!$exists) {
                    DB::table('role_module')->insert([
                        'role_id'   => $role->id,
                        'module_id' => $module->id,
                    ]);
                }
            }
        }

        $this->command?->info('Vessel License Termination module seeded successfully!');
    }
}
