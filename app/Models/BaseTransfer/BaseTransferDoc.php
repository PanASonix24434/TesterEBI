<?php

namespace App\Models\BaseTransfer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class BaseTransferDoc extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    const DOC_ORIGIN_BASE_SUP_LETTER = 'SURAT SOKONGAN PNK PANGKALAN ASAL';
    const DOC_NEW_BASE_SUP_LETTER = 'SURAT SOKONGAN PNK PANGKALAN BARU';
    const DOC_ADD_BASE_JUSTIFICATION_LETTER = 'SURAT JUSTIFIKASI PERMOHONAN PANGKALAN TAMBAHAN';
    const DOC_ADD_BASE_PERMISSION_LETTER = 'SURAT KEBENARAN PELABUHAN PANGKALAN TAMBAHAN';
    const DOC_ADD_BASE_DECISION_LETTER = 'SURAT KEPUTUSAN';
    const DOC_ALL = [
        self::DOC_ORIGIN_BASE_SUP_LETTER,
        self::DOC_NEW_BASE_SUP_LETTER,
        self::DOC_ADD_BASE_JUSTIFICATION_LETTER,
        self::DOC_ADD_BASE_PERMISSION_LETTER,
        self::DOC_ADD_BASE_DECISION_LETTER,
    ];

    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
    ];
}
