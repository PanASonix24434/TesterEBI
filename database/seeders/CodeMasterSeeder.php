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

    // ===================  ND-PPD-01 LANDING - IRFAN  ===============

    // ===================  ESH-04 LUCUT HAK - IRFAN  =================
    // CodeMaster::seed('confiscation_reason', null, 'SIJIL KEMATIAN', 'SIJIL KEMATIAN', 1);
    // CodeMaster::seed('confiscation_reason', null, 'SURAT KELUAR INDUSTRI', 'SURAT KELUAR INDUSTRI', 2);
    // CodeMaster::seed('confiscation_reason', null, 'SURAT PERINTAH MAHKAMAH', 'SURAT PERINTAH MAHKAMAH', 3);
    // CodeMaster::seed('confiscation_reason', null, 'SURAT TARIK DIRI', 'SURAT TARIK DIRI', 4);
    // CodeMaster::seed('confiscation_reason', null, 'SURAT HOSPITAL', 'SURAT HOSPITAL', 5);
    // CodeMaster::seed('confiscation_reason', null, 'TIADA PENDARATAN 2 BULAN BERTURUT-TURUT', 'TIADA PENDARATAN 2 BULAN BERTURUT-TURUT', 6);
    // ===================  ESH-04 LUCUT HAK - IRFAN  ===============

    //    Faris   ===============================================================

    // // Jenis Fisherman
    // CodeMaster::seed('fisherman_type', 1, 'TULEN (Berlesen)', 'PURE (Licensed)', 1);
    // CodeMaster::seed('fisherman_type', 2, 'TULEN (Tidak Berlesen)', 'PURE (Un-Licensed)', 1);
    // CodeMaster::seed('fisherman_type', 3, 'SAMBILAN (Berlesen)', 'PART-TIME (Licensed)', 2);
    // CodeMaster::seed('fisherman_type', 4, 'SAMBILAN (Tidak Berlesen)', 'PART-TIME (Un-Licensed)', 2);

    // JENAMA ENJIN VESEL
    // CodeMaster::seed('engine_brand', null, 'CUMMINS', 'CUMMINS', 1);
    // CodeMaster::seed('engine_brand', null, 'NISSAN', 'NISSAN', 2);
    // CodeMaster::seed('engine_brand', null, 'HINO', 'HINO', 3);
    // CodeMaster::seed('engine_brand', null, 'MITSUBISHI', 'MITSUBISHI', 4);
    // CodeMaster::seed('engine_brand', null, 'WEICHAI', 'WEICHAI', 5);
    // CodeMaster::seed('engine_brand', null, 'YANMAR', 'YANMAR', 6);

    // JENIS PERMOHONAN
    // CodeMaster::seed('application_type', 'PP-PVP-01', ' PEMBAHARUAN LESEN VESEL & PERALATAN SAMPAN', ' PEMBAHARUAN LESEN VESEL & PERALATAN SAMPAN', 50);

    // CodeMaster::seed('application_type', 'PP-PVP-02-A', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON A', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON A', 51);
    // CodeMaster::seed('application_type', 'PP-PVP-02-B', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON B', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON B', 52);
    // CodeMaster::seed('application_type', 'PP-PVP-02-C', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON C/C2/MPPI/SKL', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON C/C2/MPPI/SKL', 53);
    // CodeMaster::seed('application_type', 'PP-PVP-02-D', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON C3', ' PEMBAHARUAN LESEN VESEL & PERALATAN ZON C3', 54);
    // CodeMaster::seed('application_type', 'PP-PVP-02', ' PEMBAHARUAN LESEN VESEL & PERALATAN', ' PEMBAHARUAN LESEN VESEL & PERALATAN', 55);

    // CodeMaster::seed('application_type', 'PP-PVP-03', 'PEMBAHARUAN LESEN VESEL & PERALATAN LEBIH 1 TAHUN', 'PEMBAHARUAN LESEN VESEL & PERALATAN LEBIH 1 TAHUN', 56);
    // CodeMaster::seed('application_type', 'PP-PVP-03-A', 'PEMBAHARUAN LESEN VESEL & PERALATAN LEBIH 1 TAHUN KECUALI ZON C3', 'PEMBAHARUAN LESEN VESEL & PERALATAN LEBIH 1 TAHUN KECUALI ZON C3', 57);
    // CodeMaster::seed('application_type', 'PP-PVP-03-B', 'PEMBAHARUAN LESEN VESEL & PERALATAN LEBIH 1 TAHUN ZON C3', 'PEMBAHARUAN LESEN VESEL & PERALATAN LEBIH 1 TAHUN ZON C3', 58);

    // CodeMaster::seed('application_type', 'PP-PPV-02', 'PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN C3/VESEL ANGKUT C3', 'PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN C3/VESEL ANGKUT C3', 59);
    // CodeMaster::seed('application_type', 'PP-PPV-02-C', 'PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN C3/VESEL ANGKUT C3 - TERPAKAI DALAM NEGARA', 'PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN C3/VESEL ANGKUT C3 - TERPAKAI DALAM NEGARA', 60);
    // CodeMaster::seed('application_type', 'PP-PPV-02-D', 'PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN C3/VESEL ANGKUT C3 - TERPAKAI LUAR NEGARA', 'PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN C3/VESEL ANGKUT C3 - TERPAKAI LUAR NEGARA', 61);


    // 1
    // CodeMaster::seed('application_status', '101', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 101);
    // CodeMaster::seed('application_status', '101-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 102);
    // CodeMaster::seed('application_status', '102', 'CADANG TARIKH PEMERIKSAAN VESEL - DAERAH', 'CADANG TARIKH PEMERIKSAAN VESEL - DAERAH', 103);
    // CodeMaster::seed('application_status', '103', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 104);
    // CodeMaster::seed('application_status', '104', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 105);
    // CodeMaster::seed('application_status', '105', 'SOKONGAN ULASAN - DAERAH', 'SOKONGAN ULASAN - DAERAH', 106);
    // CodeMaster::seed('application_status', '105-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 107);
    // CodeMaster::seed('application_status', '106', 'SEMAKAN ULASAN - NEGERI', 'SEMAKAN ULASAN - NEGERI', 108);
    // CodeMaster::seed('application_status', '106-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 109);
    // CodeMaster::seed('application_status', '107', 'SOKONGAN ULASAN - NEGERI', 'SOKONGAN ULASAN - NEGERI', 110);
    // CodeMaster::seed('application_status', '107-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 111);
    // CodeMaster::seed('application_status', '108', 'KEPUTUSAN - NEGERI', 'KEPUTUSAN - NEGERI', 112);
    // CodeMaster::seed('application_status', '108-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 113);
    // CodeMaster::seed('application_status', '108-2', 'TIDAK LULUS - NEGERI', 'TIDAK LULUS - NEGERI', 114);
    // CodeMaster::seed('application_status', '109', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 115);
    // CodeMaster::seed('application_status', '110', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 116);
    // CodeMaster::seed('application_status', '110-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 117);
    // CodeMaster::seed('application_status', '111', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 118);
    // CodeMaster::seed('application_status', '112', 'DILULUSKAN', 'DILULUSKAN', 119);
    // CodeMaster::seed('application_status', '113', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 120);
    // CodeMaster::seed('application_status', '113-1', 'TIDAK LENGKAP RAYUAN - DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH', 121);
    // CodeMaster::seed('application_status', '114', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 122);
    // CodeMaster::seed('application_status', '114-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 123);
    // CodeMaster::seed('application_status', '115', 'SOKONGAN ULASAN RAYUAN - NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI', 124);
    // CodeMaster::seed('application_status', '115-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 125);
    // CodeMaster::seed('application_status', '116', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 126);
    // CodeMaster::seed('application_status', '116-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 127);
    // CodeMaster::seed('application_status', '116-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 128);

    // 2
    // CodeMaster::seed('application_status', '201', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 201);
    // CodeMaster::seed('application_status', '201-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 202);
    // CodeMaster::seed('application_status', '202', 'PINDA/SAH TARIKH PEMERIKSAAN VESEL - DAERAH', 'PINDA/SAH TARIKH PEMERIKSAAN VESEL - DAERAH', 203);
    // CodeMaster::seed('application_status', '203', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 204);
    // CodeMaster::seed('application_status', '204', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 205);
    // CodeMaster::seed('application_status', '204-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 206);
    // CodeMaster::seed('application_status', '204-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 207);
    // CodeMaster::seed('application_status', '205', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 208);
    // CodeMaster::seed('application_status', '206', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 209);
    // CodeMaster::seed('application_status', '206-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 210);
    // CodeMaster::seed('application_status', '207', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 211);
    // CodeMaster::seed('application_status', '208', 'DILULUSKAN', 'DILULUSKAN', 212);
    // CodeMaster::seed('application_status', '209', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 213);
    // CodeMaster::seed('application_status', '210', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 214);
    // CodeMaster::seed('application_status', '210-1', 'TIDAK LENGKAP RAYUAN - DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH', 215);
    // CodeMaster::seed('application_status', '211', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 216);
    // CodeMaster::seed('application_status', '211-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 217);
    // CodeMaster::seed('application_status', '211-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 218);

    // 4
    // CodeMaster::seed('application_status', '401', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 401);
    // CodeMaster::seed('application_status', '401-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 402);
    // CodeMaster::seed('application_status', '402', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 403);
    // CodeMaster::seed('application_status', '403', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 404);
    // CodeMaster::seed('application_status', '404', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 405);
    // CodeMaster::seed('application_status', '404-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 406);
    // CodeMaster::seed('application_status', '404-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 407);
    // CodeMaster::seed('application_status', '405', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 408);
    // CodeMaster::seed('application_status', '406', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 409);
    // CodeMaster::seed('application_status', '406-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 410);
    // CodeMaster::seed('application_status', '407', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 411);
    // CodeMaster::seed('application_status', '408', 'DILULUSKAN', 'DILULUSKAN', 412);
    // CodeMaster::seed('application_status', '409', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 413);
    // CodeMaster::seed('application_status', '410', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 414);
    // CodeMaster::seed('application_status', '411', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 415);
    // CodeMaster::seed('application_status', '411-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 416);
    // CodeMaster::seed('application_status', '411-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 417);

    // 5
    // CodeMaster::seed('application_status', '501', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 501);
    // CodeMaster::seed('application_status', '501-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 502);
    // CodeMaster::seed('application_status', '502', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 503);
    // CodeMaster::seed('application_status', '503', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 504);
    // CodeMaster::seed('application_status', '504', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 505);
    // CodeMaster::seed('application_status', '504-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 506);
    // CodeMaster::seed('application_status', '504-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 507);
    // CodeMaster::seed('application_status', '505', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 508);
    // CodeMaster::seed('application_status', '506', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 509);
    // CodeMaster::seed('application_status', '506-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 510);
    // CodeMaster::seed('application_status', '507', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 511);
    // CodeMaster::seed('application_status', '508', 'DILULUSKAN', 'DILULUSKAN', 512);
    // CodeMaster::seed('application_status', '509', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 513);
    // CodeMaster::seed('application_status', '510', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 515);
    // CodeMaster::seed('application_status', '511', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 515);
    // CodeMaster::seed('application_status', '511-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 516);
    // CodeMaster::seed('application_status', '511-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 517);

    // 8
    // CodeMaster::seed('application_status', '801', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 801);
    // CodeMaster::seed('application_status', '801-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 802);
    // CodeMaster::seed('application_status', '802', 'PINDA/SAH TARIKH PEMERIKSAAN - DAERAH', 'PINDA/SAH TARIKH PEMERIKSAAN - DAERAH', 803);
    // CodeMaster::seed('application_status', '804', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 804);
    // CodeMaster::seed('application_status', '804', 'SOKONGAN ULASAN - DAERAH', 'SOKONGAN ULASAN - DAERAH', 805);
    // CodeMaster::seed('application_status', '804-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 806);
    // CodeMaster::seed('application_status', '805', 'SEMAKAN ULASAN - NEGERI', 'SEMAKAN ULASAN - NEGERI', 807);
    // CodeMaster::seed('application_status', '805-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 808);
    // CodeMaster::seed('application_status', '806', 'SOKONGAN ULASAN - NEGERI', 'SOKONGAN ULASAN - NEGERI', 809);
    // CodeMaster::seed('application_status', '806-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 810);
    // CodeMaster::seed('application_status', '807', 'KEPUTUSAN - NEGERI', 'KEPUTUSAN - NEGERI', 811);
    // CodeMaster::seed('application_status', '807-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 812);
    // CodeMaster::seed('application_status', '807-2', 'TIDAK LULUS - NEGERI', 'TIDAK LULUS - NEGERI', 813);
    // CodeMaster::seed('application_status', '808', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 814);
    // CodeMaster::seed('application_status', '809', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 815);
    // CodeMaster::seed('application_status', '809-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 816);
    // CodeMaster::seed('application_status', '810', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 817);
    // CodeMaster::seed('application_status', '811', 'DILULUSKAN', 'DILULUSKAN', 818);
    // CodeMaster::seed('application_status', '812', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 819);
    // CodeMaster::seed('application_status', '812-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 820);
    // CodeMaster::seed('application_status', '813', 'SOKONGAN ULASAN RAYUAN - NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI', 821);
    // CodeMaster::seed('application_status', '813-1', 'TIDAK LENGKAP RAYUAN- NEGERI', 'TIDAK LENGKAP RAYUAN- NEGERI', 822);
    // CodeMaster::seed('application_status', '814', 'KEPUTUSAN - NEGERI', 'KEPUTUSAN - NEGERI', 823);
    // CodeMaster::seed('application_status', '814-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 824);
    // CodeMaster::seed('application_status', '814-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 825);

    // 9
    // CodeMaster::seed('application_status', '901', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 901);
    // CodeMaster::seed('application_status', '901-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 902);
    // CodeMaster::seed('application_status', '902', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 903);
    // CodeMaster::seed('application_status', '903', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 904);
    // CodeMaster::seed('application_status', '904', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 905);
    // CodeMaster::seed('application_status', '904-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 906);
    // CodeMaster::seed('application_status', '904-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 207);
    // CodeMaster::seed('application_status', '905', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 908);
    // CodeMaster::seed('application_status', '906', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 909);
    // CodeMaster::seed('application_status', '906-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 910);
    // CodeMaster::seed('application_status', '907', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 911);
    // CodeMaster::seed('application_status', '908', 'DILULUSKAN', 'DILULUSKAN', 912);
    // CodeMaster::seed('application_status', '909', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 913);
    // CodeMaster::seed('application_status', '910', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 914);
    // CodeMaster::seed('application_status', '910-1', 'TIDAK LENGKAP RAYUAN - DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH', 915);
    // CodeMaster::seed('application_status', '911', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 916);
    // CodeMaster::seed('application_status', '911-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 917);
    // CodeMaster::seed('application_status', '911-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 918);

    //muhaimin
    // // PPV 04A application type and default status codes (for BDN)
    // // Application Type
    // // PPV 04A application type and status codes (BDN)
    // CodeMaster::seed('ppv04a', 'ppv04a-BDN', 'PPV 04A - BDN', 'PPV 04A - BDN', 1);
    // CodeMaster::seed('ppv04a-BDN', '100', 'Tidak Sah', 'Tidak Sah', 100);
    // CodeMaster::seed('ppv04a-BDN', '101', 'Permohonan Diterima', 'Permohonan Diterima', 101);
    // CodeMaster::seed('ppv04a-BDN', '102', 'Semakan Berjaya', 'Semakan Berjaya', 102);
    // CodeMaster::seed('ppv04a-BDN', '103', 'Pengesahan Diterima', 'Pengesahan Diterima', 103);
    // CodeMaster::seed('ppv04a-BDN', '104', 'Tarikh Diterima', 'Tarikh Diterima', 104);
    // CodeMaster::seed('ppv04a-BDN', '105', 'Surat Dihantar', 'Surat Dihantar', 105);
    // CodeMaster::seed('ppv04a-BDN', '106', 'Minit Tidak Disahkan', 'Minit Tidak Disahkan', 106);
    // CodeMaster::seed('ppv04a-BDN', '107', 'Semakan Berjaya', 'Semakan Berjaya', 107);
    // CodeMaster::seed('ppv04a-BDN', '108', 'Minit Disahkan', 'Minit Disahkan', 108);
    // CodeMaster::seed('ppv04a-BDN', '109', 'Tarikh Diterima', 'Tarikh Diterima', 109);
    // CodeMaster::seed('ppv04a-BDN', '110', 'Surat Dihantar', 'Surat Dihantar', 110);
    // CodeMaster::seed('ppv04a-BDN', '111', 'Laporan 50% Disahkan', 'Laporan 50% Disahkan', 111);
    // CodeMaster::seed('ppv04a-BDN', '112', 'Tarikh Diterima', 'Tarikh Diterima', 112);
    // CodeMaster::seed('ppv04a-BDN', '113', 'Surat Jemputan Mesyuarat Dihantar', 'Surat Jemputan Mesyuarat Dihantar', 113);
    // CodeMaster::seed('ppv04a-BDN', '114', 'Laporan 100% Pembinaan Vesel', 'Laporan 100% Pembinaan Vesel', 114);
    // CodeMaster::seed('ppv04a-BDN', '115', 'Semakan Laporan', 'Semakan Laporan', 115);
    // CodeMaster::seed('ppv04a-BDN', '116', 'Diluluskan', 'Diluluskan', 116);
    // CodeMaster::seed('ppv04a-BDN', '117', 'Surat Keputusan Dihantar', 'Surat Keputusan Dihantar', 117);
    // CodeMaster::seed('ppv04a-BDN', '118', 'Aktiviti SLP Didaftarkan', 'Aktiviti SLP Didaftarkan', 118);
    // CodeMaster::seed('ppv04a-BDN', '119', 'Aktiviti SLP Diisi', 'Aktiviti SLP Diisi', 119);
    // CodeMaster::seed('ppv04a-BDN', '120', 'Tarikh Diterima', 'Tarikh Diterima', 120);
    // CodeMaster::seed('ppv04a-BDN', '121', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 121);
    // CodeMaster::seed('ppv04a-BDN', '122', 'Semakan Lesen', 'Semakan Lesen', 122);
    // CodeMaster::seed('ppv04a-BDN', '123', 'Semakan Berjaya', 'Semakan Berjaya', 123);
    // CodeMaster::seed('ppv04a-BDN', '124', 'Maklumat SSD Lama Telah Diterima', 'Maklumat SSD Lama Telah Diterima', 124);
    // CodeMaster::seed('ppv04a-BDN', '125', 'Terimaan Bayaran Berjaya', 'Terimaan Bayaran Berjaya', 125);
    // CodeMaster::seed('ppv04a-BDN', '126', 'Semakan Berjaya', 'Semakan Berjaya', 126);
    // CodeMaster::seed('ppv04a-BDN', '127', 'Laporan 100% Pembinaan Vesel Ditolak', 'Laporan 100% Pembinaan Vesel Ditolak', 127);
    // CodeMaster::seed('ppv04a-BDN', '128', 'Permohonan Ditolak', 'Permohonan Ditolak', 128);
    // CodeMaster::seed('ppv04a-BDN', '129', 'Aktiviti SLP Tidak Lengkap', 'Aktiviti SLP Tidak Lengkap', 129);        
    // CodeMaster::seed('ppv04a-BDN', '130', 'Permohonan Lulus', 'Permohonan Lulus', 130);
    // CodeMaster::seed('ppv04a-BDN', '131', 'Laporan HOB Disimpan', 'Laporan HOB Disimpan', 131);
    // CodeMaster::seed('ppv04a-BDN', '132', 'Tidak Lengkap - Semakan Dokumen', 'Tidak Lengkap - Semakan Dokumen', 132);
    // CodeMaster::seed('ppv04a-BDN', '133', 'Tidak Sah - Pengesahan GA', 'Tidak Sah - Pengesahan GA', 133);
    // CodeMaster::seed('ppv04a-BDN', '134', 'Tidak Lengkap - Semakan Ulasan', 'Tidak Lengkap - Semakan Ulasan', 134);
    // CodeMaster::seed('ppv04a-BDN', '135', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 135);
    // CodeMaster::seed('ppv04a-BDN', '136', 'Tidak Lengkap - Semakan Ulasan KCSPT', 'Tidak Lengkap - Semakan Ulasan KCSPT', 136);
    // CodeMaster::seed('ppv04a-BDN', '137', 'Tidak Lengkap - Semakan Ulasan PKSPT', 'Tidak Lengkap - Semakan Ulasan PKSPT', 137);
    // CodeMaster::seed('ppv04a-BDN', '138', 'Tidak Lengkap - Laporan LPI', 'Tidak Lengkap - Laporan LPI', 138);
    // CodeMaster::seed('ppv04a-BDN', '139', 'Tidak Lengkap - Semakan Ulasan KPP', 'Tidak Lengkap - Semakan Ulasan KPP', 139);
    // CodeMaster::seed('ppv04a-BDN', '141', 'Tidak Lengkap - Semakan Pengesahan', 'Tidak Lengkap - Semakan Pengesahan', 141);
    // CodeMaster::seed('ppv04a-BDN', '143', 'Laporan Tidak Lengkap', 'Laporan Tidak Lengkap', 143);
    // CodeMaster::seed('ppv04a-BDN', '140', 'Kad Telah Dicetak', 'Kad Telah Dicetak', 140);

