<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselChangeApp extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_permohonan',
        'no_vesel',
        'status',
        'workflow_step',
        'workflow_negative',
        'tarikh_periksa_lpi',
        'no_rujukan',
        'justifikasi',
        'pangkalan',
        'no_pendaftaran_vesel',
        'ulasan',
        'nama_pemilik',
        'no_kp',
        'nama_permohonan',
        'tarikh_mohon',
        'dokumen',
        'support_documents',
        'pengesahan',
        'ssd_lesen_lama',
        'ssd_geran_lama',
        'resit_no',
        'resit_date',
        'resit_file',
        'resit_items',
        'pengesahan_bayaran',
        'ssd_lesen_baru',
        'ssd_geran_baru',
        'cetakan_pin',
        'ssd_kad_nelayan_baru',
    ];

    protected $casts = [
        'tarikh_periksa_lpi' => 'date',
        'tarikh_mohon' => 'date',
        'resit_date' => 'date',
    ];

    public function statuses()
    {
        return $this->hasMany(\App\Models\VesselChangeAppStatus::class, 'vessel_change_app_id');
    }

    // Helper for workflow step
    public function getWorkflowStep()
    {
        return $this->workflow_step;
    }

    public function setWorkflowStep($step)
    {
        $this->workflow_step = $step;
        $this->save();
    }

    // Remove assignee relationships
}
