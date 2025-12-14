<?php

namespace App\Models\SlpLuarNegara;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidKey;

class SlpLuarNegaraApplication extends Model
{
	use HasFactory, UuidKey, SoftDeletes;

	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'slp_luar_negara_applications';

	/**
	 * The "type" of the primary key ID.
	 *
	 * @var string
	 */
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
		'user_id',
		'vessel_id',
		'reference_number',
		'nombor_siri_permit',
		'application_type',
		'tujuan_permohonan',
		'negeri_pangkalan_mula',
		'pangkalan_mula',
		'tarikh_dijangka_tiba',
		'negeri_pangkalan_akhir',
		'daerah_pangkalan_akhir',
		'pangkalan_akhir',
		'pemilik_vesel_syarikat',
		'warganegara',
		'tekong_name',
		'tekong_passport_ic',
		'tekong_nationality',
		'tekong_address1',
		'tekong_address2',
		'tekong_address3',
		'tekong_postcode',
		'tekong_city',
		'tekong_country',
		'tekong_state',
		'tekong_district',
		'tekong_document_path',
		'bilangan_kru',
		'kru_document_path',
		'perakuan',
		'crew_data',
		'catatan',
		'status_id',
		'current_stage',
		'current_assignee_id',
		'submitted_at',
		'created_by',
		'updated_by',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array
	 */
	protected $casts = [
		'submitted_at' => 'datetime',
		'tarikh_dijangka_tiba' => 'date',
		'crew_data' => 'array',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'deleted_at' => 'datetime',
	];

	/**
	 * Get the user that owns the application.
	 */
	public function user()
	{
		return $this->belongsTo(\App\Models\User::class, 'user_id');
	}

	/**
	 * Get the vessel associated with the application.
	 */
	public function vessel()
	{
		return $this->belongsTo(\App\Models\Vessel::class, 'vessel_id');
	}

	/**
	 * Get the status of the application.
	 */
	public function status()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'status_id');
	}

	/**
	 * Get the created by user.
	 */
	public function createdBy()
	{
		return $this->belongsTo(\App\Models\User::class, 'created_by');
	}

	/**
	 * Get the updated by user.
	 */
	public function updatedBy()
	{
		return $this->belongsTo(\App\Models\User::class, 'updated_by');
	}

	/**
	 * Get the current assignee user.
	 */
	public function currentAssignee()
	{
		return $this->belongsTo(\App\Models\User::class, 'current_assignee_id');
	}

	/**
	 * Get the tekong state.
	 */
	public function tekongState()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'tekong_state');
	}

	/**
	 * Get the tekong district.
	 */
	public function tekongDistrict()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'tekong_district');
	}

	/**
	 * Get the negeri pangkalan mula.
	 */
	public function negeriPangkalanMula()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'negeri_pangkalan_mula');
	}

	/**
	 * Get the daerah pangkalan mula.
	 */
	public function daerahPangkalanMula()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'daerah_pangkalan_mula');
	}

	/**
	 * Get the pangkalan mula jetty.
	 */
	public function pangkalanMulaJetty()
	{
		return $this->belongsTo(\App\Models\NelayanDarat\Jetty::class, 'pangkalan_mula');
	}

	/**
	 * Get the negeri pangkalan akhir.
	 */
	public function negeriPangkalanAkhir()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'negeri_pangkalan_akhir');
	}

	/**
	 * Get the daerah pangkalan akhir.
	 */
	public function daerahPangkalanAkhir()
	{
		return $this->belongsTo(\App\Models\CodeMaster::class, 'daerah_pangkalan_akhir');
	}

	/**
	 * Get the pangkalan akhir jetty.
	 */
	public function pangkalanAkhirJetty()
	{
		return $this->belongsTo(\App\Models\NelayanDarat\Jetty::class, 'pangkalan_akhir');
	}
}

