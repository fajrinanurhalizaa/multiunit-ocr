<?php

namespace Database\Seeders;

use App\Models\UnitPendidikan;
use Illuminate\Database\Seeder;

class UnitPendidikanSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'nama_unit' => 'Pondok Pesantren Darussalam',
                'jenjang' => 'pondok',
                'kuota_penerimaan' => 200,
                'syarat_ijazah_asal' => 'Ijazah SD / SMP / Sederajat',
                'status_aktif' => true,
            ],
            [
                'nama_unit' => 'SD Darussalam',
                'jenjang' => 'sd',
                'kuota_penerimaan' => 60,
                'syarat_ijazah_asal' => 'Ijazah TK / RA',
                'status_aktif' => true,
            ],
            [
                'nama_unit' => 'SMP Darussalam',
                'jenjang' => 'smp',
                'kuota_penerimaan' => 120,
                'syarat_ijazah_asal' => 'Ijazah SD / MI',
                'status_aktif' => true,
            ],
            [
                'nama_unit' => 'MA Darussalam',
                'jenjang' => 'ma',
                'kuota_penerimaan' => 100,
                'syarat_ijazah_asal' => 'Ijazah SMP / MTs',
                'status_aktif' => true,
            ],
            [
                'nama_unit' => 'SMK Darussalam',
                'jenjang' => 'smk',
                'kuota_penerimaan' => 120,
                'syarat_ijazah_asal' => 'Ijazah SMP / MTs',
                'status_aktif' => true,
            ],
        ];

        foreach ($units as $unit) {
            UnitPendidikan::updateOrCreate(
                ['jenjang' => $unit['jenjang']],
                $unit
            );
        }
    }
}

