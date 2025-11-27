<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PindahMilikHebahanRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pindah_milik_hebahan_records';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'application_id',
        'hebahan_letter_no',
        'hebahan_issue_date',
        'hebahan_start_date',
        'hebahan_end_date',
        'hebahan_status',
        'vessel_no_pendaftaran',
        'vessel_nama',
        'vessel_zone',
        'published_to_website',
        'published_date',
        'publication_url',
        'published_to_notice_board',
        'notice_board_date',
        'notice_board_location',
        'objection_received',
        'objection_count',
        'objection_details',
        'objector_name',
        'objector_ic',
        'objector_contact',
        'objection_reason',
        'objection_date',
        'resolution_status',
        'resolution_date',
        'resolved_by',
        'resolution_remarks',
        'letter_generated',
        'letter_generated_date',
        'letter_generated_by',
        'letter_file_path',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'published_to_website' => 'boolean',
        'published_to_notice_board' => 'boolean',
        'objection_received' => 'boolean',
        'letter_generated' => 'boolean',
        'is_active' => 'boolean',
        'hebahan_issue_date' => 'date',
        'hebahan_start_date' => 'date',
        'hebahan_end_date' => 'date',
        'published_date' => 'date',
        'notice_board_date' => 'date',
        'objection_date' => 'date',
        'resolution_date' => 'date',
        'letter_generated_date' => 'date',
        'objection_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function application()
    {
        return $this->belongsTo(darat_application::class, 'application_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function letterGenerator()
    {
        return $this->belongsTo(User::class, 'letter_generated_by');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function ownershipTransfer()
    {
        return $this->hasOne(PindahMilikOwnershipTransfer::class, 'application_id', 'application_id');
    }
}
