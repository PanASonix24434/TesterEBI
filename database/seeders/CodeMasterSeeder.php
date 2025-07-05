<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CodeMaster as CodeMaster;

class CodeMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		
		// race
        CodeMaster::seed('race', null, 'MELAYU', 'MELAYU', 1);
        CodeMaster::seed('race', null, 'CINA', 'CINA', 2);
        CodeMaster::seed('race', null, 'INDIA', 'INDIA', 3);
        CodeMaster::seed('race', null, 'LAIN-LAIN', 'LAIN-LAIN', 4);

        // citizen
        CodeMaster::seed('citizenship', null, 'WARGANEGARA', 'WARGANEGARA', 1);
        CodeMaster::seed('citizenship', null, 'BUKAN WARGANEGARA', 'BUKAN WARGANEGARA', 2);

        // gender
        CodeMaster::seed('gender', null, 'LELAKI', 'LELAKI', 1);
        CodeMaster::seed('gender', null, 'PEREMPUAN', 'PEREMPUAN', 2);

        // month
        CodeMaster::seed('month','Jan', 'JANUARI', 'JANUARI', 1);
        CodeMaster::seed('month','Feb', 'FEBRUARI', 'FEBRUARI', 2);
        CodeMaster::seed('month','Mac', 'MAC', 'MAC', 3);
        CodeMaster::seed('month','Apr', 'APRIL', 'APRIL', 4);
        CodeMaster::seed('month','Mei', 'MEI', 'MEI', 5);
        CodeMaster::seed('month','Jun', 'JUN', 'JUN', 6);
        CodeMaster::seed('month','Jul', 'JULAI', 'JULAI', 7);
        CodeMaster::seed('month','Ogs', 'OGOS', 'OGOS', 8);
        CodeMaster::seed('month','Sep', 'SEPTEMBER', 'SEPTEMBER', 9);
        CodeMaster::seed('month','Okt', 'OKTOBER', 'OKTOBER', 10);
        CodeMaster::seed('month','Nov', 'NOVEMBER', 'NOVEMBER', 11);
        CodeMaster::seed('month','Dis', 'DISEMBER', 'DISEMBER', 12);

        // Jenis Daftar Pengguna
        CodeMaster::seed('user_type', 1, 'PEMOHON LESEN VESEL (NELAYAN LAUT)', 'PEMOHON LESEN VESEL (NELAYAN LAUT)', 1);
        CodeMaster::seed('user_type', 2, 'PEMOHON LESEN VESEL (NELAYAN DARAT)', 'PEMOHON LESEN VESEL (NELAYAN DARAT)', 2);
        CodeMaster::seed('user_type', 3, 'PENGUSAHA SKL', 'PENGUSAHA SKL', 3);
        CodeMaster::seed('user_type', 4, 'PENTADBIR HARTA/PEWARIS', 'PENTADBIR HARTA/PEWARIS', 4);
        CodeMaster::seed('user_type', 5, 'PENGURUS VESEL', 'PENGURUS VESEL', 5);

        //Status perkahwinan
        CodeMaster::seed('marital_status', 1, 'BUJANG', 'BUJANG', 1);
        CodeMaster::seed('marital_status', 2, 'BERKAHWIN', 'BERKAHWIN', 2);
        CodeMaster::seed('marital_status', 3, 'CERAI', 'CERAI', 3);
        CodeMaster::seed('marital_status', 4, 'KEMATIAN PASANGAN', 'KEMATIAN PASANGAN', 4);
        
        //Agama
        CodeMaster::seed('religion', 1, 'ISLAM', 'ISLAM', 1);
        CodeMaster::seed('religion', 2, 'KRISTIAN', 'KRISTIAN', 2);
        CodeMaster::seed('religion', 3, 'HINDU', 'HINDU', 3);
        CodeMaster::seed('religion', 4, 'BUDHHA', 'BUDHHA', 4);
        CodeMaster::seed('religion', 5, 'LAIN-LAIN', 'LAIN-LAIN', 5);

        // Status Pelantikan Watikah
        CodeMaster::seed('watikah_status', 1, 'DIHANTAR', 'DIHANTAR', 1);
        CodeMaster::seed('watikah_status', 2, 'DITOLAK', 'DITOLAK', 2);
        CodeMaster::seed('watikah_status', 3, 'DILULUS', 'DILULUS', 3);

        // ===================  KRU - ASYRAF =================
        // Kru - Jawatan
        CodeMaster::seed('kru_jawatan', 1, 'PEMILIK VESEL', 'PEMILIK VESEL', 1);
        CodeMaster::seed('kru_jawatan', 2, 'KRU', 'KRU', 2);

        CodeMaster::seed('app_kru_status', 1, 'DISIMPAN', 'DISIMPAN', 1);
        CodeMaster::seed('app_kru_status', 2, 'DIHANTAR', 'DIHANTAR', 2);

        // =================  END KRU - ASYRAF ===============

    }
}