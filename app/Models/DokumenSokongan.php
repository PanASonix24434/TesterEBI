<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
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
=======
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DokumenSokongan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'dokumen_sokongan';

    protected $fillable = [
        'id',
        'appeals_id',
        'ref_number',
        'user_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'mime_type',
        'upload_date'
    ];

    protected $casts = [
        'upload_date' => 'datetime',
        'file_size' => 'integer',
    ];

    // Relationships
    public function appeal()
    {
        return $this->belongsTo(Appeal::class, 'appeals_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function getFileSizeInKB()
    {
        return $this->file_size ? round($this->file_size / 1024, 2) : 0;
    }

    public function getFileSizeInMB()
    {
        return $this->file_size ? round($this->file_size / (1024 * 1024), 2) : 0;
    }

    public function getFileExtension()
    {
        return pathinfo($this->file_name, PATHINFO_EXTENSION);
    }

    public function isImage()
    {
        return in_array($this->mime_type, ['image/jpeg', 'image/jpg', 'image/png', 'image/gif']);
    }

    public function isPDF()
    {
        return $this->mime_type === 'application/pdf';
>>>>>>> testerebi/pali_MS04&MS05_2
    }
}
