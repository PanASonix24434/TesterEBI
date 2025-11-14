<?php

namespace App\Models\SlpDomestik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class BuktiVesel extends Model
{
    use HasFactory;

    protected $table = 'slp_domestik_bukti_vesel';
    
    protected $fillable = [
        'application_id',
        'file_name',
        'file_path',
        'keterangan',
        'file_size',
        'uploaded_by',
    ];

    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'uploaded_by' => 'string',
    ];

    public function application()
    {
        return $this->belongsTo(SlpDomestikApplication::class, 'application_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}