// //muhaimin
//   // // PPV 08A application type and default status codes (for BDN)
//      // // Application Type
//       // // PPV 08A application type and status codes (BDN)
//      CodeMaster::seed('ppv08a', 'ppv08a-BDN', 'PPV 08A - BDN', 'PPV 08A - BDN', 1);
//     CodeMaster::seed('ppv08a-BDN', '100', 'Tidak Sah', 'Tidak Sah', 100);
//    CodeMaster::seed('ppv08a-BDN', '101', 'Permohonan Diterima', 'Permohonan Diterima', 101);
//     CodeMaster::seed('ppv08a-BDN', '102', 'Semakan Berjaya', 'Semakan Berjaya', 102);
//                 CodeMaster::seed('ppv08a-BDN', '103', 'Pengesahan Diterima', 'Pengesahan Diterima', 103);
//                 CodeMaster::seed('ppv08a-BDN', '104', 'Tarikh Diterima', 'Tarikh Diterima', 104);
//                 CodeMaster::seed('ppv08a-BDN', '105', 'Surat Dihantar', 'Surat Dihantar', 105);
//                 CodeMaster::seed('ppv08a-BDN', '106', 'Minit Tidak Disahkan', 'Minit Tidak Disahkan', 106);
//                 CodeMaster::seed('ppv08a-BDN', '107', 'Semakan Berjaya', 'Semakan Berjaya', 107);
//                 CodeMaster::seed('ppv08a-BDN', '108', 'Minit Disahkan', 'Minit Disahkan', 108);
//                 CodeMaster::seed('ppv08a-BDN', '109', 'Tarikh Diterima', 'Tarikh Diterima', 109);
//                 CodeMaster::seed('ppv08a-BDN', '110', 'Surat Dihantar', 'Surat Dihantar', 110);
//                 CodeMaster::seed('ppv08a-BDN', '111', 'Laporan 50% Disahkan', 'Laporan 50% Disahkan', 111);
//                 CodeMaster::seed('ppv08a-BDN', '112', 'Tarikh Diterima', 'Tarikh Diterima', 112);
//                 CodeMaster::seed('ppv08a-BDN', '113', 'Surat Jemputan Mesyuarat Dihantar', 'Surat Jemputan Mesyuarat Dihantar', 113);
//                 CodeMaster::seed('ppv08a-BDN', '114', 'Laporan 100% Pembinaan Vesel', 'Laporan 100% Pembinaan Vesel', 114);
//                 CodeMaster::seed('ppv08a-BDN', '115', 'Semakan Laporan', 'Semakan Laporan', 115);
//                 CodeMaster::seed('ppv08a-BDN', '116', 'Diluluskan', 'Diluluskan', 116);
//                 CodeMaster::seed('ppv08a-BDN', '117', 'Surat Keputusan Dihantar', 'Surat Keputusan Dihantar', 117);
//                 CodeMaster::seed('ppv08a-BDN', '118', 'Aktiviti SLP Didaftarkan', 'Aktiviti SLP Didaftarkan', 118);
//                 CodeMaster::seed('ppv08a-BDN', '119', 'Aktiviti SLP Diisi', 'Aktiviti SLP Diisi', 119);
//                 CodeMaster::seed('ppv08a-BDN', '120', 'Tarikh Diterima', 'Tarikh Diterima', 120);
//                 CodeMaster::seed('ppv08a-BDN', '121', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 121);
//                 CodeMaster::seed('ppv08a-BDN', '122', 'Semakan Lesen', 'Semakan Lesen', 122);
//                 CodeMaster::seed('ppv08a-BDN', '123', 'Semakan Berjaya', 'Semakan Berjaya', 123);
//                 CodeMaster::seed('ppv08a-BDN', '124', 'Maklumat SSD Lama Telah Diterima', 'Maklumat SSD Lama Telah Diterima', 124);
//                 CodeMaster::seed('ppv08a-BDN', '125', 'Terimaan Bayaran Berjaya', 'Terimaan Bayaran Berjaya', 125);
//                 CodeMaster::seed('ppv08a-BDN', '126', 'Semakan Berjaya', 'Semakan Berjaya', 126);
//                 CodeMaster::seed('ppv08a-BDN', '127', 'Laporan 100% Pembinaan Vesel Ditolak', 'Laporan 100% Pembinaan Vesel Ditolak', 127);
//                 CodeMaster::seed('ppv08a-BDN', '128', 'Permohonan Ditolak', 'Permohonan Ditolak', 128);
//                 CodeMaster::seed('ppv08a-BDN', '129', 'Aktiviti SLP Tidak Lengkap', 'Aktiviti SLP Tidak Lengkap', 129);        
//                 CodeMaster::seed('ppv08a-BDN', '130', 'Permohonan Lulus', 'Permohonan Lulus', 130);
//                 CodeMaster::seed('ppv08a-BDN', '131', 'Laporan HOB Disimpan', 'Laporan HOB Disimpan', 131);
//                 CodeMaster::seed('ppv08a-BDN', '132', 'Tidak Lengkap - Semakan Dokumen', 'Tidak Lengkap - Semakan Dokumen', 132);
//                 CodeMaster::seed('ppv08a-BDN', '133', 'Tidak Sah - Pengesahan GA', 'Tidak Sah - Pengesahan GA', 133);
//                 CodeMaster::seed('ppv08a-BDN', '134', 'Tidak Lengkap - Semakan Ulasan', 'Tidak Lengkap - Semakan Ulasan', 134);
//                 CodeMaster::seed('ppv08a-BDN', '135', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 135);
//                 CodeMaster::seed('ppv08a-BDN', '136', 'Tidak Lengkap - Semakan Ulasan KCSPT', 'Tidak Lengkap - Semakan Ulasan KCSPT', 136);
//                 CodeMaster::seed('ppv08a-BDN', '137', 'Tidak Lengkap - Semakan Ulasan PKSPT', 'Tidak Lengkap - Semakan Ulasan PKSPT', 137);
//                 CodeMaster::seed('ppv08a-BDN', '138', 'Tidak Lengkap - Laporan LPI', 'Tidak Lengkap - Laporan LPI', 138);
//                 CodeMaster::seed('ppv08a-BDN', '139', 'Tidak Lengkap - Semakan Ulasan KPP', 'Tidak Lengkap - Semakan Ulasan KPP', 139);
//                 CodeMaster::seed('ppv08a-BDN', '141', 'Tidak Lengkap - Semakan Pengesahan', 'Tidak Lengkap - Semakan Pengesahan', 141);
//                 CodeMaster::seed('ppv08a-BDN', '143', 'Laporan Tidak Lengkap', 'Laporan Tidak Lengkap', 143);
//                 CodeMaster::seed('ppv08a-BDN', '140', 'Kad Telah Dicetak', 'Kad Telah Dicetak', 140);


    // muhaimin ppv04b
    // // 1  /PP-PPV-04-B/Permohonan
    // CodeMaster::seed('ppv04b-TT', '201', 'Permohonan Diterima', 'Pemohon Permohonan diterima', 201);
    // // 2  /PP-PPV-04-B/SemakanDokumen
    // CodeMaster::seed('ppv04b-TT', '202', 'FAD Semakan Dokumen', 'Semakan Dokumen oleh FAD', 202);
    // // 3  /PP-PPV-04-B/SokonganUlasan
    // CodeMaster::seed('ppv04b-TT', '203', 'KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203);
    // // 4  /PP-PPV-04-B/PindaTarikh
    // CodeMaster::seed('ppv04b-TT', '204', 'Pinda / Sah Tarikh Pemeriksaan', 'FAD input & sah tarikh pemeriksaan', 204);
    // // 5  /PP-PPV-04-B/SuratPemeriksaan
    // CodeMaster::seed('ppv04b-TT', '205', 'KDP Panggil Pegawai', 'KDP keluarkan surat panggilan pemeriksaan', 205);
    // // 6  /PP-PPV-04-B/LaporanPemeriksaan
    // CodeMaster::seed('ppv04b-TT', '206', 'PKEJ Laporan Pemeriksaan', 'PKEJ sediakan laporan pemeriksaan', 206);
    // // 7  /PP-PPV-04-B/SokonganUlasan-1
    // CodeMaster::seed('ppv04b-TT', '207', 'KCSPT Semakan', 'Semakan oleh KCSPT', 207);
    // // 8  /PP-PPV-04-B/SokonganUlasan-2
    // CodeMaster::seed('ppv04b-TT', '208', 'PPN/JPLS Semakan', 'Semakan oleh PPN/JPLS', 208);
    // // 9  /PP-PPV-04-B/CadangHOB
    // CodeMaster::seed('ppv04b-TT', '209', 'KCSPT Input Pemeriksaan HOB', 'KCSPT cadang/susun HOB', 209);
    // // 10 /PP-PPV-04-B/PindaHOB
    // CodeMaster::seed('ppv04b-TT', '210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB', 210);
    // // 11 /PP-PPV-04-B/LaporanHOB
    // CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
    // // 12 /PP-PPV-04-B/SemakanUlasan
    // CodeMaster::seed('ppv04b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);
    // // 13 /PP-PPV-04-B/PindaHOB-2
    // CodeMaster::seed('ppv04b-TT', '213', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 213);
    // // 14 /PP-PPV-04-B/LaporanGA-2
    // CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
    // // 15 /PP-PPV-04-B/PengesahanGA
    // CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
    // // 16 /PP-PPV-04-B/SemakanUlasan-3
    // CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);
    // // 17 /PP-PPV-04-B/LaporanHOB-2
    // CodeMaster::seed('ppv04b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);
    // // 18 /PP-PPV-04-B/SokonganUlasan-3
    // CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);
    // // 19 /PP-PPV-04-B/SokonganUlasan-4
    // CodeMaster::seed('ppv04b-TT', '219', 'PPL Semakan', 'Semakan oleh PPL', 219);
    // // 20 /PP-PPV-04-B/SokonganUlasan-5
    // CodeMaster::seed('ppv04b-TT', '220', 'KCPL Sokongan', 'Sokongan oleh KCPL', 220);
    // // 21 /PP-PPV-04-B/Keputusan
    // CodeMaster::seed('ppv04b-TT', '221', 'PKSPT Keputusan', 'Keputusan oleh PKSPT', 221);
    // // 22 /PP-PPV-04-B/PindaLpi-2
    // CodeMaster::seed('ppv04b-TT', '222', 'KDP Sah Laporan', 'KDP sahkan laporan (LPI-2)', 222);
    // // 23 /PP-PPV-04-B/LaporanPemeriksaan-2
    // CodeMaster::seed('ppv04b-TT', '223', 'FAD Laporan LPI', 'FAD hasilkan laporan LPI', 223);
    // // 24 /PP-PPV-04-B/SemakanUlasan-2
    // CodeMaster::seed('ppv04b-TT', '224', 'KDP Semakan (2)', 'Semakan susulan oleh KDP', 224);
    // // 25 /PP-PPV-04-B/LesenGeranLama
    // CodeMaster::seed('ppv04b-TT', '225', 'FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225);
    // // 26 /PP-PPV-04-B/ResitBayaran
    // CodeMaster::seed('ppv04b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);
    // // 27 /PP-PPV-04-B/PengesahanBayaran
    // CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);
    // // 28 /PP-PPV-04-B/CetakLesenGeran
    // CodeMaster::seed('ppv04b-TT', '228', 'KDP Cetak Lesen & Geran', 'KDP cetak lesen dan geran', 228);
    // // /PP-PPV-04-B/Permohonan/create-applyDate
    // CodeMaster::seed('ppv04b-TT', '229', 'Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229);
    // // /PP-PPV-04-B/Permohonan/create-agreeVesselNumber
    // CodeMaster::seed('ppv04b-TT', '230', 'Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230);
    // // /PP-PPV-04-B/Permohonan/create-registerInspection
    // CodeMaster::seed('ppv04b-TT', '231', 'Pemohon Daftar Pemeriksaan', 'Pemohon mendaftar pemeriksaan vesel', 231);
    // // /PP-PPV-04-B/Permohonan/create-uploadNewGA
    // CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);
    // //PP-PPV-04-B/Permohonan/create-changeDateHob2
    // CodeMaster::seed('ppv04b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);
    // //PP-PPV-04-B/Semakan/completeCheck2
    // CodeMaster::seed('ppv04b-TT', '234', 'KCSPT Lengkap Semakan 2', 'KCSPT melengkapkan semakan susulan 2', 234);
    // // /PP-PPV-04-B/Permohonan/create-registerInspectionLpi
    // CodeMaster::seed('ppv04b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);
    // //PP-PPV-04-B/JanaSuratHOB
    // CodeMaster::seed('ppv04b-TT', '236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1', 236);
    // //PP-PPV-04-B/JanaSuratHOB-2
    // CodeMaster::seed('ppv04b-TT', '237', 'KCSPT Jana Surat HOB 2', 'KCSPT jana surat HOB 2', 237);
    // //PP-PPV-04-B/SahTarikhLPI-2
    // CodeMaster::seed('ppv04b-TT', '238', 'FA Sah Tarikh LPI (2)', 'FA sahkan tarikh pemeriksaan LPI (2)', 238);
    // CodeMaster::seed('ppv04b-TT', '239', 'Pemohon Lengkapkan Semula (1)', 'Pemohon perlu lengkapkan semula maklumat', 239);
    // CodeMaster::seed('ppv04b-TT', '240', 'Pemohon Lengkapkan Semula (2)', 'Pemohon perlu lengkapkan semula maklumat (susulan)', 240);
    // CodeMaster::seed('ppv04b-TT', '250', 'PPN/JPLS Semakan (Tidak Lengkap)', 'Semakan tidak lengkap oleh PPN/JPLS', 250);
    // CodeMaster::seed('ppv04b-TT', '241', 'Semakan Tidak Lengkap (Peringkat 1)', 'Semakan tidak lengkap oleh PPN/JPLS (S1)', 241);
    // CodeMaster::seed('ppv04b-TT', '251', 'PKEJ Pengesahan GA (Tidak Perlu GA Baru)', 'Pengesahan GA: tidak perlu GA baru', 251);
    // CodeMaster::seed('ppv04b-TT', '242', 'PKEJ Semakan (Negatif)', 'Semakan keseluruhan tidak lengkap/negatif oleh PKEJ', 242);
    // CodeMaster::seed('ppv04b-TT', '243', 'PPN/JPLS Semakan (2) - Negatif', 'Semakan susulan oleh PPN/JPLS (negatif)', 243);
    // CodeMaster::seed('ppv04b-TT', '244', 'PPL Semakan (Negatif)', 'Semakan oleh PPL (negatif)', 244);
    // CodeMaster::seed('ppv04b-TT', '245', 'KCPL Sokongan (Negatif)', 'Sokongan oleh KCPL (negatif)', 245);
    // CodeMaster::seed('ppv04b-TT', '246', 'PKSPT Keputusan (Negatif)', 'Keputusan oleh PKSPT (negatif)', 246);
    // CodeMaster::seed('ppv04b-TT', '247', 'KDP Semakan (2) - Negatif', 'Semakan susulan oleh KDP (negatif)', 247);
    // CodeMaster::seed('ppv04b-TT', '248', 'KDP Pengesahan Bayaran (Negatif)', 'KDP sahkan bayaran (negatif)', 248);
    // // --- Optional terminal status
    // CodeMaster::seed('ppv04b-TT', '299', 'Selesai', 'Proses PPV 04B (TT) selesai', 299);










    // KAEDAH SUNGAI
    // CodeMaster::seed('kaedah_sungai', 1, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) JOHOR 1984', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) JOHOR 1984', 1);
    // CodeMaster::seed('kaedah_sungai', 2, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) MELAKA 1992 (21 MEI 1992)', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) MELAKA 1992 (21 MEI 1992)', 2);
    // CodeMaster::seed('kaedah_sungai', 3, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERAK 1992 (21 MEI 1992)', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERAK 1992 (21 MEI 1992)', 3);
    // CodeMaster::seed('kaedah_sungai', 4, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) NEGERI SEMBILAN 1976', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) NEGERI SEMBILAN 1976', 4);
    // CodeMaster::seed('kaedah_sungai', 5, 'ENAKMEN PERIKANAN DARAT DAN AKUAKULTUR SABAH 2003', 'ENAKMEN PERIKANAN DARAT DAN AKUAKULTUR SABAH 2003', 5);
    // CodeMaster::seed('kaedah_sungai', 6, 'ORDINAN PERIKANAN NEGERI SARAWAK 2003', 'ORDINAN PERIKANAN NEGERI SARAWAK 2003', 6);
    // CodeMaster::seed('kaedah_sungai', 7, 'KAEDAH-KAEDAH PERIKANAN DARAT TERENGGANU 1993', 'KAEDAH-KAEDAH PERIKANAN DARAT TERENGGANU 1993', 7);
    // CodeMaster::seed('kaedah_sungai', 8, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KELANTAN 1997', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KELANTAN 1997', 8);
    // CodeMaster::seed('kaedah_sungai', 9, 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PAHANG 1991 (4 JULAI 1991)', 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PAHANG 1991 (4 JULAI 1991)', 9);
    // CodeMaster::seed('kaedah_sungai', 10, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERLIS 1990', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERLIS 1990', 10);
    // CodeMaster::seed('kaedah_sungai', 11, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KEDAH 1990', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KEDAH 1990', 11);
    // CodeMaster::seed('kaedah_sungai', 12, 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PULAU PINANG 1999', 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PULAU PINANG 1999', 12);

    // Bank
    // CodeMaster::seed('bank', 'AGOBMYKL', 'Agrobank', 'Bank Pertanian Malaysia Berhad (Agrobank)', 1);
    // CodeMaster::seed('bank', 'BSNAMYK1', 'Bank Simpanan Nasional', 'Bank Simpanan Nasional', 2);
    // CodeMaster::seed('bank', 'BSNAMYK2', 'Bank Simpanan Nasional', 'Bank Simpanan Nasional', 3);
    // CodeMaster::seed('bank', 'MBBEMYKL', 'Maybank', 'Malayan Banking Berhad (Maybank)', 4);
    // CodeMaster::seed('bank', 'MBISMYKL', 'Maybank Islamic', 'Maybank Islamic Berhad', 5);
    // CodeMaster::seed('bank', 'CIBBMYKL', 'CIMB Bank', 'CIMB Bank Berhad', 6);
    // CodeMaster::seed('bank', 'CTBBMYKL', 'CIMB Islamic', 'CIMB Islamic Bank Berhad', 7);
    // CodeMaster::seed('bank', 'PBBEMYKL', 'Public Bank', 'Public Bank Berhad', 8);
    // CodeMaster::seed('bank', 'PIBEMYK1', 'Public Islamic Bank', 'Public Islamic Bank Berhad', 9);
    // CodeMaster::seed('bank', 'RHBBMYKL', 'RHB Bank', 'RHB Bank Berhad', 10);
    // CodeMaster::seed('bank', 'HLBBMYKL', 'Hong Leong Bank', 'Hong Leong Bank Berhad', 11);
    // CodeMaster::seed('bank', 'BIMBMYKL', 'Bank Islam', 'Bank Islam Malaysia Berhad', 12);
    // CodeMaster::seed('bank', 'BMMBMYKL', 'Bank Muamalat', 'Bank Muamalat Malaysia Berhad', 13);
    // CodeMaster::seed('bank', 'BKRMMYKL', 'Bank Rakyat', 'Bank Kerjasama Rakyat Malaysia Berhad', 14);
    // CodeMaster::seed('bank', 'ARBKMYKL', 'AmBank', 'AmBank (M) Berhad', 15);
    // CodeMaster::seed('bank', 'MFBBMYKL', 'Alliance Bank', 'Alliance Bank Malaysia Berhad', 16);
    // CodeMaster::seed('bank', 'ALSRMYKL', 'Alliance Islamic', 'Alliance Islamic Bank Berhad', 17);

    //    Faris   ===============================================================
  }
