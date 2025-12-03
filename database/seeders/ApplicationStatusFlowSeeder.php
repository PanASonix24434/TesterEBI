<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationStatusFlowSeeder extends Seeder
{
    public function run(): void
    {
        $type = 'application_status_flow';

        $rows = [
            // [code, applicant(name), officer(name_ms)]

            ['0', 'TIDAK LENGKAP', 'TINDAK LENGKAP'],
            ['1', 'DIHANTAR', 'DITERIMA'],

            ['2', 'DIPROSES DAERAH', 'SEMAKAN DOKUMEN - DAERAH(FAD)'],
            ['3', 'TIDAK LENGKAP', 'TIDAK LENGKAP - DAERAH(FAD)'],

            ['4', 'DIPROSES DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH(KDP)'],

            ['5', 'DIPROSES DAERAH', 'PEMERIKSAAN VESEL - DAERAH(FAD)'],
            ['6', 'DIPROSES DAERAH', 'KEPUTUSAN - DAERAH(KDP)'],

            ['8', 'TIDAK LENGKAP LPI', 'TIDAK LENGKAP LPI - DAERAH(FAD)'],

            ['9', 'TIDAK LULUS', 'TIDAK LULUS - DAERAH(KDP)'],

            ['10', 'DIPROSES DAERAH', 'RESIT BAYARAN - DAERAH(FAD)'],

            ['11', 'DIPROSES DAERAH', 'SEMAKAN BAYARAN - DAERAH(FAD)'],
            ['12', 'DIPROSES DAERAH', 'TIDAK LENGKAP - DAERAH(FAD)'],

            ['13', 'DIPROSES DAERAH', 'CETAK LESEN - DAERAH(KDP)'],
            ['14', 'DILULUSKAN', 'DILULUSKAN'],

            ['15', 'DIPROSES DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH'],
            ['16', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI'],

            ['17', 'DIPROSES DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH(KDP)'], //KDP +

            ['18', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN - NEGERI(FAN)'],

            ['19', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN TIDAK LENGKAP RAYUAN - NEGERI(FAN)'],
            ['20', 'TIDAK LULUS RAYUAN', 'TIDAK LULUS RAYUAN - NEGERI(FAN)'],

            // APPEND BELOW (PLEASE COMMENT OUT RUNNED ROW)

            ['21', 'DIPROSES DAERAH', 'SERAH LESEN LAMA - DAERAH'],
            
            ['22', 'TIDAK MEMENUHI SYARAT KESIHATAN', 'KESIHATAN TIDAK MEMUASKAN - DAERAH'],

            ['23', 'DIPROSES WILAYAH', 'SEMAKAN ULASAN RAYUAN - WILAYAH'],        //PPW +
            ['24', 'DIPROSES WILAYAH', 'TIDAK LENGKAP RAYUAN - WILAYAH'],            //PPW -

            ['25', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI(FAN)'],           //FAN(N) +
            ['26', 'DIPROSES NEGERI', 'SEMAKAN TIDAK LENGKAP RAYUAN - NEGERI(FAN)'],             //FAN(N) -

            ['27', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI'],           //KCSPT(N) +
            ['28', 'DIPROSES NEGERI', 'SOKONGAN TIDAK LENGKAP RAYUAN - NEGERI'],      //KCSPT(N) -

            ['29', 'DIPROSES WILAYAH', 'SOKONGAN ULASAN RAYUAN - WILAYAH'],        //PPW +
            ['30', 'DIPROSES WILAYAH', 'SOKONGAN TIDAK LENGKAP RAYUAN - WILAYAH'],    //PPW -

            ['31', 'DIPROSES DAERAH', 'SOKONGAN ULASAN - DAERAH'], //KDP -
            ['32', 'DIPROSES DAERAH', 'SOKONGAN TIDAK LENGKAP - DAERAH'], //KDP -

            ['33', 'DIPROSES WILAYAH', 'KEPUTUSAN - WILAYAH'], //PPW
            ['34', 'DIPROSES WILAYAH', 'KEPUTUSAN TIDAK LENGKAP - WILAYAH'], //PPW 

            ['35', 'DIPROSES NEGERI', 'SEMAKAN ULASAN - NEGERI'],           //FAN(N) +
            ['36', 'DIPROSES NEGERI', 'SEMAKAN TIDAK LENGKAP - NEGERI'],    //FAN(N) -

            ['37', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI'],           //KCSPT(N) +
            ['38', 'DIPROSES NEGERI', 'SOKONGAN TIDAK LENGKAP - NEGERI'],      //KCSPT(N) -

            ['39', 'DIPROSES NEGERI', 'KEPUTUSAN - NEGERI'], //PPN/JPLS
            ['40', 'DIPROSES NEGERI', 'KEPUTUSAN TIDAK LENGKAP - NEGERI'], //PPN/JPLS 

            ['41', 'DIPROSES WILAYAH', 'SEMAKAN ULASAN - WILAYAH'], //PPW
            ['42', 'DIPROSES WILAYAH', 'SEMAKAN TIDAK LENGKAP - WILAYAH'], //PPW 

            ['43', 'DIPROSES NEGERI', 'KEPUTUSAN - NEGERI(PPN)'], //PPN 
            ['44', 'DIPROSES NEGERI', 'KEPUTUSAN TIDAK LENGKAP - NEGERI(PPN)'], //PPN 

            ['45', 'DIPROSES NEGERI', 'SEMAKAN ULASAN - NEGERI(PPT)'], //PPT 
            ['46', 'DIPROSES NEGERI', 'SEMAKAN ULASAN TIDAK LENGKAP - NEGERI(PPT)'], //PPT 

            ['47', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI(KCT)'],           //KCT(N) +
            ['48', 'DIPROSES NEGERI', 'SOKONGAN TIDAK LENGKAP - NEGERI(KCT)'],      //KCT(N) -

            ['49', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI(PKSPT)'],           //PKSPT(N) +
            ['50', 'DIPROSES NEGERI', 'SOKONGAN TIDAK LENGKAP - NEGERI(PKSPT)'],      //PKSPT(N) -

            ['51', 'DIPROSES NEGERI', 'KEPUTUSAN - NEGERI(KPP)'], //KPP 
            ['52', 'DIPROSES NEGERI', 'KEPUTUSAN TIDAK LENGKAP - NEGERI(KPP)'], //KPP 

            ['53', 'MUAT NAIK LAPORAN SHIP SURVEYOR', 'MENUNGGU LAPORAN SHIP SURVEYOR'], //PEMOHON

            ['54', 'DIPROSES DAERAH', 'SEMAKAN ULASAN - DAERAH(FAD)'], //FAD 
            ['55', 'DIPROSES DAERAH', 'SEMAKAN ULASAN TIDAK LENGKAP - DAERAH(FAD)'], //FAD 

            ['56', 'DIPROSES DAERAH', 'PENGESAHAN - DAERAH(PKEJ)'], //PKEJ 
            ['57', 'DIPROSES DAERAH', 'PENGESAHAN TIDAK LENGKAP - DAERAH(PKEJ)'], //PKEJ 

            ['58', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI(PPL)'], //PPL 
            ['59', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN TIDAK LENGKAP NEGERI - NEGERI(PPL)'], //PPL 

            ['60', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI(PPT)'], //PPT 
            ['61', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN TIDAK LENGKAP NEGERI - NEGERI(PPT)'], //PPT 

            ['62', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI(KCT)'],           //KCT(N) +
            ['63', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN  TIDAK LENGKAP - NEGERI(KCT)'],      //KCT(N) -

            ['64', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI(PPN)'],           //PPN +
            ['65', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(PPN)'],      //PPN -

            ['66', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI(PKSPT)'],           //PKSPT +
            ['67', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(PKSPT)'],      //PKSPT -

            ['68', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN - NEGERI(KPP)'], //KPP 
            ['69', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN TIDAK LENGKAP - NEGERI(KPP)'], //KPP 

            ['70', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI(KCSPTN)'],           //KCSPT(N) +
            ['71', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(KCSPTN)'],      //KCSPT(N) -

            ['72', 'DIPROSES DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH(KDP)'],           //KDP +
            ['73', 'DIPROSES DAERAH', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - DAERAH(KDP)'],      //KDP -

            ['74', 'DIPROSES DAERAH', 'SEMAKAN ULASAN RAYUAN- DAERAH(FAD)'],           //FAD +
            ['75', 'DIPROSES DAERAH', 'SEMAKAN ULASAN RAYUAN TIDAK LENGKAP - DAERAH(FAD)'],      //FAD -

            ['77', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(FAN)'],    //FAN(N) -

            ['78', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN - NEGERI(PPN/JPLS)'], //PPN/JPLS
            ['79', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN TIDAK LENGKAP - NEGERI(PPN/JPLS)'], //PPN/JPLS 

            ['80', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI(KCL)'], //KCL
            ['81', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(KCL)'], //KCL

            ['82', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN - NEGERI(PKSPT)'],           //PKSPT +
            ['83', 'DIPROSES NEGERI', 'KEPUTUSAN RAYUAN TIDAK LENGKAP - NEGERI(PKSPT)'],      //PKSPT -

            ['84', 'DIPROSES NEGERI', 'SEMAKAN ULASAN ATF - NEGERI(PPT/KCT)'],           //PPT/KCT 

            ['85', 'DIPROSES NEGERI', 'KEPUTUSAN ATF - NEGERI(KPP)'], //KPP 
            ['86', 'DIPROSES NEGERI', 'KEPUTUSAN ATF TIDAK LENGKAP - NEGERI(KPP)'], //KPP 

            ['87', 'DIPROSES NEGERI', 'CETAK SURAT KELULUSAN DAN SIJIL ATF - NEGERI(PPT)'], //FAT 

            ['88', 'PERAKUAN ATF ', 'PERAKUAN ATF'], //PEMOHON

            ['89', 'DIPROSES NEGERI', 'RESIT BAYARAN ATF - NEGERI(FAT)'], //FAT 

            ['90', 'DIPROSES DAERAH', 'PEMERIKSAAN VESEL - DAERAH(KDP + PKEJ)'], //KDP + PKEJ

            ['91', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI(PPN/JPLS)'], //PPN/JPLS
            ['92', 'DIPROSES NEGERI', 'SOKONGAN ULASAN TIDAK LENGKAP - NEGERI(PPN/JPLS)'], //PPN/JPLS 

            ['93', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI(PPN)'], //PPN
            ['94', 'DIPROSES NEGERI', 'SOKONGAN ULASAN TIDAK LENGKAP - NEGERI(PPN)'], //PPN

            ['95', 'DIPROSES NEGERI', 'SEMAKAN ULASAN - NEGERI(PPL/PPLD)'], //PPL/PPLD
            ['96', 'DIPROSES NEGERI', 'SEMAKAN ULASAN TIDAK LENGKAP - NEGERI(PPL/PPLD)'], //PPL/PPLD

            ['97', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI(KCL/KCLD)'], //KCL/KCLD
            ['98', 'DIPROSES NEGERI', 'SOKONGAN ULASAN TIDAK LENGKAP - NEGERI(KCL/KCLD)'], //KCL/KCLD

            ['99', 'DIPROSES NEGERI', 'KEPUTUSAN - NEGERI(PKSPT)'], //PKSPT 
            ['100', 'DIPROSES NEGERI', 'KEPUTUSAN TIDAK LENGKAP - NEGERI(PKSPT)'], //PKSPT 

            ['101', 'DIPROSES NEGERI', 'SOKONGAN ULASAN ATF - NEGERI(PKSPT)'],           //PKSPT(N) +
            ['102', 'DIPROSES NEGERI', 'SOKONGAN ULASAN ATF TIDAK LENGKAP - NEGERI(PKSPT)'],      //PKSPT(N) -

            ['103', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN- NEGERI(PPL/PPLD)'], //PPL/PPLD
            ['104', 'DIPROSES NEGERI', 'SEMAKAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(PPL/PPLD)'], //PPL/PPLD

            ['105', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI(PPN/JPLS)'], //PPN/JPLS
            ['106', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(PPN/JPLS)'], //PPN/JPLS 

            ['108', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN- NEGERI(KCL/KCLD)'], //KCL/KCLD
            ['109', 'DIPROSES NEGERI', 'SOKONGAN ULASAN RAYUAN TIDAK LENGKAP - NEGERI(KCL/KCLD)'], //KCL/KCLD

            ['110', 'DIPROSES DAERAH', 'RAYUAN TIDAK LENGKAP - DAERAH'], //KCL/KCLD

            ['111', 'DIPROSES NEGERI', 'SEMAKAN ULASAN - NEGERI(KCT)'],           //KCT(N) +
            ['112', 'DIPROSES NEGERI', 'SEMAKAN TIDAK LENGKAP - NEGERI(KCT)'],      //KCT(N) -

            ['113', 'DIPROSES NEGERI', 'PENGESAHAN ULASAN LAPORAN SHIP SURVEYOR - NEGERI(PKEJ)'], //PKEJ 
            ['114', 'DIPROSES NEGERI', 'PENGESAHAN ULASAN LAPORAN SHIP SURVEYOR TIDAK LENGKAP - NEGERI(PKEJ)'], //PKEJ 

            ['115', 'DIPROSES NEGERI', 'SEMAKAN ULASAN - NEGERI(PPT)'], //PPT 2
            ['116', 'DIPROSES NEGERI', 'SEMAKAN ULASAN TIDAK LENGKAP - NEGERI(PPT)'], //PPT  2

            ['117', 'DIPROSES NEGERI', 'KEPUTUSAN SLP - NEGERI(KCT)'], //KCT
            ['118', 'DIPROSES NEGERI', 'KEPUTUSAN SLP TIDAK LENGKAP - NEGERI(KCT)'], //KCT  

            ['119', 'DIPROSES NEGERI', 'KEPUTUSAN SLP DOMESTIK - NEGERI(KCT)'], //KCT
            ['120', 'DIPROSES NEGERI', 'KEPUTUSAN SLP DOMESTIK TIDAK LENGKAP - NEGERI(KCT)'], //KCT  

            ['121', 'BORANG AKTIVITI', 'BORANG AKTIVITI'],

            ['122', 'DIPROSES NEGERI', 'SEMAKAN ULASAN AKTIVITI - NEGERI(PPT)'], //PPT 

            ['123', 'TARIKH PEMERIKSAAN 100%', 'TARIKH PEMERIKSAAN 100%'],

            ['124', 'DIPROSES NEGERI', 'SAH/PINDA TARIKH PEMERIKSAAN 100% - NEGERI(PKEJ)'], //PKEJ

            ['125', 'DIPROSES NEGERI', 'LAPORAN PEMERIKSAAN LAYAK LAYAR  & HOB'], //PKEJ

            ['126', 'DIPROSES NEGERI', 'LAPORAN PEMATUHAN'], //KCBION

            ['127', 'DIPROSES NEGERI', 'TIDAK PATUH LAPORAN PEMATUHAN'], // KCBION

            ['128', 'PEMERIKSAAN HOB', 'PEMERIKSAAN HOB - NEGERI(KCBION)'], // KCBION

            ['129', 'PEMERIKSAAN VESEL', 'LAPORAN PEMERIKSAAN LAYAK LAYAR & HOB'], // KCBION

            ['130', 'PEMERIKSAAN VESEL', 'LAPORAN PEMERIKSAAN LAYAK LAYAR & HOB - (PKJE)'], // OPEN

            ['131', 'PEMERIKSAAN VESEL', 'LAPORAN PEMERIKSAAN LAYAK LAYAR & HOB - (KCBION)'], // OPEN

            ['133', 'MUAT NAIK DOKUMEN', 'LAPORAN PEMERIKSAAN LAYAK LAYAR & HOB'], // OPEN

            ['134', 'DIPROSES NEGERI', 'SEMAKAN DOKUMEN & ULASAN - NEGERI(PPT)'], //PPT 2
            ['135', 'DIPROSES NEGERI', 'SEMAKAN DOKUMEN & ULASAN TIDAK LENGKAP - NEGERI(PPT)'], //PPT  2

            ['136', 'DIPROSES NEGERI', 'SOKONGAN ULASAN - NEGERI(PKSPT)'],           //PKSPT(N) + 2
            ['137', 'DIPROSES NEGERI', 'SOKONGAN TIDAK LENGKAP - NEGERI(PKSPT)'],      //PKSPT(N) - 2

            ['138', 'DIPROSES NEGERI', 'KEPUTUSAN - NEGERI(KPP)'], //KPP  2
            ['139', 'DIPROSES NEGERI', 'KEPUTUSAN TIDAK LENGKAP - NEGERI(KPP)'], //KPP  2

            ['140', 'PENERIMAAN NO. VESEL', 'PENYERAHAN NO. VESEL'], //KPP  2
            ['141', 'DIPROSES NEGERI', 'NO. VESEL DITOLAK'], //KPP  2

            ['147', 'CADANG TARIKH PEMERIKSAAN PENDAFTARAN', 'MENUNGGU CADANGAN TARIKH PEMERIKSAAN PENDAFTARAN'],

            ['148', 'MENUNGGU KEPUTUSAN PERMOHONAN  TUKAR NO. PENDAFTARAN', 'MENUNGGU KEPUTUSAN PERMOHONAN  TUKAR NO. PENDAFTARAN'],

            ['149', 'DIPROSES NEGERI', 'SEMAKAN ULASAN - NEGERI(KDP)'], //KDP
            ['150', 'DIPROSES NEGERI', 'SEMAKAN ULASAN TIDAK LENGKAP - NEGERI(KDP)'], //KDP

            ['151', 'DIPROSES NEGERI', 'SEMAKAN ULASAN PENGESAHAN PENDAFTARAN - NEGERI(PPN)'], //PPN
            ['152', 'DIPROSES NEGERI', 'SEMAKAN ULASAN PENGESAHAN PENDAFTARAN TIDAK LENGKAP - NEGERI(PPN)'], //PPN

            ['151', 'DIPROSES NEGERI', 'SEMAKAN ULASAN PENGESAHAN PENDAFTARAN - NEGERI(PPN)'], //PPN
            ['152', 'DIPROSES NEGERI', 'SEMAKAN ULASAN PENGESAHAN PENDAFTARAN TIDAK LENGKAP - NEGERI(PPN)'], //PPN;

        ];

        foreach ($rows as [$code, $applicant, $officer]) {
            // normalize
            $code = (string) ((int) trim($code));
            $applicant = trim($applicant);
            $officer = trim($officer);

            // 1) Block if the same type+code already exists
            $codeExists = DB::table('code_masters')
                ->where('type', $type)
                ->where('code', $code)
                ->first();

            if ($codeExists) {
                $this->command->warn(
                    "⛔ Skipped (CODE exists): type='{$type}' code='{$code}' " .
                    "[name='{$codeExists->name}' | name_ms='{$codeExists->name_ms}']"
                );
                continue;
            }

            // 2) Block if the same (name, name_ms) combo already exists for this type
            $comboExists = DB::table('code_masters')
                ->where('type', $type)
                ->where('name', $applicant)
                ->where('name_ms', $officer)
                ->first();

            if ($comboExists) {
                $this->command->warn(
                    "⚠️  Skipped (COMBO exists): name='{$applicant}' | name_ms='{$officer}' " .
                    "[existing code={$comboExists->code}]"
                );
                continue;
            }

            // 3) Safe insert
            DB::table('code_masters')->insert([
                'id' => Str::uuid()->toString(), // remove if your id is auto-increment
                'type' => $type,
                'code' => $code,
                'name' => $applicant,
                'name_ms' => $officer,
                'order' => (int) $code,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info("✅ Inserted: {$code} - {$applicant} / {$officer}");
        }
    }
}