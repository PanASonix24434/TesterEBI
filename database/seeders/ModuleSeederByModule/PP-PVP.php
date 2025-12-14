<?php

use App\Models\Systems\Module as Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Module Seeder PP-PVP-01
|--------------------------------------------------------------------------
 */
// Module::seed('PP-PVP-01', 'PP-PVP-01', 'PP-PVP-01', '/PP-PVP-01', 'fa fa-person', 2001, true);
// Module::seedChild('PERMOHONAN',        'PERMOHONAN',                'pemohon',   '/PP-PVP-01/pemohon', 1, 'PP-PVP-01');
// Module::seedChild('SEMAKAN (FAD)',     'SEMAKAN (FAD)',      'fad',       '/PP-PVP-01/fad',         2, 'PP-PVP-01');
// Module::seedChild('SEMAKAN (KDP)',     'SEMAKAN (KDP)', 'kdp',       '/PP-PVP-01/kdp',         3, 'PP-PVP-01');
// Module::seedChild('SEMAKAN (PPW)',     'SEMAKAN (PPW)',      'ppw',       '/PP-PVP-01/ppw',          4, 'PP-PVP-01');
// Module::seedChild('SEMAKAN (FAN)',     'SEMAKAN (FAN)',     'fan',       '/PP-PVP-01/fan',        5, 'PP-PVP-01');
// Module::seedChild('SEMAKAN (KCSPTN)',  'SEMAKAN (KCSPTN)',              'kcsptn',    '/PP-PVP-01/kcsptn',        6, 'PP-PVP-01');
// Module::seedChild('SEMAKAN (PPN/JPLS)','SEMAKAN (PPN/JPLS)',            'ppnjpls',  '/PP-PVP-01/ppnjpls',      7, 'PP-PVP-01');

/*
|--------------------------------------------------------------------------
| Module Seeder PP-PVP-02
|--------------------------------------------------------------------------
*/
// Module::seed('PP-PVP-02', 'PP-PVP-02', 'PP-PVP-02', '/PP-PVP-02', 'fa fa-person', 2010, true);
// Module::seedChild('PERMOHONAN', 'PEMROHONAN', 'PEMOHON', '/PP-PVP-02/PEMOHON', 1, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (FAD)', 'SEMAKAN (FAD)', 'FAD', '/PP-PVP-02/FAD', 2, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (KDP)', 'SEMAKAN (KDP)', 'KDP', '/PP-PVP-02/KDP', 3, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PPW)', 'SEMAKAN (PPW)', 'PPW', '/PP-PVP-02/PPW', 4, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (FAN)', 'SEMAKAN (FAN)', 'FAN', '/PP-PVP-02/FAN', 5, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PPNJPLS)', 'SEMAKAN (PPNJPLS)', 'PPNJPLS', '/PP-PVP-02/PPNJPLS', 6, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (KCSPTN)', 'SEMAKAN (KCSPTN)', 'KCSPTN', '/PP-PVP-02/KCSPTN', 7, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PPN)', 'SEMAKAN (PPN)', 'PPN', '/PP-PVP-02/PPN', 8, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PPT)', 'SEMAKAN (PPT)', 'PPT', '/PP-PVP-02/PPT', 9, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (KCT)', 'SEMAKAN (KCT)', 'KCT', '/PP-PVP-02/KCT', 10, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PKSPT)', 'SEMAKAN (PKSPT)', 'PKSPT', '/PP-PVP-02/PKSPT', 11, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (KPP)', 'SEMAKAN (KPP)', 'KPP', '/PP-PVP-02/KPP', 12, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PKEJ)', 'SEMAKAN (PKEJ)', 'PKEJ', '/PP-PVP-02/PKEJ', 13, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (PPL)', 'SEMAKAN (PPL)', 'PPL', '/PP-PVP-02/PPL', 13, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (KCL)', 'SEMAKAN (KCL)', 'KCL', '/PP-PVP-02/KCL', 15, 'PP-PVP-02');
// Module::seedChild('SEMAKAN (FAT)', 'SEMAKAN (FAT)', 'FAT', '/PP-PVP-02/FAT', 14, 'PP-PVP-02');

/*
|--------------------------------------------------------------------------
| Module Seeder PP-PVP-03
|--------------------------------------------------------------------------
*/
// Module::seed('PP-PVP-03', 'PP-PVP-03', 'PP-PVP-03', '/PP-PVP-03', 'fa fa-person', 2011, true);
// Module::seedChild('PERMOHONAN', 'PEMROHONAN', 'PEMOHON', '/PP-PVP-03/PEMOHON', 1, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (FAD)', 'SEMAKAN (FAD)', 'FAD', '/PP-PVP-03/FAD', 2, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (KDP)', 'SEMAKAN (KDP)', 'KDP', '/PP-PVP-03/KDP', 3, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PPW)', 'SEMAKAN (PPW)', 'PPW', '/PP-PVP-03/PPW', 4, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (FAN)', 'SEMAKAN (FAN)', 'FAN', '/PP-PVP-03/FAN', 5, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (KCSPTN)', 'SEMAKAN (KCSPTN)', 'KCSPTN', '/PP-PVP-03/KCSPTN', 6, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PPN)', 'SEMAKAN (PPN)', 'PPN', '/PP-PVP-03/PPN', 7, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (JPLS)', 'SEMAKAN (JPLS)', 'JPLS', '/PP-PVP-03/JPLS', 9, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PPT)', 'SEMAKAN (PPT)', 'PPT', '/PP-PVP-03/PPT', 9, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PPL)', 'SEMAKAN (PPL)', 'PPL', '/PP-PVP-03/PPL', 10, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PPLD)', 'SEMAKAN (PPLD)', 'PPLD', '/PP-PVP-03/PPLD', 11, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (FAT)', 'SEMAKAN (FAT)', 'FAT', '/PP-PVP-03/FAT', 12, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (KCL)', 'SEMAKAN (KCL)', 'KCL', '/PP-PVP-03/KCL', 13, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (KCLD)', 'SEMAKAN (KCLD)', 'KCLD', '/PP-PVP-03/KCLD', 14, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (KCT)', 'SEMAKAN (KCT)', 'KCT', '/PP-PVP-03/KCT', 15, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PKSPT)', 'SEMAKAN (PKSPT)', 'PKSPT', '/PP-PVP-03/PKSPT', 16, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (KPP)', 'SEMAKAN (KPP)', 'KPP', '/PP-PVP-03/KPP', 17, 'PP-PVP-03');
// Module::seedChild('SEMAKAN (PKEJ)', 'SEMAKAN (PKEJ)', 'PKEJ', '/PP-PVP-03/PKEJ', 18, 'PP-PVP-03');


