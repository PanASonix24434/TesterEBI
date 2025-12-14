<?php

namespace App\Models\PP_PPV_08_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PP_PPV_04_B\ppv04b_supporting_doc;

class ppv04b_supporting_doc_attachment extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_supporting_doc_attachments';

    protected $fillable = [
        'supporting_doc_id',
        'ppv04b_id',
        'description',
        'filename',
        'uploaded_by',
    ];

    /* ---------------- Relationships ---------------- */
    public function supportingDoc()
    {
        return $this->belongsTo(ppv04b_supporting_doc::class, 'supporting_doc_id');
    }

    public function application()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id', 'id');
    }

    /* --------------- Storage Helpers ----------------
       Path convention:
       storage/app/public/ppv04b/{ppv04b_id}/supporting/attachments/{filename}
    --------------------------------------------------*/
    public function storageDir(): string
    {
        return "ppv04b/{$this->ppv04b_id}/supporting/attachments";
    }

    public function getUrlAttribute(): ?string
    {
        return $this->filename ? \Storage::url($this->storageDir() . "/{$this->filename}") : null;
    }
}
