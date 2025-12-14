<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vessel;

class UpdateVesselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vessel = [
            ['no_pendaftaran' => 'KRK 101','negeri' => 'Selangor', 'daerah' => 'Petaling', 'pangkalan' => 'Port Klang', 'kategori_vessel' => 'Darat', 'zon' => 'A'],
            ['no_pendaftaran' => 'KDH104','negeri' => 'Selangor', 'daerah' => 'Petaling', 'pangkalan' => 'Port Klang', 'kategori_vessel' => 'Laut', 'zon' => 'C'],
          
           
        ];

        foreach ($vessel as $data) {
            Vessel::where('no_pendaftaran', $data['no_pendaftaran'])->update([
                'negeri' => $data['negeri'],
                'daerah' => $data['daerah'],
                'pangkalan' => $data['pangkalan'],
                'kategori_vessel' => $data['kategori_vessel'],
                'zon' => $data['zon'],
            ]);
        }
    }
}