=======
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

    // 1
    // CodeMaster::seed('application_status', '101', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 101);
    // CodeMaster::seed('application_status', '101-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 102);
    // CodeMaster::seed('application_status', '102', 'CADANG TARIKH PEMERIKSAAN VESEL - DAERAH', 'CADANG TARIKH PEMERIKSAAN VESEL - DAERAH', 103);
    // CodeMaster::seed('application_status', '103', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 104);
    // CodeMaster::seed('application_status', '104', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 105);
    // CodeMaster::seed('application_status', '105', 'SOKONGAN ULASAN - DAERAH', 'SOKONGAN ULASAN - DAERAH', 106);
    // CodeMaster::seed('application_status', '105-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 107);
    // CodeMaster::seed('application_status', '106', 'SEMAKAN ULASAN - NEGERI', 'SEMAKAN ULASAN - NEGERI', 108);
    // CodeMaster::seed('application_status', '106-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 109);
    // CodeMaster::seed('application_status', '107', 'SOKONGAN ULASAN - NEGERI', 'SOKONGAN ULASAN - NEGERI', 110);
    // CodeMaster::seed('application_status', '107-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 111);
    // CodeMaster::seed('application_status', '108', 'KEPUTUSAN - NEGERI', 'KEPUTUSAN - NEGERI', 112);
    // CodeMaster::seed('application_status', '108-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 113);
    // CodeMaster::seed('application_status', '108-2', 'TIDAK LULUS - NEGERI', 'TIDAK LULUS - NEGERI', 114);
    // CodeMaster::seed('application_status', '109', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 115);
    // CodeMaster::seed('application_status', '110', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 116);
    // CodeMaster::seed('application_status', '110-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 117);
    // CodeMaster::seed('application_status', '111', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 118);
    // CodeMaster::seed('application_status', '112', 'DILULUSKAN', 'DILULUSKAN', 119);
    // CodeMaster::seed('application_status', '113', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 120);
    // CodeMaster::seed('application_status', '113-1', 'TIDAK LENGKAP RAYUAN - DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH', 121);
    // CodeMaster::seed('application_status', '114', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 122);
    // CodeMaster::seed('application_status', '114-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 123);
    // CodeMaster::seed('application_status', '115', 'SOKONGAN ULASAN RAYUAN - NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI', 124);
    // CodeMaster::seed('application_status', '115-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 125);
    // CodeMaster::seed('application_status', '116', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 126);
    // CodeMaster::seed('application_status', '116-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 127);
    // CodeMaster::seed('application_status', '116-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 128);

    // 2
    // CodeMaster::seed('application_status', '201', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 201);
    // CodeMaster::seed('application_status', '201-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 202);
    // CodeMaster::seed('application_status', '202', 'PINDA/SAH TARIKH PEMERIKSAAN VESEL - DAERAH', 'PINDA/SAH TARIKH PEMERIKSAAN VESEL - DAERAH', 203);
    // CodeMaster::seed('application_status', '203', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 204);
    // CodeMaster::seed('application_status', '204', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 205);
    // CodeMaster::seed('application_status', '204-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 206);
    // CodeMaster::seed('application_status', '204-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 207);
    // CodeMaster::seed('application_status', '205', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 208);
    // CodeMaster::seed('application_status', '206', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 209);
    // CodeMaster::seed('application_status', '206-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 210);
    // CodeMaster::seed('application_status', '207', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 211);
    // CodeMaster::seed('application_status', '208', 'DILULUSKAN', 'DILULUSKAN', 212);
    // CodeMaster::seed('application_status', '209', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 213);
    // CodeMaster::seed('application_status', '210', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 214);
    // CodeMaster::seed('application_status', '210-1', 'TIDAK LENGKAP RAYUAN - DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH', 215);
    // CodeMaster::seed('application_status', '211', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 216);
    // CodeMaster::seed('application_status', '211-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 217);
    // CodeMaster::seed('application_status', '211-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 218);

    // 4
    // CodeMaster::seed('application_status', '401', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 401);
    // CodeMaster::seed('application_status', '401-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 402);
    // CodeMaster::seed('application_status', '402', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 403);
    // CodeMaster::seed('application_status', '403', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 404);
    // CodeMaster::seed('application_status', '404', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 405);
    // CodeMaster::seed('application_status', '404-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 406);
    // CodeMaster::seed('application_status', '404-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 407);
    // CodeMaster::seed('application_status', '405', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 408);
    // CodeMaster::seed('application_status', '406', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 409);
    // CodeMaster::seed('application_status', '406-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 410);
    // CodeMaster::seed('application_status', '407', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 411);
    // CodeMaster::seed('application_status', '408', 'DILULUSKAN', 'DILULUSKAN', 412);
    // CodeMaster::seed('application_status', '409', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 413);
    // CodeMaster::seed('application_status', '410', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 414);
    // CodeMaster::seed('application_status', '411', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 415);
    // CodeMaster::seed('application_status', '411-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 416);
    // CodeMaster::seed('application_status', '411-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 417);

    // 5
    // CodeMaster::seed('application_status', '501', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 501);
    // CodeMaster::seed('application_status', '501-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 502);
    // CodeMaster::seed('application_status', '502', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 503);
    // CodeMaster::seed('application_status', '503', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 504);
    // CodeMaster::seed('application_status', '504', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 505);
    // CodeMaster::seed('application_status', '504-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 506);
    // CodeMaster::seed('application_status', '504-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 507);
    // CodeMaster::seed('application_status', '505', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 508);
    // CodeMaster::seed('application_status', '506', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 509);
    // CodeMaster::seed('application_status', '506-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 510);
    // CodeMaster::seed('application_status', '507', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 511);
    // CodeMaster::seed('application_status', '508', 'DILULUSKAN', 'DILULUSKAN', 512);
    // CodeMaster::seed('application_status', '509', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 513);
    // CodeMaster::seed('application_status', '510', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 515);
    // CodeMaster::seed('application_status', '511', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 515);
    // CodeMaster::seed('application_status', '511-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 516);
    // CodeMaster::seed('application_status', '511-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 517);

    // 8
    // CodeMaster::seed('application_status', '801', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 801);
    // CodeMaster::seed('application_status', '801-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 802);
    // CodeMaster::seed('application_status', '802', 'PINDA/SAH TARIKH PEMERIKSAAN - DAERAH', 'PINDA/SAH TARIKH PEMERIKSAAN - DAERAH', 803);
    // CodeMaster::seed('application_status', '804', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 804);
    // CodeMaster::seed('application_status', '804', 'SOKONGAN ULASAN - DAERAH', 'SOKONGAN ULASAN - DAERAH', 805);
    // CodeMaster::seed('application_status', '804-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 806);
    // CodeMaster::seed('application_status', '805', 'SEMAKAN ULASAN - NEGERI', 'SEMAKAN ULASAN - NEGERI', 807);
    // CodeMaster::seed('application_status', '805-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 808);
    // CodeMaster::seed('application_status', '806', 'SOKONGAN ULASAN - NEGERI', 'SOKONGAN ULASAN - NEGERI', 809);
    // CodeMaster::seed('application_status', '806-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 810);
    // CodeMaster::seed('application_status', '807', 'KEPUTUSAN - NEGERI', 'KEPUTUSAN - NEGERI', 811);
    // CodeMaster::seed('application_status', '807-1', 'TIDAK LENGKAP - NEGERI', 'TIDAK LENGKAP - NEGERI', 812);
    // CodeMaster::seed('application_status', '807-2', 'TIDAK LULUS - NEGERI', 'TIDAK LULUS - NEGERI', 813);
    // CodeMaster::seed('application_status', '808', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 814);
    // CodeMaster::seed('application_status', '809', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 815);
    // CodeMaster::seed('application_status', '809-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 816);
    // CodeMaster::seed('application_status', '810', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 817);
    // CodeMaster::seed('application_status', '811', 'DILULUSKAN', 'DILULUSKAN', 818);
    // CodeMaster::seed('application_status', '812', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 819);
    // CodeMaster::seed('application_status', '812-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 820);
    // CodeMaster::seed('application_status', '813', 'SOKONGAN ULASAN RAYUAN - NEGERI', 'SOKONGAN ULASAN RAYUAN - NEGERI', 821);
    // CodeMaster::seed('application_status', '813-1', 'TIDAK LENGKAP RAYUAN- NEGERI', 'TIDAK LENGKAP RAYUAN- NEGERI', 822);
    // CodeMaster::seed('application_status', '814', 'KEPUTUSAN - NEGERI', 'KEPUTUSAN - NEGERI', 823);
    // CodeMaster::seed('application_status', '814-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 824);
    // CodeMaster::seed('application_status', '814-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 825);

    // 9
    // CodeMaster::seed('application_status', '901', 'SEMAKAN DOKUMEN - DAERAH', 'SEMAKAN DOKUMEN - DAERAH', 901);
    // CodeMaster::seed('application_status', '901-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 902);
    // CodeMaster::seed('application_status', '902', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 'SAH/PINDA TARIKH PEMERIKSAAN VESEL - DAERAH', 903);
    // CodeMaster::seed('application_status', '903', 'PEMERIKSAAN VESEL - DAERAH', 'PEMERIKSAAN VESEL - DAERAH', 904);
    // CodeMaster::seed('application_status', '904', 'KEPUTUSAN - DAERAH', 'KEPUTUSAN - DAERAH', 905);
    // CodeMaster::seed('application_status', '904-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 906);
    // CodeMaster::seed('application_status', '904-2', 'TIDAK LULUS - DAERAH', 'TIDAK LULUS - DAERAH', 207);
    // CodeMaster::seed('application_status', '905', 'RESIT BAYARAN - DAERAH', 'RESIT BAYARAN - DAERAH', 908);
    // CodeMaster::seed('application_status', '906', 'SEMAKAN BAYARAN - DAERAH', 'SEMAKAN BAYARAN - DAERAH', 909);
    // CodeMaster::seed('application_status', '906-1', 'TIDAK LENGKAP - DAERAH', 'TIDAK LENGKAP - DAERAH', 910);
    // CodeMaster::seed('application_status', '907', 'CETAK LESEN - DAERAH', 'CETAK LESEN - DAERAH', 911);
    // CodeMaster::seed('application_status', '908', 'DILULUSKAN', 'DILULUSKAN', 912);
    // CodeMaster::seed('application_status', '909', 'SOKONGAN ULASAN RAYUAN - DAERAH', 'SOKONGAN ULASAN RAYUAN - DAERAH', 913);
    // CodeMaster::seed('application_status', '910', 'SEMAKAN ULASAN RAYUAN - NEGERI', 'SEMAKAN ULASAN RAYUAN - NEGERI', 914);
    // CodeMaster::seed('application_status', '910-1', 'TIDAK LENGKAP RAYUAN - DAERAH', 'TIDAK LENGKAP RAYUAN - DAERAH', 915);
    // CodeMaster::seed('application_status', '911', 'KEPUTUSAN RAYUAN - NEGERI', 'KEPUTUSAN RAYUAN - NEGERI', 916);
    // CodeMaster::seed('application_status', '911-1', 'TIDAK LENGKAP RAYUAN - NEGERI', 'TIDAK LENGKAP RAYUAN - NEGERI', 917);
    // CodeMaster::seed('application_status', '911-2', 'TIDAK LULUS RAYUAN - NEGERI', 'TIDAK LULUS RAYUAN - NEGERI', 918);

    //muhaimin
    // // PPV 04A application type and default status codes (for BDN)
    // // Application Type
    // // PPV 04A application type and status codes (BDN)
    // CodeMaster::seed('ppv04a', 'ppv04a-BDN', 'PPV 04A - BDN', 'PPV 04A - BDN', 1);
    // CodeMaster::seed('ppv04a-BDN', '100', 'Tidak Sah', 'Tidak Sah', 100);
    // CodeMaster::seed('ppv04a-BDN', '101', 'Permohonan Diterima', 'Permohonan Diterima', 101);
    // CodeMaster::seed('ppv04a-BDN', '102', 'Semakan Berjaya', 'Semakan Berjaya', 102);
    // CodeMaster::seed('ppv04a-BDN', '103', 'Pengesahan Diterima', 'Pengesahan Diterima', 103);
    // CodeMaster::seed('ppv04a-BDN', '104', 'Tarikh Diterima', 'Tarikh Diterima', 104);
    // CodeMaster::seed('ppv04a-BDN', '105', 'Surat Dihantar', 'Surat Dihantar', 105);
    // CodeMaster::seed('ppv04a-BDN', '106', 'Minit Tidak Disahkan', 'Minit Tidak Disahkan', 106);
    // CodeMaster::seed('ppv04a-BDN', '107', 'Semakan Berjaya', 'Semakan Berjaya', 107);
    // CodeMaster::seed('ppv04a-BDN', '108', 'Minit Disahkan', 'Minit Disahkan', 108);
    // CodeMaster::seed('ppv04a-BDN', '109', 'Tarikh Diterima', 'Tarikh Diterima', 109);
    // CodeMaster::seed('ppv04a-BDN', '110', 'Surat Dihantar', 'Surat Dihantar', 110);
    // CodeMaster::seed('ppv04a-BDN', '111', 'Laporan 50% Disahkan', 'Laporan 50% Disahkan', 111);
    // CodeMaster::seed('ppv04a-BDN', '112', 'Tarikh Diterima', 'Tarikh Diterima', 112);
    // CodeMaster::seed('ppv04a-BDN', '113', 'Surat Jemputan Mesyuarat Dihantar', 'Surat Jemputan Mesyuarat Dihantar', 113);
    // CodeMaster::seed('ppv04a-BDN', '114', 'Laporan 100% Pembinaan Vesel', 'Laporan 100% Pembinaan Vesel', 114);
    // CodeMaster::seed('ppv04a-BDN', '115', 'Semakan Laporan', 'Semakan Laporan', 115);
    // CodeMaster::seed('ppv04a-BDN', '116', 'Diluluskan', 'Diluluskan', 116);
    // CodeMaster::seed('ppv04a-BDN', '117', 'Surat Keputusan Dihantar', 'Surat Keputusan Dihantar', 117);
    // CodeMaster::seed('ppv04a-BDN', '118', 'Aktiviti SLP Didaftarkan', 'Aktiviti SLP Didaftarkan', 118);
    // CodeMaster::seed('ppv04a-BDN', '119', 'Aktiviti SLP Diisi', 'Aktiviti SLP Diisi', 119);
    // CodeMaster::seed('ppv04a-BDN', '120', 'Tarikh Diterima', 'Tarikh Diterima', 120);
    // CodeMaster::seed('ppv04a-BDN', '121', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 121);
    // CodeMaster::seed('ppv04a-BDN', '122', 'Semakan Lesen', 'Semakan Lesen', 122);
    // CodeMaster::seed('ppv04a-BDN', '123', 'Semakan Berjaya', 'Semakan Berjaya', 123);
    // CodeMaster::seed('ppv04a-BDN', '124', 'Maklumat SSD Lama Telah Diterima', 'Maklumat SSD Lama Telah Diterima', 124);
    // CodeMaster::seed('ppv04a-BDN', '125', 'Terimaan Bayaran Berjaya', 'Terimaan Bayaran Berjaya', 125);
    // CodeMaster::seed('ppv04a-BDN', '126', 'Semakan Berjaya', 'Semakan Berjaya', 126);
    // CodeMaster::seed('ppv04a-BDN', '127', 'Laporan 100% Pembinaan Vesel Ditolak', 'Laporan 100% Pembinaan Vesel Ditolak', 127);
    // CodeMaster::seed('ppv04a-BDN', '128', 'Permohonan Ditolak', 'Permohonan Ditolak', 128);
    // CodeMaster::seed('ppv04a-BDN', '129', 'Aktiviti SLP Tidak Lengkap', 'Aktiviti SLP Tidak Lengkap', 129);        
    // CodeMaster::seed('ppv04a-BDN', '130', 'Permohonan Lulus', 'Permohonan Lulus', 130);
    // CodeMaster::seed('ppv04a-BDN', '131', 'Laporan HOB Disimpan', 'Laporan HOB Disimpan', 131);
    // CodeMaster::seed('ppv04a-BDN', '132', 'Tidak Lengkap - Semakan Dokumen', 'Tidak Lengkap - Semakan Dokumen', 132);
    // CodeMaster::seed('ppv04a-BDN', '133', 'Tidak Sah - Pengesahan GA', 'Tidak Sah - Pengesahan GA', 133);
    // CodeMaster::seed('ppv04a-BDN', '134', 'Tidak Lengkap - Semakan Ulasan', 'Tidak Lengkap - Semakan Ulasan', 134);
    // CodeMaster::seed('ppv04a-BDN', '135', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 135);
    // CodeMaster::seed('ppv04a-BDN', '136', 'Tidak Lengkap - Semakan Ulasan KCSPT', 'Tidak Lengkap - Semakan Ulasan KCSPT', 136);
    // CodeMaster::seed('ppv04a-BDN', '137', 'Tidak Lengkap - Semakan Ulasan PKSPT', 'Tidak Lengkap - Semakan Ulasan PKSPT', 137);
    // CodeMaster::seed('ppv04a-BDN', '138', 'Tidak Lengkap - Laporan LPI', 'Tidak Lengkap - Laporan LPI', 138);
    // CodeMaster::seed('ppv04a-BDN', '139', 'Tidak Lengkap - Semakan Ulasan KPP', 'Tidak Lengkap - Semakan Ulasan KPP', 139);
    // CodeMaster::seed('ppv04a-BDN', '141', 'Tidak Lengkap - Semakan Pengesahan', 'Tidak Lengkap - Semakan Pengesahan', 141);
    // CodeMaster::seed('ppv04a-BDN', '143', 'Laporan Tidak Lengkap', 'Laporan Tidak Lengkap', 143);
    // CodeMaster::seed('ppv04a-BDN', '140', 'Kad Telah Dicetak', 'Kad Telah Dicetak', 140);

    // //muhaimin
