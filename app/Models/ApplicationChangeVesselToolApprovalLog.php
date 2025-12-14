<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationChangeVesselToolApprovalLog extends Model
{
    protected $table = 'application_change_vessel_tool_approval_log';

    protected $fillable = [
        'id_application',
        'user_id_pegawai',
        'ulasan_pegawai_penggesahan',
        'status_semakan_pegawai',
        'perakuan_permohonan',
		'id_log_pegawai',
        'created_at',
        'created_by',
    ]; 
}
