<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'calon_santri_id',
    'verifikator_user_id',
    'status_verifikasi',
    'catatan_revisi',
    'tanggal_verifikasi',
])]
class VerifikasiPendaftaran extends Model
{
    use HasUuids;

    protected $table = 'verifikasi_pendaftaran';

    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    public function calonSantri(): BelongsTo
    {
        return $this->belongsTo(CalonSantri::class, 'calon_santri_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_user_id');
    }
}

