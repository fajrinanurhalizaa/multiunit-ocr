<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'unit_id',
    'tahun_ajaran',
    'nomor_pendaftaran',
    'nik',
    'nisn',
    'nama_santri',
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin',
    'alamat',
    'nama_ayah',
    'nama_ibu',
    'no_hp_wali',
    'no_ijazah',
    'sekolah_asal',
    'status_pendaftaran',
])]
class CalonSantri extends Model
{
    use HasUuids;

    protected $table = 'calon_santri';

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unitPendidikan(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPendaftaran::class, 'calon_santri_id');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(VerifikasiPendaftaran::class, 'calon_santri_id')->latest('tanggal_verifikasi');
    }
}

