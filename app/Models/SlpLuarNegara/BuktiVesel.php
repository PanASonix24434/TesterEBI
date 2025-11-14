<?php

namespace App\Models\SlpLuarNegara;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Traits\UuidKey;

class BuktiVesel extends Model
{
	use HasFactory, UuidKey;

	protected $table = 'slp_luar_negara_bukti_vesel';
	
	protected $keyType = 'string';
	public $incrementing = false;
	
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
		return $this->belongsTo(SlpLuarNegaraApplication::class, 'application_id');
	}

	public function uploadedBy()
	{
		return $this->belongsTo(User::class, 'uploaded_by');
	}
}