//   // // PPV 08A application type and default status codes (for BDN)
//      // // Application Type
//       // // PPV 08A application type and status codes (BDN)
//      CodeMaster::seed('ppv08a', 'ppv08a-BDN', 'PPV 08A - BDN', 'PPV 08A - BDN', 1);
//     CodeMaster::seed('ppv08a-BDN', '100', 'Tidak Sah', 'Tidak Sah', 100);
//    CodeMaster::seed('ppv08a-BDN', '101', 'Permohonan Diterima', 'Permohonan Diterima', 101);
//     CodeMaster::seed('ppv08a-BDN', '102', 'Semakan Berjaya', 'Semakan Berjaya', 102);
//                 CodeMaster::seed('ppv08a-BDN', '103', 'Pengesahan Diterima', 'Pengesahan Diterima', 103);
//                 CodeMaster::seed('ppv08a-BDN', '104', 'Tarikh Diterima', 'Tarikh Diterima', 104);
//                 CodeMaster::seed('ppv08a-BDN', '105', 'Surat Dihantar', 'Surat Dihantar', 105);
//                 CodeMaster::seed('ppv08a-BDN', '106', 'Minit Tidak Disahkan', 'Minit Tidak Disahkan', 106);
//                 CodeMaster::seed('ppv08a-BDN', '107', 'Semakan Berjaya', 'Semakan Berjaya', 107);
//                 CodeMaster::seed('ppv08a-BDN', '108', 'Minit Disahkan', 'Minit Disahkan', 108);
//                 CodeMaster::seed('ppv08a-BDN', '109', 'Tarikh Diterima', 'Tarikh Diterima', 109);
//                 CodeMaster::seed('ppv08a-BDN', '110', 'Surat Dihantar', 'Surat Dihantar', 110);
//                 CodeMaster::seed('ppv08a-BDN', '111', 'Laporan 50% Disahkan', 'Laporan 50% Disahkan', 111);
//                 CodeMaster::seed('ppv08a-BDN', '112', 'Tarikh Diterima', 'Tarikh Diterima', 112);
//                 CodeMaster::seed('ppv08a-BDN', '113', 'Surat Jemputan Mesyuarat Dihantar', 'Surat Jemputan Mesyuarat Dihantar', 113);
//                 CodeMaster::seed('ppv08a-BDN', '114', 'Laporan 100% Pembinaan Vesel', 'Laporan 100% Pembinaan Vesel', 114);
//                 CodeMaster::seed('ppv08a-BDN', '115', 'Semakan Laporan', 'Semakan Laporan', 115);
//                 CodeMaster::seed('ppv08a-BDN', '116', 'Diluluskan', 'Diluluskan', 116);
//                 CodeMaster::seed('ppv08a-BDN', '117', 'Surat Keputusan Dihantar', 'Surat Keputusan Dihantar', 117);
//                 CodeMaster::seed('ppv08a-BDN', '118', 'Aktiviti SLP Didaftarkan', 'Aktiviti SLP Didaftarkan', 118);
//                 CodeMaster::seed('ppv08a-BDN', '119', 'Aktiviti SLP Diisi', 'Aktiviti SLP Diisi', 119);
//                 CodeMaster::seed('ppv08a-BDN', '120', 'Tarikh Diterima', 'Tarikh Diterima', 120);
//                 CodeMaster::seed('ppv08a-BDN', '121', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel', 121);
//                 CodeMaster::seed('ppv08a-BDN', '122', 'Semakan Lesen', 'Semakan Lesen', 122);
//                 CodeMaster::seed('ppv08a-BDN', '123', 'Semakan Berjaya', 'Semakan Berjaya', 123);
//                 CodeMaster::seed('ppv08a-BDN', '124', 'Maklumat SSD Lama Telah Diterima', 'Maklumat SSD Lama Telah Diterima', 124);
//                 CodeMaster::seed('ppv08a-BDN', '125', 'Terimaan Bayaran Berjaya', 'Terimaan Bayaran Berjaya', 125);
//                 CodeMaster::seed('ppv08a-BDN', '126', 'Semakan Berjaya', 'Semakan Berjaya', 126);
//                 CodeMaster::seed('ppv08a-BDN', '127', 'Laporan 100% Pembinaan Vesel Ditolak', 'Laporan 100% Pembinaan Vesel Ditolak', 127);
//                 CodeMaster::seed('ppv08a-BDN', '128', 'Permohonan Ditolak', 'Permohonan Ditolak', 128);
//                 CodeMaster::seed('ppv08a-BDN', '129', 'Aktiviti SLP Tidak Lengkap', 'Aktiviti SLP Tidak Lengkap', 129);        
//                 CodeMaster::seed('ppv08a-BDN', '130', 'Permohonan Lulus', 'Permohonan Lulus', 130);
//                 CodeMaster::seed('ppv08a-BDN', '131', 'Laporan HOB Disimpan', 'Laporan HOB Disimpan', 131);
//                 CodeMaster::seed('ppv08a-BDN', '132', 'Tidak Lengkap - Semakan Dokumen', 'Tidak Lengkap - Semakan Dokumen', 132);
//                 CodeMaster::seed('ppv08a-BDN', '133', 'Tidak Sah - Pengesahan GA', 'Tidak Sah - Pengesahan GA', 133);
//                 CodeMaster::seed('ppv08a-BDN', '134', 'Tidak Lengkap - Semakan Ulasan', 'Tidak Lengkap - Semakan Ulasan', 134);
//                 CodeMaster::seed('ppv08a-BDN', '135', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 'Tidak Lengkap - Pengesahan Minit Mesyuarat', 135);
//                 CodeMaster::seed('ppv08a-BDN', '136', 'Tidak Lengkap - Semakan Ulasan KCSPT', 'Tidak Lengkap - Semakan Ulasan KCSPT', 136);
//                 CodeMaster::seed('ppv08a-BDN', '137', 'Tidak Lengkap - Semakan Ulasan PKSPT', 'Tidak Lengkap - Semakan Ulasan PKSPT', 137);
//                 CodeMaster::seed('ppv08a-BDN', '138', 'Tidak Lengkap - Laporan LPI', 'Tidak Lengkap - Laporan LPI', 138);
//                 CodeMaster::seed('ppv08a-BDN', '139', 'Tidak Lengkap - Semakan Ulasan KPP', 'Tidak Lengkap - Semakan Ulasan KPP', 139);
//                 CodeMaster::seed('ppv08a-BDN', '141', 'Tidak Lengkap - Semakan Pengesahan', 'Tidak Lengkap - Semakan Pengesahan', 141);
//                 CodeMaster::seed('ppv08a-BDN', '143', 'Laporan Tidak Lengkap', 'Laporan Tidak Lengkap', 143);
//                 CodeMaster::seed('ppv08a-BDN', '140', 'Kad Telah Dicetak', 'Kad Telah Dicetak', 140);


    // muhaimin ppv04b
    // // 1  /PP-PPV-04-B/Permohonan
    // CodeMaster::seed('ppv04b-TT', '201', 'Permohonan Diterima', 'Pemohon Permohonan diterima', 201);
    // // 2  /PP-PPV-04-B/SemakanDokumen
    // CodeMaster::seed('ppv04b-TT', '202', 'FAD Semakan Dokumen', 'Semakan Dokumen oleh FAD', 202);
    // // 3  /PP-PPV-04-B/SokonganUlasan
    // CodeMaster::seed('ppv04b-TT', '203', 'KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203);
    // // 4  /PP-PPV-04-B/PindaTarikh
    // CodeMaster::seed('ppv04b-TT', '204', 'Pinda / Sah Tarikh Pemeriksaan', 'FAD input & sah tarikh pemeriksaan', 204);
    // // 5  /PP-PPV-04-B/SuratPemeriksaan
    // CodeMaster::seed('ppv04b-TT', '205', 'KDP Panggil Pegawai', 'KDP keluarkan surat panggilan pemeriksaan', 205);
    // // 6  /PP-PPV-04-B/LaporanPemeriksaan
    // CodeMaster::seed('ppv04b-TT', '206', 'PKEJ Laporan Pemeriksaan', 'PKEJ sediakan laporan pemeriksaan', 206);
    // // 7  /PP-PPV-04-B/SokonganUlasan-1
    // CodeMaster::seed('ppv04b-TT', '207', 'KCSPT Semakan', 'Semakan oleh KCSPT', 207);
    // // 8  /PP-PPV-04-B/SokonganUlasan-2
    // CodeMaster::seed('ppv04b-TT', '208', 'PPN/JPLS Semakan', 'Semakan oleh PPN/JPLS', 208);
    // // 9  /PP-PPV-04-B/CadangHOB
    // CodeMaster::seed('ppv04b-TT', '209', 'KCSPT Input Pemeriksaan HOB', 'KCSPT cadang/susun HOB', 209);
    // // 10 /PP-PPV-04-B/PindaHOB
    // CodeMaster::seed('ppv04b-TT', '210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB', 210);
    // // 11 /PP-PPV-04-B/LaporanHOB
    // CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
    // // 12 /PP-PPV-04-B/SemakanUlasan
    // CodeMaster::seed('ppv04b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);
    // // 13 /PP-PPV-04-B/PindaHOB-2
    // CodeMaster::seed('ppv04b-TT', '213', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 213);
    // // 14 /PP-PPV-04-B/LaporanGA-2
    // CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
    // // 15 /PP-PPV-04-B/PengesahanGA
    // CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
    // // 16 /PP-PPV-04-B/SemakanUlasan-3
    // CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);
    // // 17 /PP-PPV-04-B/LaporanHOB-2
    // CodeMaster::seed('ppv04b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);
    // // 18 /PP-PPV-04-B/SokonganUlasan-3
    // CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);
    // // 19 /PP-PPV-04-B/SokonganUlasan-4
    // CodeMaster::seed('ppv04b-TT', '219', 'PPL Semakan', 'Semakan oleh PPL', 219);
    // // 20 /PP-PPV-04-B/SokonganUlasan-5
    // CodeMaster::seed('ppv04b-TT', '220', 'KCPL Sokongan', 'Sokongan oleh KCPL', 220);
    // // 21 /PP-PPV-04-B/Keputusan
    // CodeMaster::seed('ppv04b-TT', '221', 'PKSPT Keputusan', 'Keputusan oleh PKSPT', 221);
    // // 22 /PP-PPV-04-B/PindaLpi-2
    // CodeMaster::seed('ppv04b-TT', '222', 'KDP Sah Laporan', 'KDP sahkan laporan (LPI-2)', 222);
    // // 23 /PP-PPV-04-B/LaporanPemeriksaan-2
    // CodeMaster::seed('ppv04b-TT', '223', 'FAD Laporan LPI', 'FAD hasilkan laporan LPI', 223);
    // // 24 /PP-PPV-04-B/SemakanUlasan-2
    // CodeMaster::seed('ppv04b-TT', '224', 'KDP Semakan (2)', 'Semakan susulan oleh KDP', 224);
    // // 25 /PP-PPV-04-B/LesenGeranLama
    // CodeMaster::seed('ppv04b-TT', '225', 'FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225);
    // // 26 /PP-PPV-04-B/ResitBayaran
    // CodeMaster::seed('ppv04b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);
    // // 27 /PP-PPV-04-B/PengesahanBayaran
    // CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);
    // // 28 /PP-PPV-04-B/CetakLesenGeran
    // CodeMaster::seed('ppv04b-TT', '228', 'KDP Cetak Lesen & Geran', 'KDP cetak lesen dan geran', 228);
    // // /PP-PPV-04-B/Permohonan/create-applyDate
    // CodeMaster::seed('ppv04b-TT', '229', 'Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229);
    // // /PP-PPV-04-B/Permohonan/create-agreeVesselNumber
    // CodeMaster::seed('ppv04b-TT', '230', 'Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230);
    // // /PP-PPV-04-B/Permohonan/create-registerInspection
    // CodeMaster::seed('ppv04b-TT', '231', 'Pemohon Daftar Pemeriksaan', 'Pemohon mendaftar pemeriksaan vesel', 231);
    // // /PP-PPV-04-B/Permohonan/create-uploadNewGA
    // CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);
    // //PP-PPV-04-B/Permohonan/create-changeDateHob2
    // CodeMaster::seed('ppv04b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);
    // //PP-PPV-04-B/Semakan/completeCheck2
    // CodeMaster::seed('ppv04b-TT', '234', 'KCSPT Lengkap Semakan 2', 'KCSPT melengkapkan semakan susulan 2', 234);
    // // /PP-PPV-04-B/Permohonan/create-registerInspectionLpi
    // CodeMaster::seed('ppv04b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);
    // //PP-PPV-04-B/JanaSuratHOB
    // CodeMaster::seed('ppv04b-TT', '236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1', 236);
    // //PP-PPV-04-B/JanaSuratHOB-2
    // CodeMaster::seed('ppv04b-TT', '237', 'KCSPT Jana Surat HOB 2', 'KCSPT jana surat HOB 2', 237);
    // //PP-PPV-04-B/SahTarikhLPI-2
    // CodeMaster::seed('ppv04b-TT', '238', 'FA Sah Tarikh LPI (2)', 'FA sahkan tarikh pemeriksaan LPI (2)', 238);
    // CodeMaster::seed('ppv04b-TT', '239', 'Pemohon Lengkapkan Semula (1)', 'Pemohon perlu lengkapkan semula maklumat', 239);
    // CodeMaster::seed('ppv04b-TT', '240', 'Pemohon Lengkapkan Semula (2)', 'Pemohon perlu lengkapkan semula maklumat (susulan)', 240);
    // CodeMaster::seed('ppv04b-TT', '250', 'PPN/JPLS Semakan (Tidak Lengkap)', 'Semakan tidak lengkap oleh PPN/JPLS', 250);
    // CodeMaster::seed('ppv04b-TT', '241', 'Semakan Tidak Lengkap (Peringkat 1)', 'Semakan tidak lengkap oleh PPN/JPLS (S1)', 241);
    // CodeMaster::seed('ppv04b-TT', '251', 'PKEJ Pengesahan GA (Tidak Perlu GA Baru)', 'Pengesahan GA: tidak perlu GA baru', 251);
    // CodeMaster::seed('ppv04b-TT', '242', 'PKEJ Semakan (Negatif)', 'Semakan keseluruhan tidak lengkap/negatif oleh PKEJ', 242);
    // CodeMaster::seed('ppv04b-TT', '243', 'PPN/JPLS Semakan (2) - Negatif', 'Semakan susulan oleh PPN/JPLS (negatif)', 243);
    // CodeMaster::seed('ppv04b-TT', '244', 'PPL Semakan (Negatif)', 'Semakan oleh PPL (negatif)', 244);
    // CodeMaster::seed('ppv04b-TT', '245', 'KCPL Sokongan (Negatif)', 'Sokongan oleh KCPL (negatif)', 245);
    // CodeMaster::seed('ppv04b-TT', '246', 'PKSPT Keputusan (Negatif)', 'Keputusan oleh PKSPT (negatif)', 246);
    // CodeMaster::seed('ppv04b-TT', '247', 'KDP Semakan (2) - Negatif', 'Semakan susulan oleh KDP (negatif)', 247);
    // CodeMaster::seed('ppv04b-TT', '248', 'KDP Pengesahan Bayaran (Negatif)', 'KDP sahkan bayaran (negatif)', 248);
    // // --- Optional terminal status
    // CodeMaster::seed('ppv04b-TT', '299', 'Selesai', 'Proses PPV 04B (TT) selesai', 299);


    // // muhaimin ppv04b
    // // 1  /PP-PPV-04-B/Permohonan
    // CodeMaster::seed('ppv08b-TT', '201', 'Permohonan Diterima', 'Pemohon Permohonan diterima', 201);
    // // 2  /PP-PPV-04-B/SemakanDokumen
    // CodeMaster::seed('ppv08b-TT', '202', 'FAD Semakan Dokumen', 'Semakan Dokumen oleh FAD', 202);
    // // 3  /PP-PPV-04-B/SokonganUlasan
    // CodeMaster::seed('ppv08b-TT', '203', 'KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203);
    // // 4  /PP-PPV-04-B/PindaTarikh
    // CodeMaster::seed('ppv08b-TT', '204', 'Pinda / Sah Tarikh Pemeriksaan', 'FAD input & sah tarikh pemeriksaan', 204);
    // // 5  /PP-PPV-04-B/SuratPemeriksaan
    // CodeMaster::seed('ppv08b-TT', '205', 'KDP Panggil Pegawai', 'KDP keluarkan surat panggilan pemeriksaan', 205);
    // // 6  /PP-PPV-04-B/LaporanPemeriksaan
    // CodeMaster::seed('ppv08b-TT', '206', 'PKEJ Laporan Pemeriksaan', 'PKEJ sediakan laporan pemeriksaan', 206);
    // // 7  /PP-PPV-04-B/SokonganUlasan-1
    // CodeMaster::seed('ppv08b-TT', '207', 'KCSPT Semakan', 'Semakan oleh KCSPT', 207);
    // // 8  /PP-PPV-04-B/SokonganUlasan-2
    // CodeMaster::seed('ppv08b-TT', '208', 'PPN/JPLS Semakan', 'Semakan oleh PPN/JPLS', 208);
    // // 9  /PP-PPV-04-B/CadangHOB
    // CodeMaster::seed('ppv08b-TT', '209', 'KCSPT Input Pemeriksaan HOB', 'KCSPT cadang/susun HOB', 209);
    // // 10 /PP-PPV-04-B/PindaHOB
    // CodeMaster::seed('ppv08b-TT', '210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB', 210);
    // // 11 /PP-PPV-04-B/LaporanHOB
    // CodeMaster::seed('ppv08b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
    // // 12 /PP-PPV-04-B/SemakanUlasan
    // CodeMaster::seed('ppv08b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);
    // // 13 /PP-PPV-04-B/PindaHOB-2
    // CodeMaster::seed('ppv08b-TT', '213', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 213);
    // // 14 /PP-PPV-04-B/LaporanGA-2
    // CodeMaster::seed('ppv08b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
    // // 15 /PP-PPV-04-B/PengesahanGA
    // CodeMaster::seed('ppv08b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
    // // 16 /PP-PPV-04-B/SemakanUlasan-3
    // CodeMaster::seed('ppv08b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);
    // // 17 /PP-PPV-04-B/LaporanHOB-2
    // CodeMaster::seed('ppv08b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);
    // // 18 /PP-PPV-04-B/SokonganUlasan-3
    // CodeMaster::seed('ppv08b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);
    // // 19 /PP-PPV-04-B/SokonganUlasan-4
    // CodeMaster::seed('ppv08b-TT', '219', 'PPL Semakan', 'Semakan oleh PPL', 219);
    // // 20 /PP-PPV-04-B/SokonganUlasan-5
    // CodeMaster::seed('ppv08b-TT', '220', 'KCPL Sokongan', 'Sokongan oleh KCPL', 220);
    // // 21 /PP-PPV-04-B/Keputusan
    // CodeMaster::seed('ppv08b-TT', '221', 'PKSPT Keputusan', 'Keputusan oleh PKSPT', 221);
    // // 22 /PP-PPV-04-B/PindaLpi-2
    // CodeMaster::seed('ppv08b-TT', '222', 'KDP Sah Laporan', 'KDP sahkan laporan (LPI-2)', 222);
    // // 23 /PP-PPV-04-B/LaporanPemeriksaan-2
    // CodeMaster::seed('ppv08b-TT', '223', 'FAD Laporan LPI', 'FAD hasilkan laporan LPI', 223);
    // // 24 /PP-PPV-04-B/SemakanUlasan-2
    // CodeMaster::seed('ppv08b-TT', '224', 'KDP Semakan (2)', 'Semakan susulan oleh KDP', 224);
    // // 25 /PP-PPV-04-B/LesenGeranLama
    // CodeMaster::seed('ppv08b-TT', '225', 'FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225);
    // // 26 /PP-PPV-04-B/ResitBayaran
    // CodeMaster::seed('ppv08b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);
    // // 27 /PP-PPV-04-B/PengesahanBayaran
    // CodeMaster::seed('ppv08b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);
    // // 28 /PP-PPV-04-B/CetakLesenGeran
    // CodeMaster::seed('ppv08b-TT', '228', 'KDP Cetak Lesen & Geran', 'KDP cetak lesen dan geran', 228);
    // // /PP-PPV-04-B/Permohonan/create-applyDate
    // CodeMaster::seed('ppv08b-TT', '229', 'Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229);
    // // /PP-PPV-04-B/Permohonan/create-agreeVesselNumber
    // CodeMaster::seed('ppv08b-TT', '230', 'Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230);
    // // /PP-PPV-04-B/Permohonan/create-registerInspection
    // CodeMaster::seed('ppv08b-TT', '231', 'Pemohon Daftar Pemeriksaan', 'Pemohon mendaftar pemeriksaan vesel', 231);
    // // /PP-PPV-04-B/Permohonan/create-uploadNewGA
    // CodeMaster::seed('ppv08b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);
    // //PP-PPV-04-B/Permohonan/create-changeDateHob2
    // CodeMaster::seed('ppv08b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);
    // //PP-PPV-04-B/Semakan/completeCheck2
    // CodeMaster::seed('ppv08b-TT', '234', 'KCSPT Lengkap Semakan 2', 'KCSPT melengkapkan semakan susulan 2', 234);
    // // /PP-PPV-04-B/Permohonan/create-registerInspectionLpi
    // CodeMaster::seed('ppv08b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);
    // //PP-PPV-04-B/JanaSuratHOB
    // CodeMaster::seed('ppv08b-TT', '236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1', 236);
    // //PP-PPV-04-B/JanaSuratHOB-2
    // CodeMaster::seed('ppv08b-TT', '237', 'KCSPT Jana Surat HOB 2', 'KCSPT jana surat HOB 2', 237);
    // //PP-PPV-04-B/SahTarikhLPI-2
    // CodeMaster::seed('ppv08b-TT', '238', 'FA Sah Tarikh LPI (2)', 'FA sahkan tarikh pemeriksaan LPI (2)', 238);
    // CodeMaster::seed('ppv08b-TT', '239', 'Pemohon Lengkapkan Semula (1)', 'Pemohon perlu lengkapkan semula maklumat', 239);
    // CodeMaster::seed('ppv08b-TT', '240', 'Pemohon Lengkapkan Semula (2)', 'Pemohon perlu lengkapkan semula maklumat (susulan)', 240);
    // CodeMaster::seed('ppv08b-TT', '250', 'PPN/JPLS Semakan (Tidak Lengkap)', 'Semakan tidak lengkap oleh PPN/JPLS', 250);
    // CodeMaster::seed('ppv08b-TT', '241', 'Semakan Tidak Lengkap (Peringkat 1)', 'Semakan tidak lengkap oleh PPN/JPLS (S1)', 241);
    // CodeMaster::seed('ppv08b-TT', '251', 'PKEJ Pengesahan GA (Tidak Perlu GA Baru)', 'Pengesahan GA: tidak perlu GA baru', 251);
    // CodeMaster::seed('ppv08b-TT', '242', 'PKEJ Semakan (Negatif)', 'Semakan keseluruhan tidak lengkap/negatif oleh PKEJ', 242);
    // CodeMaster::seed('ppv08b-TT', '243', 'PPN/JPLS Semakan (2) - Negatif', 'Semakan susulan oleh PPN/JPLS (negatif)', 243);
    // CodeMaster::seed('ppv08b-TT', '244', 'PPL Semakan (Negatif)', 'Semakan oleh PPL (negatif)', 244);
    // CodeMaster::seed('ppv08b-TT', '245', 'KCPL Sokongan (Negatif)', 'Sokongan oleh KCPL (negatif)', 245);
    // CodeMaster::seed('ppv08b-TT', '246', 'PKSPT Keputusan (Negatif)', 'Keputusan oleh PKSPT (negatif)', 246);
    // CodeMaster::seed('ppv08b-TT', '247', 'KDP Semakan (2) - Negatif', 'Semakan susulan oleh KDP (negatif)', 247);
    // CodeMaster::seed('ppv08b-TT', '248', 'KDP Pengesahan Bayaran (Negatif)', 'KDP sahkan bayaran (negatif)', 248);
    // // --- Optional terminal status
    // CodeMaster::seed('ppv08b-TT', '299', 'Selesai', 'Proses PPV 04B (TT) selesai', 299);







    // KAEDAH SUNGAI
    // CodeMaster::seed('kaedah_sungai', 1, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) JOHOR 1984', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) JOHOR 1984', 1);
    // CodeMaster::seed('kaedah_sungai', 2, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) MELAKA 1992 (21 MEI 1992)', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) MELAKA 1992 (21 MEI 1992)', 2);
    // CodeMaster::seed('kaedah_sungai', 3, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERAK 1992 (21 MEI 1992)', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERAK 1992 (21 MEI 1992)', 3);
    // CodeMaster::seed('kaedah_sungai', 4, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) NEGERI SEMBILAN 1976', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) NEGERI SEMBILAN 1976', 4);
    // CodeMaster::seed('kaedah_sungai', 5, 'ENAKMEN PERIKANAN DARAT DAN AKUAKULTUR SABAH 2003', 'ENAKMEN PERIKANAN DARAT DAN AKUAKULTUR SABAH 2003', 5);
    // CodeMaster::seed('kaedah_sungai', 6, 'ORDINAN PERIKANAN NEGERI SARAWAK 2003', 'ORDINAN PERIKANAN NEGERI SARAWAK 2003', 6);
    // CodeMaster::seed('kaedah_sungai', 7, 'KAEDAH-KAEDAH PERIKANAN DARAT TERENGGANU 1993', 'KAEDAH-KAEDAH PERIKANAN DARAT TERENGGANU 1993', 7);
    // CodeMaster::seed('kaedah_sungai', 8, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KELANTAN 1997', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KELANTAN 1997', 8);
    // CodeMaster::seed('kaedah_sungai', 9, 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PAHANG 1991 (4 JULAI 1991)', 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PAHANG 1991 (4 JULAI 1991)', 9);
    // CodeMaster::seed('kaedah_sungai', 10, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERLIS 1990', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) PERLIS 1990', 10);
    // CodeMaster::seed('kaedah_sungai', 11, 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KEDAH 1990', 'KAEDAH-KAEDAH PERIKANAN (SUNGAI) KEDAH 1990', 11);
    // CodeMaster::seed('kaedah_sungai', 12, 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PULAU PINANG 1999', 'KAEDAH-KAEDAH PERIKANAN (PERAIRAN SUNGAI) PULAU PINANG 1999', 12);

    // Bank
    // CodeMaster::seed('bank', 'AGOBMYKL', 'Agrobank', 'Bank Pertanian Malaysia Berhad (Agrobank)', 1);
    // CodeMaster::seed('bank', 'BSNAMYK1', 'Bank Simpanan Nasional', 'Bank Simpanan Nasional', 2);
    // CodeMaster::seed('bank', 'BSNAMYK2', 'Bank Simpanan Nasional', 'Bank Simpanan Nasional', 3);
    // CodeMaster::seed('bank', 'MBBEMYKL', 'Maybank', 'Malayan Banking Berhad (Maybank)', 4);
    // CodeMaster::seed('bank', 'MBISMYKL', 'Maybank Islamic', 'Maybank Islamic Berhad', 5);
    // CodeMaster::seed('bank', 'CIBBMYKL', 'CIMB Bank', 'CIMB Bank Berhad', 6);
    // CodeMaster::seed('bank', 'CTBBMYKL', 'CIMB Islamic', 'CIMB Islamic Bank Berhad', 7);
    // CodeMaster::seed('bank', 'PBBEMYKL', 'Public Bank', 'Public Bank Berhad', 8);
    // CodeMaster::seed('bank', 'PIBEMYK1', 'Public Islamic Bank', 'Public Islamic Bank Berhad', 9);
    // CodeMaster::seed('bank', 'RHBBMYKL', 'RHB Bank', 'RHB Bank Berhad', 10);
    // CodeMaster::seed('bank', 'HLBBMYKL', 'Hong Leong Bank', 'Hong Leong Bank Berhad', 11);
    // CodeMaster::seed('bank', 'BIMBMYKL', 'Bank Islam', 'Bank Islam Malaysia Berhad', 12);
    // CodeMaster::seed('bank', 'BMMBMYKL', 'Bank Muamalat', 'Bank Muamalat Malaysia Berhad', 13);
    // CodeMaster::seed('bank', 'BKRMMYKL', 'Bank Rakyat', 'Bank Kerjasama Rakyat Malaysia Berhad', 14);
    // CodeMaster::seed('bank', 'ARBKMYKL', 'AmBank', 'AmBank (M) Berhad', 15);
    // CodeMaster::seed('bank', 'MFBBMYKL', 'Alliance Bank', 'Alliance Bank Malaysia Berhad', 16);
    // CodeMaster::seed('bank', 'ALSRMYKL', 'Alliance Islamic', 'Alliance Islamic Bank Berhad', 17);

    //    Faris   ===============================================================

    // ===================  PK PINDAH PANGKALAN - IRFAN  =================
    // CodeMaster::seed('application_type', 'PP-PK-01', 'PERMOHONAN PINDAH PANGKALAN TETAP', 'PERMOHONAN PINDAH PANGKALAN TETAP', 21);
    // CodeMaster::seed('application_type', 'PP-PK-02', 'PERMOHONAN PANGKALAN SEMENTARA', 'PERMOHONAN PANGKALAN SEMENTARA', 22);
    // CodeMaster::seed('application_type', 'PP-PK-03', 'PERMOHONAN PANGKALAN TAMBAHAN C3', 'PERMOHONAN PANGKALAN TAMBAHAN C3', 23);

    // CodeMaster::seed('base_transfer_status', null, 'DISIMPAN', 'DISIMPAN', 1);
    // CodeMaster::seed('base_transfer_status', null, 'DIHANTAR', 'DIHANTAR', 2);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP', 'TIDAK LENGKAP', 3);

    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN DAERAH', 'DIPROSES DAERAH', 4);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SEMAKAN DAERAH', 'DIPROSES DAERAH', 5);
    // CodeMaster::seed('base_transfer_status', null, 'PENETAPAN TARIKH', 'DIPROSES DAERAH', 6);
    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN VESEL', 'DIPROSES DAERAH', 7);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN DAERAH', 'DIPROSES DAERAH', 8);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN DAERAH', 'DIPROSES DAERAH', 9);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN DAERAH', 'DIPROSES DAERAH', 10);

    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN WILAYAH', 'DIPROSES WILAYAH', 11);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN WILAYAH', 'DIPROSES WILAYAH', 12);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN WILAYAH (KEBENARAN)', 'DIPROSES WILAYAH', 13);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN WILAYAH (KELULUSAN)', 'DIPROSES WILAYAH', 14);

    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN NEGERI', 'DIPROSES NEGERI', 15);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SEMAKAN NEGERI', 'DIPROSES NEGERI', 16);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN NEGERI', 'DIPROSES NEGERI', 17);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN NEGERI', 'DIPROSES NEGERI', 18);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN NEGERI (KEBENARAN)', 'DIPROSES NEGERI', 19);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN NEGERI (KELULUSAN)', 'DIPROSES NEGERI', 20);

    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN HQ', 'DIPROSES IBU PEJABAT', 21);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SEMAKAN HQ', 'DIPROSES IBU PEJABAT', 22);
    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN HQ (KELULUSAN)', 'DIPROSES IBU PEJABAT', 23);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SEMAKAN HQ (KELULUSAN)', 'DIPROSES IBU PEJABAT', 24);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN HQ', 'DIPROSES IBU PEJABAT', 25);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN HQ', 'DIPROSES IBU PEJABAT', 26);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN HQ (KELULUSAN)', 'DIPROSES IBU PEJABAT', 27);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN HQ (KELULUSAN)', 'DIPROSES IBU PEJABAT', 28);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN HQ', 'DIPROSES IBU PEJABAT', 29);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN HQ (KEBENARAN)', 'DIPROSES IBU PEJABAT', 30);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN HQ (KELULUSAN)', 'DIPROSES IBU PEJABAT', 31);

    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN DAERAH (BARU)', 'DIPROSES DAERAH', 32);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SEMAKAN DAERAH (BARU)', 'DIPROSES DAERAH', 33);
    // CodeMaster::seed('base_transfer_status', null, 'PENETAPAN TARIKH (BARU)', 'DIPROSES DAERAH', 34);
    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN VESEL (BARU)', 'DIPROSES DAERAH', 35);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN DAERAH (BARU)', 'DIPROSES DAERAH', 36);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN DAERAH (BARU)', 'DIPROSES DAERAH', 37);

    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN WILAYAH (BARU)', 'DIPROSES WILAYAH', 38);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN WILAYAH (BARU)', 'DIPROSES WILAYAH', 39);

    // CodeMaster::seed('base_transfer_status', null, 'SEMAKAN NEGERI (BARU)', 'DIPROSES NEGERI', 40);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SEMAKAN NEGERI (BARU)', 'DIPROSES NEGERI', 41);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN NEGERI (BARU)', 'DIPROSES NEGERI', 42);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - SOKONGAN NEGERI (BARU)', 'DIPROSES NEGERI', 43);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN NEGERI (BARU)', 'DIPROSES NEGERI', 44);

    // CodeMaster::seed('base_transfer_status', null, 'PENYERAHAN SSD', 'DIPROSES DAERAH', 45);
    // CodeMaster::seed('base_transfer_status', null, 'TERIMAAN BAYARAN', 'DIPROSES DAERAH', 46);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LENGKAP - TERIMAAN BAYARAN', 'DIPROSES DAERAH', 47);
    // CodeMaster::seed('base_transfer_status', null, 'PENGESAHAN BAYARAN', 'DIPROSES DAERAH', 48);
    // CodeMaster::seed('base_transfer_status', null, 'CETAKAN LESEN', 'DIPROSES DAERAH', 49);

    // CodeMaster::seed('base_transfer_status', null, 'LULUS', 'LULUS', 50);
    // CodeMaster::seed('base_transfer_status', null, 'TIDAK LULUS', 'TIDAK LULUS', 51);

    // CodeMaster::seed('base_transfer_status', null, 'CETAKAN SURAT HQ', 'DIPROSES IBU PEJABAT', 52);
    // CodeMaster::seed('base_transfer_status', null, 'SOKONGAN PK', 'DIPROSES IBU PEJABAT', 53);
    // CodeMaster::seed('base_transfer_status', null, 'KEPUTUSAN KP', 'DIPROSES IBU PEJABAT', 54);
    // ===================  PK PINDAH PANGKALAN - IRFAN  =================
    }
}