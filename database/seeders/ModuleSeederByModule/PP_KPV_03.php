<?php
namespace Database\Seeders\ModuleSeederByModule;

use App\Models\Systems\Module;
use App\Models\CodeMaster;
use App\Models\User;
use App\Models\Vessel;
use App\Models\Entity;
use App\Models\ProfileUser;
use DB;

//12 - Permohonan Lesen Bina Baru & Terpakai
Module::seed("Lesen Vessel MPPI (Bina Baru)","Lesen Vessel MPPI (Bina Baru)","vessel-license-new",'/vessel/license/new', 'fas fa-address-card',12,true);
    Module::seedChild('Borang Permohonan', 'Application Form', 'vessel-license-new-form', '/vessel/license/new', 1, 'Lesen Vessel MPPI (Bina Baru)');
    Module::seedChild("FA - Semakan Permohonan","FA - Semakan Permohonan",'fa-vessel-new-list',"/fa/vessel/new/list",2,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("FA - Semakan Rayuan","FA - Semakan Rayuan",'fa-vessel-new-appeal-list',"/fa/vessel/new/appeal",3,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KDP - Sokongan Permohonan","KDP - Sokongan Permohonan",'kdp-vessel-new-support',"/kdp/vessel/new/support",4,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KDP - Sokongan Rayuan","KDP - Sokongan Rayuan Vesel",'kdp-vessel-new-suport-appeal',"/kdp/vessel/new/appeal",5,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KCSPT - Semakan Permohonan","KCSPT - Semakan Permohonan",'kcspt-vessel-new-review',"/kcspt/vessel/new/review",6,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KCSPT - Semakan Rayuan","KCSPT - Semakan Rayuan",'kcspt-vessel-new-appeal',"/kcspt/vessel/new/appeal",7,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPN - Sokongan Permohonan","PPN - Sokongan Permohonan",'ppn-vessel-new-support',"/ppn/vessel/new/support",8,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPN - Sokongan Rayuan","PPN - Sokongan Rayuan",'ppn-vessel-new-appeal',"/ppn/vessel/new/appeal",9,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPW - Semakan Permohonan","PPW - Semakan Permohonan",'ppw-vessel-new-review',"/ppw/vessel/new/review",10,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPW - Semakan Rayuan","PPW - Semakan Rayuan",'ppw-vessel-new-appeal',"/ppw/vessel/new/appeal",11,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPL - Semakan Permohonan","PPL - Semakan Permohonan",'ppl-vessel-new-review',"/ppl/vessel/new/review",12,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPL - Semakan Rayuan","PPL - Semakan Rayuan",'ppl-vessel-new-appeal',"/ppl/vessel/new/appeal",13,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPLD - Semakan Permohonan","PPLD - Semakan Permohonan",'ppld-vessel-new-review',"/ppld/vessel/new/review",14,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PPLD - Semakan Rayuan","PPLD - Semakan Rayuan",'ppld-vessel-new-appeal',"/ppld/vessel/new/appeal",15,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KCL - Sokongan Permohonan","KCL - Sokongan Permohonan",'kcl-vessel-new-support',"/kcl/vessel/new/support",16,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KCL - Sokongan Rayuan","KCL - Sokongan Rayuan",'kcl-vessel-new-appeal',"/kcl/vessel/new/appeal",17,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KCLD - Sokongan Permohonan","KCLD - Sokongan Permohonan",'kcld-vessel-new-support',"/kcld/vessel/new/support",18,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("KCLD - Sokongan Rayuan","KCLD - Sokongan Rayuan",'kcld-vessel-new-appeal',"/kcld/vessel/new/appeal",19,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PK - Sokongan Permohonan","PK - Sokongan Permohonan",'pk-vessel-new-support',"/pk/vessel/new/support",20,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PK - Sokongan Rayuan","PK - Sokongan Rayuan",'pk-vessel-new-appeal',"/pk/vessel/new/appeal",21,"Lesen Vessel MPPI (Bina Baru)" );
    Module::seedChild("PK - Keputusan Permohonan","PK - Keputusan Permohonan",'pk-vessel-new-decision',"/pk/vessel/new/decision",22,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PK - Keputusan Rayuan","PK - Keputusan Rayuan",'pk-vessel-new-decision-appeal',"/pk/vessel/new/decision/appeal", 23,"Lesen Vessel MPPI (Bina Baru)");
    Module::seedChild("PK - Laporan Permohonan","PK - Laporan Permohonan",'pk-vessel-new-report',"/pk/vessel/new/laporan",24,"Lesen Vessel MPPI (Bina Baru)");

Module::seed("Lesen Vessel MPPI (Terpakai)","Lesen Vessel MPPI (Terpakai)","vessel-license-used",'/vessel/license/used', 'fas fa-address-card',13,true);
    Module::seedChild('Borang Permohonan', 'Application Form', 'vessel-license-used-form', '/vessel/license/used', 1, 'Lesen Vessel MPPI (Terpakai)');
    Module::seedChild("FA - Semakan Permohonan","FA - Semakan Permohonan",'fa-vessel-used-list',"/fa/vessel/used/list",2,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("FA - Laporan LPI","FA - Laporan LPI",'fa-vessel-used-lpi-report',"/fa/vessel/used/lpi",3,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("FA - Semakan Rayuan","FA - Semakan Rayuan",'fa-vessel-used-appeal-list',"/fa/vessel/used/appeal",4,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KDP - Pengesahan Pemeriksaan","KDP - Pengesahan Pemeriksaan",'kdp-vessel-used-verify',"/kdp/vessel/used/verify",5,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KDP - Sokongan Permohonan","KDP - Sokongan Permohonan",'kdp-vessel-used-support',"/kdp/vessel/used/support",6,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KDP - Sokongan Rayuan","KDP - Sokongan Rayuan",'kdp-vessel-used-suport-appeal',"/kdp/vessel/used/appeal",7,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KCSPT - Semakan Permohonan","KCSPT - Semakan Permohonan",'kcspt-vessel-used-review',"/kcspt/vessel/used/review",8,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KCSPT - Semakan Rayuan","KCSPT - Semakan Rayuan",'kcspt-vessel-used-appeal',"/kcspt/vessel/used/appeal",9,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPN - Sokongan Permohonan","PPN - Sokongan Permohonan",'ppn-vessel-used-support',"/ppn/vessel/used/support",10,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPN - Sokongan Rayuan","PPN - Sokongan Rayuan",'ppn-vessel-used-appeal',"/ppn/vessel/used/appeal",11,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPW - Semakan Permohonan","PPW - Semakan Permohonan",'ppw-vessel-used-review',"/ppw/vessel/used/review",12,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPW - Semakan Rayuan","PPW - Semakan Rayuan",'ppw-vessel-used-appeal',"/ppw/vessel/used/appeal",13,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPL - Semakan Permohonan","PPL - Semakan Permohonan",'ppl-vessel-used-review',"/ppl/vessel/used/review",14,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPL - Semakan Rayuan","PPL - Semakan Rayuan",'ppl-vessel-used-appeal',"/ppl/vessel/used/appeal",15,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPLD - Semakan Permohonan","PPLD - Semakan Permohonan",'ppld-vessel-used-review',"/ppld/vessel/used/review",16,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PPLD - Semakan Rayuan","PPLD - Semakan Rayuan",'ppld-vessel-used-appeal',"/ppld/vessel/used/appeal",17,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KCL - Sokongan Permohonan","KCL - Sokongan Permohonan",'kcl-vessel-used-support',"/kcl/vessel/used/support",18,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KCL - Sokongan Rayuan","KCL - Sokongan Rayuan",'kcl-vessel-used-appeal',"/kcl/vessel/used/appeal",19,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KCLD - Sokongan Permohonan","KCLD - Sokongan Permohonan",'kcld-vessel-used-support',"/kcld/vessel/used/support",20,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("KCLD - Sokongan Rayuan","KCLD - Sokongan Rayuan",'kcld-vessel-used-appeal',"/kcld/vessel/used/appeal",21,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PK - Sokongan Permohonan","PK - Sokongan Permohonan",'pk-vessel-used-support',"/pk/vessel/used/support",22,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PK - Sokongan Rayuan","PK - Sokongan Rayuan",'pk-vessel-used-appeal',"/pk/vessel/used/appeal",23,"Lesen Vessel MPPI (Terpakai)" );
    Module::seedChild("PK - Keputusan Permohonan","PK - Keputusan Permohonan",'pk-vessel-used-decision',"/pk/vessel/used/decision",24,"Lesen Vessel MPPI (Terpakai)");
    Module::seedChild("PK - Keputusan Rayuan","PK - Keputusan Rayuan",'pk-vessel-used-decision-appeal',"/pk/vessel/used/decision/appeal",25,"Lesen Vessel MPPI (Terpakai)");
    // Module::seedChild("PK - Laporan Permohonan","PK - Laporan Permohonan",'pk-vessel-used-report',"/pk/vessel/used/laporan",26,"Lesen Vessel MPPI (Terpakai)");



// =================== Lesen Vesel MPPI (Bina Baru) =================

//USER
CodeMaster::seed('vessel_new_license_application_status','USER_DRAF','DRAF','DRAF',1);
CodeMaster::seed('vessel_new_license_application_status','USER_HANTAR','PERMOHONAN DIHANTAR','PERMOHONAN DIHANTAR',2);
CodeMaster::seed('vessel_new_license_application_status','USER_HANTAR_RAYUAN','PERMOHONAN RAYUAN DIHANTAR','PERMOHONAN RAYUAN DIHANTAR',26);
CodeMaster::seed('vessel_new_license_application_status','USER_HANTAR_SARAWAK_RAYUAN','PERMOHONAN RAYUAN DIHANTAR','PERMOHONAN RAYUAN DIHANTAR',26);

//FA
CodeMaster::seed('vessel_new_license_application_status','FA_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat daerah',3);
CodeMaster::seed('vessel_new_license_application_status','FA_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat daerah',4);

CodeMaster::seed('vessel_new_license_application_status','FA_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses rayuan peringkat daerah',27);
CodeMaster::seed('vessel_new_license_application_status','FA_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses rayuan tidak lengkap',28);

//KDP 
CodeMaster::seed('vessel_new_license_application_status','KDP_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat daerah',5);
CodeMaster::seed('vessel_new_license_application_status','KDP_SARAWAK_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat daerah',6);  
CodeMaster::seed('vessel_new_license_application_status','KDP_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat daerah',7);
CodeMaster::seed('vessel_new_license_application_status','KDP_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat daerah',8);

CodeMaster::seed('vessel_new_license_application_status','KDP_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat daerah',29);
CodeMaster::seed('vessel_new_license_application_status','KDP_TIDAK_SOKONG_RAYUAN','RAYUAN TIDAK DISOKONG','Proses permohonan peringkat daerah',30);
CodeMaster::seed('vessel_new_license_application_status','KDP_TIDAK_LENGKAP_RAYUAN','RAYUAN TIDAK LENGKAP','Proses permohonan peringkat daerah',31);


//PPW
CodeMaster::seed('vessel_new_license_application_status','PPW_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat negeri',9);
CodeMaster::seed('vessel_new_license_application_status','PPW_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat negeri',10);

CodeMaster::seed('vessel_new_license_application_status','PPW_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat negeri',32);
CodeMaster::seed('vessel_new_license_application_status','PPW_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat negeri',33);


//KCSPT
CodeMaster::seed('vessel_new_license_application_status','KCSPT_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat negeri',11);
CodeMaster::seed('vessel_new_license_application_status','KCSPT_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat negeri',12);

CodeMaster::seed('vessel_new_license_application_status','KCSPT_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat negeri',34);
CodeMaster::seed('vessel_new_license_application_status','KCSPT_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat negeri',35);


//PPN
CodeMaster::seed('vessel_new_license_application_status','PPN_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat negeri',13);
CodeMaster::seed('vessel_new_license_application_status','PPN_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat negeri',14);
CodeMaster::seed('vessel_new_license_application_status','PPN_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat negeri',15);

CodeMaster::seed('vessel_new_license_application_status','PPN_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat negeri',36);
CodeMaster::seed('vessel_new_license_application_status','PPN_TIDAK_SOKONG_RAYUAN','RAYUAN TIDAK DISOKONG','Proses permohonan peringkat negeri',37);
CodeMaster::seed('vessel_new_license_application_status','PPN_TIDAK_LENGKAP_RAYUAN','RAYUAN TIDAK LENGKAP','Proses permohonan peringkat negeri',38);

//PPL
CodeMaster::seed('vessel_new_license_application_status','PPL_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat daerah',16);
CodeMaster::seed('vessel_new_license_application_status','PPL_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat daerah',17);

CodeMaster::seed('vessel_new_license_application_status','PPL_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat daerah',39);
CodeMaster::seed('vessel_new_license_application_status','PPL_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat daerah',40);

//KCL
CodeMaster::seed('vessel_new_license_application_status','KCL_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat daerah',18);
CodeMaster::seed('vessel_new_license_application_status','KCL_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat daerah',19);
CodeMaster::seed('vessel_new_license_application_status','KCL_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat daerah',20);

CodeMaster::seed('vessel_new_license_application_status','KCL_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat daerah',41);
CodeMaster::seed('vessel_new_license_application_status','KCL_TIDAK_SOKONG_RAYUAN','TIDAK RAYUAN DISOKONG','Proses permohonan peringkat daerah',42);
CodeMaster::seed('vessel_new_license_application_status','KCL_TIDAK_LENGKAP_RAYUAN','TIDAK RAYUAN LENGKAP','Proses permohonan peringkat daerah',43);

//PK
CodeMaster::seed('vessel_new_license_application_status','PK_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat ibu pejabat',21);
CodeMaster::seed('vessel_new_license_application_status','PK_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat ibu pejabat',22);
CodeMaster::seed('vessel_new_license_application_status','PK_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat ibu pejabat',23);

CodeMaster::seed('vessel_new_license_application_status','PK_LULUS','PERMOHONAN DILULUSKAN', 'PERMOHONAN DILULUSKAN',order: 24);
CodeMaster::seed('vessel_new_license_application_status','PK_TIDAK_LULUS','TIDAK DILULUSKAN','PERMOHONAN TIDAK DILULUSKAN',25);


CodeMaster::seed('vessel_new_license_application_status','PK_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat ibu pejabat',44);
CodeMaster::seed('vessel_new_license_application_status','PK_TIDAK_SOKONG_RAYUAN','TIDAK RAYUAN DISOKONG','Proses permohonan peringkat ibu pejabat',45);
CodeMaster::seed('vessel_new_license_application_status','PK_TIDAK_LENGKAP_RAYUAN','TIDAK RAYUAN LENGKAP','Proses permohonan peringkat ibu pejabat',46);

CodeMaster::seed('vessel_new_license_application_status','PK_LULUS_RAYUAN','PERMOHONAN RAYUAN DILULUSKAN', 'PERMOHONAN RAYUAN DILULUSKAN',47);
CodeMaster::seed('vessel_new_license_application_status','PK_TIDAK_LULUS_RAYUAN','RAYUAN TIDAK DILULUSKAN','RAYUAN TIDAK DILULUSKAN',48);

// =================== END Lesen Vesel MPPI (Bina Baru) =================


// =================== Lesen Vesel MPPI (Terpakai) =================

//USER
CodeMaster::seed('vessel_used_license_application_status','USER_DRAF','DRAF','DRAF',1);
CodeMaster::seed('vessel_used_license_application_status','USER_HANTAR','PERMOHONAN DIHANTAR','PERMOHONAN DIHANTAR',2);
CodeMaster::seed('vessel_used_license_application_status','USER_HANTAR_RAYUAN','PERMOHONAN RAYUAN DIHANTAR','PERMOHONAN RAYUAN DIHANTAR',26);
CodeMaster::seed('vessel_used_license_application_status','USER_HANTAR_SARAWAK_RAYUAN','PERMOHONAN RAYUAN DIHANTAR','PERMOHONAN RAYUAN DIHANTAR',26);

//FA
CodeMaster::seed('vessel_used_license_application_status','FA_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat daerah',3);
CodeMaster::seed('vessel_used_license_application_status','FA_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat daerah',4);
CodeMaster::seed('vessel_used_license_application_status','FA_PATUH_SYARAT','PEMERIKSAAN MEMATUHI SYARAT','Proses permohonan peringkat daerah',4);
CodeMaster::seed('vessel_used_license_application_status','FA_TIDAK_PATUH_SYARAT','PEMERIKSAAN TIDAK MEMATUHI SYARAT','Proses permohonan peringkat daerah',4);

CodeMaster::seed('vessel_used_license_application_status','FA_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat daerah',27);
CodeMaster::seed('vessel_used_license_application_status','FA_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat daerah',28);

//KDP 
CodeMaster::seed('vessel_used_license_application_status','KDP_SOKONG','PERMOHONAN DISOKONG', 'Hadir Pemeriksaan Vesel',5);
CodeMaster::seed('vessel_used_license_application_status','KDP_SARAWAK_SOKONG','PERMOHONAN DISOKONG', 'Hadir Pemeriksaan Vesel',6);  
CodeMaster::seed('vessel_used_license_application_status','KDP_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat daerah',7);
CodeMaster::seed('vessel_used_license_application_status','KDP_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat daerah',8);
CodeMaster::seed('vessel_used_license_application_status','KDP_SAHKAN_PEMERIKSAAN','PEMERIKSAAN DISAHKAN','Proses permohonan peringkat daerah',8);

CodeMaster::seed('vessel_used_license_application_status','KDP_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat daerah',29);
CodeMaster::seed('vessel_used_license_application_status','KDP_TIDAK_SOKONG_RAYUAN','RAYUAN TIDAK DISOKONG','Proses permohonan peringkat daerah',30);
CodeMaster::seed('vessel_used_license_application_status','KDP_TIDAK_LENGKAP_RAYUAN','RAYUAN TIDAK LENGKAP','Proses permohonan peringkat daerah',31);


//PPW
CodeMaster::seed('vessel_used_license_application_status','PPW_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat negeri',9);
CodeMaster::seed('vessel_used_license_application_status','PPW_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat negeri',10);

CodeMaster::seed('vessel_used_license_application_status','PPW_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat negeri',32);
CodeMaster::seed('vessel_used_license_application_status','PPW_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat negeri',33);


//KCSPT
CodeMaster::seed('vessel_used_license_application_status','KCSPT_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat negeri',11);
CodeMaster::seed('vessel_used_license_application_status','KCSPT_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat negeri',12);

CodeMaster::seed('vessel_used_license_application_status','KCSPT_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat negeri',34);
CodeMaster::seed('vessel_used_license_application_status','KCSPT_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat negeri',35);


//PPN
CodeMaster::seed('vessel_used_license_application_status','PPN_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat negeri',13);
CodeMaster::seed('vessel_used_license_application_status','PPN_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat negeri',14);
CodeMaster::seed('vessel_used_license_application_status','PPN_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat negeri',15);

CodeMaster::seed('vessel_used_license_application_status','PPN_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat negeri',36);
CodeMaster::seed('vessel_used_license_application_status','PPN_TIDAK_SOKONG_RAYUAN','RAYUAN TIDAK DISOKONG','Proses permohonan peringkat negeri',37);
CodeMaster::seed('vessel_used_license_application_status','PPN_TIDAK_LENGKAP_RAYUAN','RAYUAN TIDAK LENGKAP','Proses permohonan peringkat negeri',38);

//PPL
CodeMaster::seed('vessel_used_license_application_status','PPL_LENGKAP','PERMOHONAN LENGKAP', 'Proses permohonan peringkat daerah' ,16);
CodeMaster::seed('vessel_used_license_application_status','PPL_TIDAK_LENGKAP','PERMOHONAN TIDAK LENGKAP','Proses permohonan peringkat daerah',17);

CodeMaster::seed('vessel_used_license_application_status','PPL_LENGKAP_RAYUAN','PERMOHONAN RAYUAN LENGKAP', 'Proses permohonan peringkat daerah',39);
CodeMaster::seed('vessel_used_license_application_status','PPL_TIDAK_LENGKAP_RAYUAN','PERMOHONAN RAYUAN TIDAK LENGKAP','Proses permohonan peringkat daerah',40);

//KCL
CodeMaster::seed('vessel_used_license_application_status','KCL_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat daerah',18);
CodeMaster::seed('vessel_used_license_application_status','KCL_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat daerah',19);
CodeMaster::seed('vessel_used_license_application_status','KCL_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat daerah',20);

CodeMaster::seed('vessel_used_license_application_status','KCL_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat daerah',41);
CodeMaster::seed('vessel_used_license_application_status','KCL_TIDAK_SOKONG_RAYUAN','TIDAK RAYUAN DISOKONG','Proses permohonan peringkat daerah',42);
CodeMaster::seed('vessel_used_license_application_status','KCL_TIDAK_LENGKAP_RAYUAN','TIDAK RAYUAN LENGKAP','Proses permohonan peringkat daerah',43);

//PK
CodeMaster::seed('vessel_used_license_application_status','PK_SOKONG','PERMOHONAN DISOKONG', 'Proses permohonan peringkat ibu pejabat',21);
CodeMaster::seed('vessel_used_license_application_status','PK_TIDAK_SOKONG','TIDAK DISOKONG','Proses permohonan peringkat ibu pejabat',22);
CodeMaster::seed('vessel_used_license_application_status','PK_TIDAK_LENGKAP','TIDAK LENGKAP','Proses permohonan peringkat ibu pejabat',23);

CodeMaster::seed('vessel_used_license_application_status','PK_LULUS','PERMOHONAN DILULUSKAN', 'PERMOHONAN DILULUSKAN',24);
CodeMaster::seed('vessel_used_license_application_status','PK_TIDAK_LULUS','TIDAK DILULUSKAN','PERMOHONAN TIDAK DILULUSKAN',25);


CodeMaster::seed('vessel_used_license_application_status','PK_SOKONG_RAYUAN','PERMOHONAN RAYUAN DISOKONG', 'Proses permohonan peringkat ibu pejabat',44);
CodeMaster::seed('vessel_used_license_application_status','PK_TIDAK_SOKONG_RAYUAN','TIDAK RAYUAN DISOKONG','Proses permohonan peringkat ibu pejabat',45);
CodeMaster::seed('vessel_used_license_application_status','PK_TIDAK_LENGKAP_RAYUAN','TIDAK RAYUAN LENGKAP','Proses permohonan peringkat ibu pejabat',46);

CodeMaster::seed('vessel_used_license_application_status','PK_LULUS_RAYUAN','PERMOHONAN RAYUAN DILULUSKAN', 'PERMOHONAN RAYUAN DILULUSKAN',47);
CodeMaster::seed('vessel_used_license_application_status','PK_TIDAK_LULUS_RAYUAN','RAYUAN TIDAK DILULUSKAN','RAYUAN TIDAK DILULUSKAN',48);

// =================== END Lesen Vesel MPPI (Terpakai) =================


// CATEGORY OWNERSHIP 

CodeMaster::seed('category_ownership','1','Pemilikan Tunggal','Pemilikan Tunggal',1);
CodeMaster::seed('category_ownership','2','Perkongsian','Perkongsian',2);
CodeMaster::seed("category_ownership","3","Syarikat Sendirian Berhad","Syarikat Sendirian Berhad",3);

// END CATEGORY OWNERSHIP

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

// race
CodeMaster::seed('race', null, 'MELAYU', 'MELAYU', 1);
CodeMaster::seed('race', null, 'CINA', 'CINA', 2);
CodeMaster::seed('race', null, 'INDIA', 'INDIA', 3);
CodeMaster::seed('race', null, 'LAIN-LAIN', 'LAIN-LAIN', 4);


$username = '111111111111';
$admin = User::where('username', $username)->first();
if (!empty($admin)) {
    $admin->state_id = CodeMaster::getCodeMasterIdByTypeCode("state","01")[0];
    $admin->district = CodeMaster::getCodeMasterIdByTypeCode("district", "01")[0];
    $admin->address1 = 'Alamat 1';
    $admin->address2 = 'Alamat 2';
    $admin->address3 = 'Alamat 3';
    $admin->postcode = '12345';
    $admin->contact_number = '0123456789';
    $admin->mobile_contact_number = '0123456789';
    $admin->bumiputera_type = true;
    $admin->save();

    $vessel = Vessel::updateOrCreate(
    ['vessel_no'=>'1'],
    [
            'entity_id'=>Entity::inRandomOrder()->first()->id,
            'vessel_no'=>'1',
            'zone'  =>'c2',
            'start_date' => date('Y-01-01'),
            'end_date'   => date('Y-12-31'),
            'user_id'   => $admin->id,
            'is_active'=>true
        ]
    );

    $id = ProfileUser::updateOrCreate(
        ['user_id'=>$admin->id],
        [
            'user_id'=>$admin->id,
            'type_id'=>CodeMaster::inRandomOrder()->first()->id,
            'ref'=>$admin->username,
            'name'=>$admin->name,
            'email'=>$admin->email,
            'icno'=>$admin->username,
            'is_bumiputera'=>'1',
            'user_type'=>CodeMaster::inRandomOrder()->first()->id,
            'no_phone'=>$admin->contact_number
        ]
    );

    $affected = DB::table('profile_user_vessel')
        ->where('profile_user_id', $id->id)
        ->update([
            'vessel_id' => $vessel->id,
            'role'      => 'manager',
            'status'    => 'verified'
        ]);

    if ($affected === 0) {
        DB::table('profile_user_vessel')->insert([
            'profile_user_id' => $id->id,
            'vessel_id'       => $vessel->id,
            'role'            => 'manager',
            'status'          => 'verified'
        ]);
    }
}

