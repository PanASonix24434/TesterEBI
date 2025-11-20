<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Systems\Module;
use App\Models\User;

class PermohonanTukarZonModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::getAdminUser();

        if (!$admin) {
            $this->command?->warn('Admin user not found. Skipping Permohonan Tukar Zon module seeding.');
            return;
        }

        // Ensure parent module exists
        Module::seed(
            'PERIKANAN MARIN',
            'Marine Fisheries',
            'perikanan-marin',
            '/pelesenan2/perikanan-marin',
            'bi bi-water',
            10,
            true
        );

        $parent = Module::where('name', 'PERIKANAN MARIN')->first();

        if (!$parent) {
            $this->command?->warn('Failed to create or retrieve PERIKANAN MARIN module.');
            return;
        }

        if (!Module::where('name', 'Permohonan Tukar Zon')->exists()) {
            Module::seedChild(
                'Permohonan Tukar Zon',
                'Zone Change Application',
                'permohonan-tukar-zon',
                '/tukar-zon/permohonan',
                1,
                'PERIKANAN MARIN'
            );
        }

        $child = Module::where('name', 'Permohonan Tukar Zon')->first();

        if (!$child) {
            $this->command?->warn('Failed to create or retrieve Permohonan Tukar Zon module.');
            return;
        }

        $userIds = User::pluck('id')->filter()->all();

        if (empty($userIds)) {
            $this->command?->warn('No users found to assign Permohonan Tukar Zon module.');
            return;
        }

        $parent->users()->syncWithoutDetaching($userIds);
        $child->users()->syncWithoutDetaching($userIds);
    }
}

