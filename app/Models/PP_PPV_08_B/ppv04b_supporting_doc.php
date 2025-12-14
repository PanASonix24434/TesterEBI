<?php

namespace App\Models\PP_PPV_08_B;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PP_PPV_04_B\ppv04b_supporting_doc_attachment;


class ppv04b_supporting_doc extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_supporting_docs';

    protected $fillable = [
        'ppv04b_id',
        'user_id',
        'geran_vesel',
        'lesen_vesel',
        'dokumen_pembatalan_lesen',
        'surat_jual_beli_lesen_enjin',
        'declaration',
        'submitted_at',
    ];

    protected $casts = [
        'declaration' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    /* ---------------- Relationships ---------------- */
    public function application()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id', 'id');
    }

    public function attachments()
    {
        return $this->hasMany(ppv04b_supporting_doc_attachment::class, 'supporting_doc_id');
    }

    /* --------------- Storage Helpers ----------------
       We store filenames only. Paths/URLs are derived by convention:
       storage/app/public/ppv04b/{ppv04b_id}/supporting/{filename}
    --------------------------------------------------*/
    public function storageBaseDir(): string
    {
        return "ppv04b/{$this->ppv04b_id}/supporting";
    }

    public function fileUrl(string $filename): ?string
    {
        if (!$filename) {
            return null;
        }

        $disk = \Storage::disk('public');
        $path = $this->storageBaseDir() . "/{$filename}";

        if (!$disk->exists($path)) {
            return null;
        }

        return $disk->url($path);
    }

    public function getGeranVeselUrlAttribute(): ?string
    {
        return $this->fileUrl($this->geran_vesel);
    }

    public function getLesenVeselUrlAttribute(): ?string
    {
        return $this->fileUrl($this->lesen_vesel);
    }

    public function getDokumenPembatalanLesenUrlAttribute(): ?string
    {
        return $this->fileUrl($this->dokumen_pembatalan_lesen);
    }

    public function getSuratJualBeliLesenEnjinUrlAttribute(): ?string
    {
        return $this->fileUrl($this->surat_jual_beli_lesen_enjin);
    }
}
