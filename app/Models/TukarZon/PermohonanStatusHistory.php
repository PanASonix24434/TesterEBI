<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermohonanStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_status_histories';

    protected $fillable = [
        'permohonan_id',
        'title',
        'status',
        'ulasan',
        'pelaku',
        'peranan',
        'negeri',
        'pejabat',
        'happened_at',
    ];

    protected $casts = [
        'happened_at' => 'datetime',
    ];

    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class);
    }
}

