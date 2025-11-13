<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Systems\Module as Module;

class ModuleSeederNazran extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //KPV 01 dan KPV 02
            Module::seed('Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut', 'Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut', 'kpv0102', '/kpv0102', 'fas fa-id-badge', 60, true);
             Module::seedChild('Permohonan', 'Permohonan', 'permohonanLesenVesel', '/kpv0102/permohonanLesenVesel', 1, 'Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut');
             Module::seedChild('Semakan', 'Semakan', 'permohonanLesenVesel/internal', '/kpv0102/permohonanLesenVesel/internal', 2, 'Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut');
             Module::seedChild('Bakul Temuduga', 'Bakul Temuduga', 'bakul-temuduga', '/kpv0102/bakul-temuduga', 3, 'Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut');
             Module::seedChild('Pengesahan Temuduga', 'Pengesahan Temuduga', 'permohonanLesenVesel/internal/list/interview', '/kpv0102/permohonanLesenVesel/internal/list/interview', 4, 'Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2/C3/Vesel Angkut');
    }
}
