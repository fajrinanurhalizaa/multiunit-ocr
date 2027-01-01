<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nama_unit',
    'jenjang',
    'kuota_penerimaan',
    'syarat_ijazah_asal',
    'status_aktif',
])]
class UnitPendidikan extends Model
{
    use HasUuids;

    protected $table = 'unit_pendidikan';

    protected function casts(): array
    {
        return [
            'kuota_penerimaan' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function petugas(): HasMany
    {
        return $this->hasMany(User::class, 'unit_id');
    }
}

