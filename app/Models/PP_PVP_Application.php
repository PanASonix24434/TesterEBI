<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class PP_PVP_Application extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'pp_pvp_application_details';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'application_id',
        'health_declaration',
        'atf_area',
        'atf_species',
        'atf_certificate_path',
        'rfmo_registration_no',
        'certificate_submission_date',
        'new_species',
        'new_catch_area',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'health_declaration' => 'boolean',
        'certificate_submission_date' => 'date',

    ];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (empty($m->id)) {
                $m->id = (string) Str::uuid();
            }
        });
    }

    public function application()
    {
        return $this->belongsTo(\App\Models\Application::class, 'application_id', 'id');
    }
}
