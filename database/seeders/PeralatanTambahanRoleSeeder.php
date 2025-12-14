<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeralatanTambahanRoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'FAD', 'display_name' => 'FA(D)'],
            ['name' => 'KDP', 'display_name' => 'KDP'],
            ['name' => 'FAN', 'display_name' => 'FA(N)'],
            ['name' => 'KCSPTN', 'display_name' => 'KCSPT(N)'],
            ['name' => 'PPN', 'display_name' => 'PPN'],
        ];
        
        foreach ($roles as $role) {
            $existing = DB::table('roles')->where('name', $role['name'])->first();
            
            if (!$existing) {
                DB::table('roles')->insert([
                    'id' => Str::uuid(),
                    'name' => $role['name'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
        
        echo "Roles created successfully!\n";
    }
}