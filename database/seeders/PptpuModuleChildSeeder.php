<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PptpuModuleChildSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('modules')->insert([
            [
                'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c19',
                'parent_id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
                'name' => 'Serah SSD Lama',
                'name_eng' => 'Return Old SSD',
                'slug' => 'ssd_lama',
                'url' => '/pptpu/serahan_ssd_lama',
                'icon' => 'fas fa-archive',
                'order' => 9,
                'is_active' => 1,
                'is_menu' => 1,
                'is_parent_menu' => 1,
                'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
                'created_at' => '2025-07-16 10:24:53',
            ],
            [
                'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c29',
                'parent_id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
                'name' => 'Maklumat Pembayaran',
                'name_eng' => 'Payment Information',
                'slug' => 'payment',
                'url' => '/pptpu/pembayaran_pptpu',
                'icon' => 'fas fa-archive',
                'order' => 10,
                'is_active' => 1,
                'is_menu' => 1,
                'is_parent_menu' => 1,
                'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
                'created_at' => '2025-07-16 10:24:53',
            ],
            [
                'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c53',
                'parent_id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
                'name' => 'Senarai Permohonan PPTPU',
                'name_eng' => 'Application List',
                'slug' => 'fad_list',
                'url' => '/pptpu/senarai_semak_permohonan',
                'icon' => 'fas fa-archive',
                'order' => 6,
                'is_active' => 1,
                'is_menu' => 1,
                'is_parent_menu' => 1,
                'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
                'created_at' => '2025-07-16 10:24:53',
            ],
            [
                'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c89',
                'parent_id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
                'name' => 'Semakan Permohonan',
                'name_eng' => 'Application Review',
                'slug' => 'semakan',
                'url' => '/pptpu/semakan',
                'icon' => 'fas fa-archive',
                'order' => 3,
                'is_active' => 1,
                'is_menu' => 1,
                'is_parent_menu' => 1,
                'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
                'created_at' => '2025-07-16 10:24:53',
            ],
            [
                'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c95',
                'parent_id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
                'name' => 'Senarai Permohonan',
                'name_eng' => 'Application List',
                'slug' => 'list',
                'url' => '/pptpu/senarai',
                'icon' => 'fas fa-archive',
                'order' => 2,
                'is_active' => 1,
                'is_menu' => 1,
                'is_parent_menu' => 1,
                'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
                'created_at' => '2025-07-16 10:24:53',
            ],
            [
                'id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c99',
                'parent_id' => '106d96b8-261d-406f-92a1-1aa2f7eb1c78',
                'name' => 'Borang Permohonan',
                'name_eng' => 'Application Form',
                'slug' => 'form',
                'url' => '/pptpu/borang',
                'icon' => 'fas fa-archive',
                'order' => 1,
                'is_active' => 1,
                'is_menu' => 1,
                'is_parent_menu' => 1,
                'created_by' => '76d565e7-1d8f-4ff5-b970-06311386c8aa',
                'created_at' => '2025-07-16 10:24:53',
            ],
        ]);
    }
}
