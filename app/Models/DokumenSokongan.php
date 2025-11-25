<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DokumenSokongan extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'appeal_id',
        'perakuan_id',
        'document_type', // e.g., 'pangkalan', 'bahan_binaan', 'tukar_peralatan', etc.
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'uploaded_by',

        'ref_number',
        'user_id',
        'file_type',
        'original_name',
        'stored_path',
        'upload_date',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'upload_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function appeal()
    {
        return $this->belongsTo(Appeal::class, 'appeal_id');

    }

    public function perakuan()
    {
        return $this->belongsTo(Perakuan::class, 'perakuan_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
