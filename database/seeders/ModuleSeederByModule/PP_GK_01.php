<?php
use App\Models\Systems\Module as Module;
use App\Models\CodeMaster as CodeMaster;

Module::seed("Ganti Kulit Sampan/Zon A","Ganti Kulit Sampan/Zon A","PP-GK-01-zon-a","/PP-GK-01/A", 'fas fa-ship',14,true);
    Module::seedChild('Borang Permohonan', 'Application Form', 'PP-GK-01-a-list', '/PP-GK-01/A/list', 1, 'Ganti Kulit Sampan/Zon A');
    Module::seedChild("FA - Semakan Permohonan","FA - Semakan Permohonan",'PP-GK-01-a-fa-list',"/PP-GK-01/A/fa/list",2,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("FA - Laporan LPI","FA - Laporan LPI",'PP-GK-01-a-lpi-report',"/PP-GK-01/A/fa/lpi",3,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("KDP - Pengesahan Pemeriksaan","KDP - Pengesahan Pemeriksaan",'PP-GK-01-a-kdp-verify',"/PP-GK-01/A/kdp/verify",5,"Ganti Kulit Sampan/Zon A");
    // Module::seedChild("KDP - Sokongan Permohonan","KDP - Sokongan Permohonan",'PP-GK-01-a-kdp-support',"/PP-GK-01/A/kdp/support",6,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("KDP - Keputusan Permohonan","KDP - Keputusan Permohonan",'PP-GK-01-a-kdp-decision',"/PP-GK-01/A/kdp/decision",7,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("KDP - Sokongan Rayuan","KDP - Sokongan Rayuan",'PP-GK-01-a-kdp-appeal',"/PP-GK-01/A/kdp/appeal",8,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("PPW - Keputusan Permohonan","PPW - Keputusan Permohonan",'PP-GK-01-a-ppw-decision',"/PP-GK-01/A/ppw/decision",9,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("KCSPT - Semakan Rayuan","KCSPT - Semakan Rayuan",'PP-GK-01-a-kcspt-appeal',"/PP-GK-01/A/kcspt/appeal",10,"Ganti Kulit Sampan/Zon A");
    Module::seedChild("PPN - Keputusan Permohonan","PPN - Keputusan Permohonan",'PP-GK-01-a-ppn-decision',"/PP-GK-01/A/ppn/decision",11,"Ganti Kulit Sampan/Zon A");
    
    
Module::seed("Ganti Kulit Zon B/C/C2/MPPI/SKL","Ganti Kulit Zon B/C/C2/MPPI/SKL","PP-GK-01-B",'/PP-GK-01/B', 'fas fa-ship',15,true);
    Module::seedChild('Borang Permohonan', 'Application Form', 'PP-GK-01-B-list', '/PP-GK-01/B/list', 1, 'Ganti Kulit Zon B/C/C2/MPPI/SKL');
    Module::seedChild("FA - Semakan Permohonan","FA - Semakan Permohonan",'PP-GK-01-b-fa-list',"/PP-GK-01/B/fa/list",2,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("KDP - Pengesahan Pemeriksaan","KDP - Pengesahan Pemeriksaan",'PP-GK-01-b-kdp-verify',"/PP-GK-01/B/kdp/verify",3,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("FA - Laporan LPI","FA - Laporan LPI",'PP-GK-01-b-lpi-report',"/PP-GK-01/B/fa/lpi",4,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("KDP - Sokongan Permohonan","KDP - Sokongan Permohonan",'PP-GK-01-b-kdp-support',"/PP-GK-01/B/kdp/support",5,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("PPW - Sokongan Permohonan","PPW- Sokongan Permohonan",'PP-GK-01-b-ppw-support',"/PP-GK-01/B/ppw/support",6,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("FAN - Semakan Permohonan","FAN - Semakan Permohonan",'PP-GK-01-b-fan-list',"/PP-GK-01/B/fan/list",7,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("KCSPT - Sokongan Permohonan","KCSPT - Sokongan Permohonan",'PP-GK-01-b-kcspt-support',"/PP-GK-01/B/kcspt/support",8,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    // Module::seedChild("PPN - Sokongan Permohonan","PPN - Sokongan Permohonan",'PP-GK-01-b-ppn-support',"/PP-GK-01/B/ppn/support",9,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("PPN - Keputusan Permohonan","PPN- Keputusan Permohonan",'PP-GK-01-b-ppn-decision',"/PP-GK-01/B/ppn/decision",10,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("PPL - Semakan Rayuan","PPL - Semakan Rayuan",'PP-GK-01-b-ppl-appeal',"/PP-GK-01/B/ppl/appeal",11,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("KCL - Sokongan Rayuan","KCL - Sokongan Rayuan",'PP-GK-01-b-kcl-appeal',"/PP-GK-01/B/kcl/appeal",12,"Ganti Kulit Zon B/C/C2/MPPI/SKL");
    Module::seedChild("PK - Keputusan Rayuan","PK - Keputusan Rayuan",'PP-GK-01-b-pk-decision',"/PP-GK-01/B/pk/decision",13,"Ganti Kulit Zon B/C/C2/MPPI/SKL");



// SKIN TYPE @ Jenis Kulit

CodeMaster::seed("skin_type","1","Besi","Besi",1);
CodeMaster::seed("skin_type","2","Gentian Kaca","Gentian Kaca",2);
CodeMaster::seed("skin_type","3","Kayu","Kayu",3);

// END SKIN TYPE @ jenis kulit

// ITEM 

CodeMaster::seed("item","1","Peralatan Mekanikal","Peralatan Mekanikal",1);
CodeMaster::seed("item","2","Tangguk Bergalah","Tangguk Bergalah",2);

//END ITEM

// engine brand

CodeMaster::seed("engine_brand","1","Yamaha","Yamaha",1);
CodeMaster::seed("engine_brand","2","Tangguk Bergalah","Tangguk Bergalah",2);

// END engine brand

// Jenis Enjin

CodeMaster::seed("engine_type","1","Enjin 2-lejang Luarboard","Enjin 2-lejang Luarboard",1);
CodeMaster::seed("engine_type","2","Enjin Diesel Inboard","Enjin Diesel Inboard",2);

// End Jenis Enjin

// Jenis Vesel 

CodeMaster::seed("vessel_type","Baru","Vesel Bina Baru","Vesel Bina Baru",1);
CodeMaster::seed("vessel_type","Terpakai","Vesel Terpakai","Vesel Terpakai",2);

// End Jenis Vessel

//application reason

CodeMaster::seed("application_reason", "karam", "Vesel lama sudah karam di laut.", "Vesel lama sudah karam di laut.", 1);
CodeMaster::seed("application_reason", "uzur", "Vesel lama terlalu uzur.", "Vesel lama terlalu uzur.", 2);
CodeMaster::seed("application_reason", "buruk", "Vesel lama sudah buruk dan tidak layak layar lagi.", "Vesel lama sudah buruk dan tidak layak layar lagi.", 3);
CodeMaster::seed("application_reason", "tahanan", "Vesel lama ditahan pihak berkuasa luar negara.", "Vesel lama ditahan pihak berkuasa luar negara.", 4);
CodeMaster::seed("application_reason", "musnah", "Vesel lama sudah musnah terbakar.", "Vesel lama sudah musnah terbakar.", 5);
CodeMaster::seed("application_reason", "bot_kargo", "Dijadikan bot kargo.", "Dijadikan bot kargo.", 6);
CodeMaster::seed("application_reason", "hilang", "Vesel lama telah hilang.", "Vesel lama telah hilang.", 7);

//end application reason

// =================== PP-GK-01-A =================

//USER
CodeMaster::seed('GK_A_application_status','USER_DRAF','DRAF','DRAF',1);
CodeMaster::seed('GK_A_application_status','USER_HANTAR','PERMOHONAN DITERIMA','PERMOHONAN DIHANTAR',2);
CodeMaster::seed('GK_A_application_status','USER_HANTAR_RAYUAN','PERMOHONAN RAYUAN DITERIMA','PERMOHONAN RAYUAN DIHANTAR',3);
CodeMaster::seed('GK_A_application_status','USER_HANTAR_SARAWAK_RAYUAN','PERMOHONAN RAYUAN DIHANTAR','PERMOHONAN RAYUAN DIHANTAR',4);

//FA
CodeMaster::seed('GK_A_application_status','FA_LENGKAP','PERMOHONAN LENGKAP - PERINGKAT DAERAH', 'Proses permohonan peringkat daerah',5);
CodeMaster::seed('GK_A_application_status','FA_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP - PERINGKAT DAERAH','Proses permohonan peringkat daerah',6);
CodeMaster::seed('GK_A_application_status','FA_PATUH_SYARAT','PEMERIKSAAN MEMATUHI SYARAT - PERINGKAT DAERAH','Proses permohonan peringkat daerah',7);
CodeMaster::seed('GK_A_application_status','FA_TIDAK_PATUH_SYARAT','PEMERIKSAAN TIDAK MEMATUHI SYARAT - PERINGKAT DAERAH','Proses permohonan peringkat daerah',8);

CodeMaster::seed('GK_A_application_status','FA_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP - PERINGKAT DAERAH', 'Proses rayuan peringkat daerah',9);
CodeMaster::seed('GK_A_application_status','FA_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP - PERINGKAT DAERAH','Proses rayuan peringkat daerah',10);

//KDP 
CodeMaster::seed('GK_A_application_status','KDP_SAH_PEMERIKSAAN','PEMERIKSAAN DISAHKAN - PERINGKAT DAERAH','Proses permohonan peringkat daerah',15);
CodeMaster::seed('GK_A_application_status','KDP_TIDAK_SAH_PEMERIKSAAN','PEMERIKSAAN TIDAK SAH - PERINGKAT DAERAH','Proses permohonan peringkat daerah',15);
CodeMaster::seed('GK_A_application_status','KDP_SOKONG','PERMOHONAN DISOKONG - PERINGKAT DAERAH', 'Proses permohonan peringkat daerah',11);
CodeMaster::seed('GK_A_application_status','KDP_TIDAK_SOKONG','TIDAK DISOKONG - PERINGKAT DAERAH','Proses permohonan peringkat daerah',13);
CodeMaster::seed('GK_A_application_status','KDP_TIDAK_LENGKAP','TIDAK LENGKAP - PERINGKAT DAERAH','Proses permohonan peringkat daerah',14);
CodeMaster::seed('GK_A_application_status','KDP_LULUS','PERMOHONAN DILULUSKAN', 'PERMOHONAN DILULUSKAN',19);
CodeMaster::seed('GK_A_application_status','KDP_TIDAK_LULUS','PERMOHONAN TIDAK LULUS','PERMOHONAN TIDAK LULUS',20);

CodeMaster::seed('GK_A_application_status','KDP_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG - PERINGKAT DAERAH', 'Proses rayuan peringkat daerah',16);
CodeMaster::seed('GK_A_application_status','KDP_TIDAK_SOKONG_RAYUAN','RAYUAN TIDAK DISOKONG - PERINGKAT DAERAH','Proses rayuan peringkat daerah',17);
CodeMaster::seed('GK_A_application_status','KDP_TIDAK_LENGKAP_RAYUAN','RAYUAN TIDAK LENGKAP - PERINGKAT DAERAH','Proses rayuan peringkat daerah',18);

//PPW
CodeMaster::seed('GK_A_application_status','PPW_LULUS_RAYUAN','PERMOHONAN RAYUAN DILULUSKAN', 'PERMOHONAN RAYUAN DILULUSKAN',19);
CodeMaster::seed('GK_A_application_status','PPW_TIDAK_LULUS_RAYUAN','PERMOHONAN RAYUAN TIDAK LULUS - PERINGKAT NEGERI','PERMOHONAN RAYUAN TIDAK LULUS',20);

//KCSPT
CodeMaster::seed('GK_A_application_status','KCSPT_SOKONG_RAYUAN','PERMOHONAN RAYUAN SOKONG - PERINGKAT NEGERI', 'Proses rayuan peringkat negeri',21);
CodeMaster::seed('GK_A_application_status','KCSPT_TIDAK_SOKONG_RAYUAN','PERMOHONAN RAYUAN TIDAK SOKONG - PERINGKAT NEGERI','Proses rayuan peringkat negeri',22);

//PPN
CodeMaster::seed('GK_A_application_status','PPN_LULUS_RAYUAN','PERMOHONAN RAYUAN DILULUSKAN', 'PERMOHONAN RAYUAN DILULUSKAN',23);
CodeMaster::seed('GK_A_application_status','PPN_TIDAK_LULUS_RAYUAN','RAYUAN TIDAK DILULUSKAN - PERINGKAT NEGERI','PERMOHONAN RAYUAN TIDAK LULUS',24);

// =================== END PP-GK-01-A =================


// =================== PP-GK-01-B =================

//USER
CodeMaster::seed('GK_B_application_status','USER_DRAF','DRAF','DRAF',1);
CodeMaster::seed('GK_B_application_status','USER_HANTAR','PERMOHONAN DITERIMA','PERMOHONAN DIHANTAR',2);
CodeMaster::seed('GK_B_application_status','USER_HANTAR_RAYUAN','PERMOHONAN RAYUAN DITERIMA','PERMOHONAN RAYUAN DIHANTAR',3);
CodeMaster::seed('GK_B_application_status','USER_HANTAR_SARAWAK_RAYUAN','PERMOHONAN RAYUAN DIHANTAR','PERMOHONAN RAYUAN DIHANTAR',4);

//FA
CodeMaster::seed('GK_B_application_status','FA_LENGKAP','PERMOHONAN LENGKAP - PERINGKAT DAERAH', 'Proses permohonan peringkat daerah',5);
CodeMaster::seed('GK_B_application_status','FA_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP - PERINGKAT DAERAH','Proses permohonan peringkat daerah',6);
CodeMaster::seed('GK_B_application_status','FA_PATUH_SYARAT','PEMERIKSAAN MEMATUHI SYARAT - PERINGKAT DAERAH','Proses permohonan peringkat daerah',7);
CodeMaster::seed('GK_B_application_status','FA_TIDAK_PATUH_SYARAT','PEMERIKSAAN TIDAK MEMATUHI SYARAT - PERINGKAT DAERAH','Proses permohonan peringkat daerah',8);

//KDP 
CodeMaster::seed('GK_B_application_status','KDP_SAH_PEMERIKSAAN','PEMERIKSAAN DISAHKAN - PERINGKAT DAERAH','Proses permohonan peringkat daerah',15);
CodeMaster::seed('GK_B_application_status','KDP_TIDAK_SAH_PEMERIKSAAN','PEMERIKSAAN TIDAK SAH - PERINGKAT DAERAH','Proses permohonan peringkat daerah',15);
CodeMaster::seed('GK_B_application_status','KDP_SOKONG','PERMOHONAN DISOKONG - PERINGKAT DAERAH', 'Proses permohonan peringkat daerah',11);
CodeMaster::seed('GK_B_application_status','KDP_SOKONG_SARAWAK','PERMOHONAN DISOKONG - PERINGKAT DAERAH', 'Proses permohonan peringkat daerah',11);
CodeMaster::seed('GK_B_application_status','KDP_TIDAK_SOKONG','TIDAK DISOKONG - PERINGKAT DAERAH','Proses permohonan peringkat daerah',13);
CodeMaster::seed('GK_B_application_status','KDP_TIDAK_LENGKAP','TIDAK LENGKAP - PERINGKAT DAERAH','Proses permohonan peringkat daerah',14);

//PPW
CodeMaster::seed('GK_B_application_status','PPW_SOKONG','PERMOHONAN DISOKONG - PERINGKAT NEGERI', 'Proses permohonan peringkat negeri',19);
CodeMaster::seed('GK_B_application_status','PPW_TIDAK_SOKONG','PERMOHONAN TIDAK SOKONG - PERINGKAT NEGERI','Proses permohonan peringkat negeri',20);

//FAN
CodeMaster::seed('GK_B_application_status','FAN_LENGKAP','PERMOHONAN LENGKAP - PERINGKAT NEGERI', 'Proses permohonan peringkat negeri',19);
CodeMaster::seed('GK_B_application_status','FAN_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP - PERINGKAT NEGERI','Proses permohonan peringkat negeri',20);
CodeMaster::seed('GK_B_application_status','FAN_TIDAK_LENGKAP_SARAWAK','PERMOHONAN TIDAK LENGKAP - PERINGKAT NEGERI','Proses permohonan peringkat negeri',20);

//KCSPT
CodeMaster::seed('GK_B_application_status','KCSPT_SOKONG','PERMOHONAN SOKONG - PERINGKAT NEGERI', 'Proses permohonan peringkat negeri',21);
CodeMaster::seed('GK_B_application_status','KCSPT_TIDAK_SOKONG','PERMOHONAN TIDAK SOKONG - PERINGKAT NEGERI','Proses permohonan peringkat negeri',22);

//PPN
CodeMaster::seed('GK_B_application_status','PPN_SOKONG','PERMOHONAN DISOKONG - PERINGKAT NEGERI', 'Proses permohonan peringkat negeri',23);
CodeMaster::seed('GK_B_application_status','PPN_TIDAK_SOKONG','PERMOHONAN TIDAK SOKONG - PERINGKAT NEGERI','Proses permohonan peringkat negeri',24);
CodeMaster::seed('GK_B_application_status','PPN_LULUS','PERMOHONAN DILULUSKAN', 'PERMOHONAN DILULUSKAN',23);
CodeMaster::seed('GK_B_application_status','PPN_TIDAK_LULUS','PERMOHONAN TIDAK LULUS - PERINGKAT NEGERI','PERMOHONAN TIDAK LULUS',24);

//PPL
CodeMaster::seed('GK_B_application_status','PPL_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG - PERINGKAT NEGERI', 'Proses permohonan peringkat negeri',23);
CodeMaster::seed('GK_B_application_status','PPL_TIDAK_SOKONG_RAYUAN','PERMOHONAN RAYUAN TIDAK SOKONG - PERINGKAT NEGERI','Proses permohonan peringkat negeri',24);

//KCL
CodeMaster::seed('GK_B_application_status','KCL_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG - PERINGKAT NEGERI', 'Proses permohonan peringkat negeri',23);
CodeMaster::seed('GK_B_application_status','KCL_TIDAK_SOKONG_RAYUAN','RAYUAN TIDAK SOKONG - PERINGKAT NEGERI','Proses permohonan peringkat negeri',24);

//PK
CodeMaster::seed('GK_B_application_status','PK_LULUS_RAYUAN','PERMOHONAN RAYUAN DILULUSKAN', 'PERMOHONAN RAYUAN DILULUSKAN',23);
CodeMaster::seed('GK_B_application_status','PK_TIDAK_LULUS_RAYUAN','PERMOHONAN RAYUAN TIDAK LULUS - PERINGKAT NEGERI','PERMOHONAN RAYUAN TIDAK LULUS',24);

// =================== END PP-GK-01-B =================