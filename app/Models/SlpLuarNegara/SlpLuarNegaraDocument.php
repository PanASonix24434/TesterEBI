<?php

namespace App\Models\SlpLuarNegara;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidKey;

class SlpLuarNegaraDocument extends Model
{
	use HasFactory, UuidKey;

	protected $table = 'slp_luar_negara_documents';

	protected $keyType = 'string';
	public $incrementing = false;

	protected $fillable = [
		'application_id',
		'document_type',
		'document_label',
		'file_name',
		'file_path',
		'keterangan',
		'uploaded_by',
	];

	public function application()
	{
		return $this->belongsTo(SlpLuarNegaraApplication::class, 'application_id');
	}

	public function uploadedBy()
	{
		return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
	}
}

