<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class ApplicationSampan extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'applicant_id',

        // Tab "Bina Baru"
        'resit_pembelian_enjin',
        'resit_pembelian_bot',
        'nama_limbungan',

        // Tab "Terpakai"
        'dokumen_jual_beli',
        'nombor_vesel_terpakai',

        // Ukuran Dimensi Vessel (UDV)
        'panjang',
        'lebar',
        'dalam',
        'tanan',

        // Butiran Enjin
        'jenama',
        'model',
        'kuasa_kuda',
        'no_enjin',
        'turbo',
        'keadaan_enjin',
        'penandaan_pev',
        'no_pev',
        'tangki_minyak_unit',
        'tangki_minyak_liter',
        'generator_kk',
        'generator_kw',

        // FAD
        'fad_approval',
        'fad_comment',

        // Added for LPI form & status
        'status',
        'lpi_date',
        'updated_by',
    ];

    public function paymentReceiptItems()
    {
        return $this->hasMany(ApplicationSampanPaymentReceiptItem::class, 'application_id');
    }

    public function applicant()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedFad()
    {
        return $this->belongsTo(User::class, 'assigned_fad_id');
    }


    // public function allLpiReports() //return all
    // {
    //     return $this->hasMany(LPIReport::class);
    // }
    
    public function lpiReport() //return latest
    {
        return $this->hasOne(ApplicationSampanLpi::class, 'application_id');
    }

    public function logs()
    {
        return $this->hasMany(ApplicationSampanLog::class, 'application_id');
    }

    // public function latestLog()
    // {
    //     return $this->hasOne(ApplicationSampanLog::class, 'application_id')->latestOfMany();
    // }



}
