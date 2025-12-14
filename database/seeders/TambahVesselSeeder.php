<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class TambahVesselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
   
        DB::table('vessels')->insert([
            [
                'id'                   => (string) Str::uuid(),
                'user_id'              => '4ee4f240-e316-4b87-9609-5dd97b3b1f35', // John Shamsuddin
                'no_pendaftaran'       => 'KD1234',
                'negeri'               => 'Selangor',
                'daerah'               => 'Petaling',
                'pangkalan'            => 'Port Klang', 
                'zon'                  => null,
                'kategori_vessel'      => '-',
                'vessel_no'            => '-',
                'created_at' => now(),
                'updated_at' => now(),
            ],
           
        ]);
    }


    
}
