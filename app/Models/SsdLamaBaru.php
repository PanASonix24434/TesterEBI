<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SsdLamaBaru extends Model
{
    protected $table = 'application_tpu_ssd';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_application',
        'no_ssd_kpn_lama',
        'no_ssd_baru',
        'status_ambil',
    ]; 
}
