<?php

namespace App\Http\Controllers;

use App\Models\UnitPendidikan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UnitPendidikanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = UnitPendidikan::query()->select('unit_pendidikan.*')->withCount('petugas');

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('jenjang', fn (UnitPendidikan $unit) => '<span class="badge bg-light-primary text-uppercase">'.e($unit->jenjang).'</span>')
                ->editColumn('kuota_penerimaan', fn (UnitPendidikan $unit) => number_format($unit->kuota_penerimaan))
                ->editColumn('status_aktif', fn (UnitPendidikan $unit) => $unit->status_aktif
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-danger">Nonaktif</span>')
                ->addColumn('aksi', function (UnitPendidikan $unit) {
                    $updateUrl = e(route('admin.unit-pendidikan.update', $unit));
                    $deleteUrl = e(route('admin.unit-pendidikan.destroy', $unit));
                    $namaUnit = e($unit->nama_unit);
                    $jenjang = e($unit->jenjang);
                    $kuota = e((string) $unit->kuota_penerimaan);
                    $syarat = e($unit->syarat_ijazah_asal);
                    $status = $unit->status_aktif ? '1' : '0';

                    return '<div class="d-flex gap-1 justify-content-center">'
                        .'<button type="button" class="btn btn-sm btn-warning btn-edit-unit"'
                        .' data-update-url="'.$updateUrl.'"'
                        .' data-nama-unit="'.$namaUnit.'"'
                        .' data-jenjang="'.$jenjang.'"'
                        .' data-kuota="'.$kuota.'"'
                        .' data-syarat="'.$syarat.'"'
                        .' data-status="'.$status.'">'
                        .'<i class="bi bi-pencil-square"></i> Edit</button>'
                        .'<button type="button" class="btn btn-sm btn-danger btn-delete-unit"'
                        .' data-delete-url="'.$deleteUrl.'"'
                        .' data-nama-unit="'.$namaUnit.'">'
                        .'<i class="bi bi-trash"></i> Hapus</button>'
                        .'</div>';
                })
                ->rawColumns(['jenjang', 'status_aktif', 'aksi'])
                ->toJson();
        }

        return view('dashboard.UnitPendidikan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_unit' => ['required', 'string', 'max:50'],
            'jenjang' => ['required', Rule::in(['pondok', 'sd', 'smp', 'ma', 'smk'])],
            'kuota_penerimaan' => ['required', 'integer', 'min:0'],
            'syarat_ijazah_asal' => ['required', 'string', 'max:50'],
            'status_aktif' => ['required', 'boolean'],
        ], [
            'nama_unit.required' => 'Nama unit wajib diisi.',
            'nama_unit.max' => 'Nama unit maksimal 50 karakter.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'jenjang.in' => 'Jenjang tidak valid.',
            'kuota_penerimaan.required' => 'Kuota penerimaan wajib diisi.',
            'kuota_penerimaan.integer' => 'Kuota penerimaan harus berupa angka.',
            'kuota_penerimaan.min' => 'Kuota penerimaan minimal 0.',
            'syarat_ijazah_asal.required' => 'Syarat ijazah asal wajib diisi.',
            'status_aktif.required' => 'Status aktif wajib dipilih.',
        ]);

        UnitPendidikan::create($validated);

        return redirect()->route('admin.unit-pendidikan.index')
            ->with('success', 'Unit pendidikan berhasil ditambahkan!');
    }

    public function update(Request $request, UnitPendidikan $unitPendidikan)
    {
        $validated = $request->validate([
            'nama_unit' => ['required', 'string', 'max:50'],
            'jenjang' => ['required', Rule::in(['pondok', 'sd', 'smp', 'ma', 'smk'])],
            'kuota_penerimaan' => ['required', 'integer', 'min:0'],
            'syarat_ijazah_asal' => ['required', 'string', 'max:50'],
            'status_aktif' => ['required', 'boolean'],
        ], [
            'nama_unit.required' => 'Nama unit wajib diisi.',
            'nama_unit.max' => 'Nama unit maksimal 50 karakter.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'jenjang.in' => 'Jenjang tidak valid.',
            'kuota_penerimaan.required' => 'Kuota penerimaan wajib diisi.',
            'kuota_penerimaan.integer' => 'Kuota penerimaan harus berupa angka.',
            'kuota_penerimaan.min' => 'Kuota penerimaan minimal 0.',
            'syarat_ijazah_asal.required' => 'Syarat ijazah asal wajib diisi.',
            'status_aktif.required' => 'Status aktif wajib dipilih.',
        ]);

        $unitPendidikan->update($validated);

        return redirect()->route('admin.unit-pendidikan.index')
            ->with('success', 'Unit pendidikan berhasil diperbarui!');
    }

    public function destroy(UnitPendidikan $unitPendidikan)
    {
        try {
            $unitPendidikan->delete();
        } catch (QueryException) {
            return redirect()->route('admin.unit-pendidikan.index')
                ->with('error', 'Unit pendidikan tidak dapat dihapus karena masih memiliki data pendaftar.');
        }

        return redirect()->route('admin.unit-pendidikan.index')
            ->with('success', 'Unit pendidikan berhasil dihapus!');
    }
}

