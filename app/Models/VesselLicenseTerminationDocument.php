<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class VesselLicenseTerminationDocument extends Model
{
    use HasUuids;

    protected $table = 'vessel_license_termination_documents';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['termination_id','doc_type','file_path','original_name','size_bytes'];

    public function termination() {
        return $this->belongsTo(\App\Models\VesselLicenseTermination::class, 'termination_id');
    }
}
