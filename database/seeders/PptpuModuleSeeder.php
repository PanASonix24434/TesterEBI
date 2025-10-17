<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PptpuModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('modules')->insert([
            'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
            'parent_id' => null,
            'name' => 'Permohonan Tukar Peralatan Menangkap Ikan Utama',
            'name_eng' => 'Change Fishing Equipment',
            'slug' => 'pptpu',
            'url' => '/pptpu',
            'icon' => 'fas fa-archive',
            'order' => 5,
            'is_active' => 1,
            'is_menu' => 1,
            'is_parent_menu' => 1,
            'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
            'created_at' => '2025-07-16 10:24:53',
        ]);
    }
}
