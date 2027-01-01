<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'calon_santri_id',
    'jenis_dokumen',
    'file_path',
    'file_mime',
    'file_size_kb',
    'status_dokumen',
    'catatan_dokumen',
])]
class DokumenPendaftaran extends Model
{
    use HasUuids;

    protected $table = 'dokumen_pendaftaran';

    protected function casts(): array
    {
        return [
            'file_size_kb' => 'integer',
        ];
    }

    public function calonSantri(): BelongsTo
    {
        return $this->belongsTo(CalonSantri::class, 'calon_santri_id');
    }
}

