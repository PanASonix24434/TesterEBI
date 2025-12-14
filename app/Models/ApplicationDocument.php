<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationDocument extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table     = 'application_documents';
    protected $keyType   = 'string';
    public $incrementing = false;

    protected $fillable = [
        'application_id',
        'name',
        'path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'doc_date' => 'date',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

}
