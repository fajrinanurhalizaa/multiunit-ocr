<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\CalonSantri;
use App\Models\DokumenPendaftaran;
use App\Models\VerifikasiPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class VerifikasiSantriController extends Controller
{
    public function index(Request $request)
    {
        $unitId = $request->user()->unit_id;
        $unit = $request->user()->unitPendidikan;

        if ($request->ajax()) {
            $query = CalonSantri::with('user')
                ->where('unit_id', $unitId)
                ->select('calon_santri.*');

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('email', fn (CalonSantri $item) => $item->user?->email ?: '-')
                ->editColumn('no_hp_wali', fn (CalonSantri $item) => $item->no_hp_wali ?: ($item->user?->no_hp ?: '-'))
                ->editColumn('sekolah_asal', fn (CalonSantri $item) => $item->sekolah_asal ?: '-')
                ->addColumn('status', function (CalonSantri $item) {
                    return match ($item->status_pendaftaran) {
                        'diterima' => '<span class="badge bg-success">Diterima</span>',
                        'ditolak' => '<span class="badge bg-danger">Ditolak</span>',
                        'revisi' => '<span class="badge bg-warning">Perlu Revisi</span>',
                        'menunggu_verifikasi', 'submitted' => '<span class="badge bg-info">Menunggu Verifikasi</span>',
                        default => '<span class="badge bg-secondary">Draft</span>',
                    };
                })
                ->addColumn('aksi', function (CalonSantri $item) {
                    $detailUrl = e(route('petugas.santri.show', $item));

                    return '<div class="d-flex justify-content-center">'
                        .'<a href="'.$detailUrl.'" class="btn btn-sm btn-info text-white">'
                        .'<i class="bi bi-info-circle"></i> Detail</a>'
                        .'</div>';
                })
                ->rawColumns(['status', 'aksi'])
                ->toJson();
        }

        return view('petugas.Santri', compact('unit'));
    }

    public function show(Request $request, CalonSantri $calonSantri)
    {
        if ($calonSantri->unit_id !== $request->user()->unit_id) {
            abort(403, 'Anda tidak memiliki akses ke pendaftar dari unit pendidikan lain.');
        }

        $calonSantri->load(['user', 'unitPendidikan', 'dokumen', 'verifikasi.verifikator']);

        return view('petugas.SantriDetail', compact('calonSantri'));
    }

    public function verifikasi(Request $request, CalonSantri $calonSantri)
    {
        if ($calonSantri->unit_id !== $request->user()->unit_id) {
            abort(403, 'Anda tidak memiliki akses ke pendaftar dari unit pendidikan lain.');
        }

        $validated = $request->validate([
            'status_verifikasi' => ['required', Rule::in(['diterima', 'ditolak', 'revisi'])],
            'catatan_revisi' => ['nullable', 'string', 'max:1000', 'required_if:status_verifikasi,revisi,ditolak'],
            'dokumen_status' => ['nullable', 'array'],
            'dokumen_status.*' => [Rule::in(['pending', 'valid', 'revisi'])],
        ], [
            'status_verifikasi.required' => 'Status verifikasi wajib dipilih.',
            'status_verifikasi.in' => 'Status verifikasi tidak valid.',
            'catatan_revisi.required_if' => 'Catatan wajib diisi jika status Perlu Revisi atau Ditolak.',
        ]);

        if (! empty($validated['dokumen_status'])) {
            foreach ($validated['dokumen_status'] as $docId => $docStatus) {
                DokumenPendaftaran::where('id', $docId)
                    ->where('calon_santri_id', $calonSantri->id)
                    ->update(['status_dokumen' => $docStatus]);
            }
        }

        $calonSantri->update([
            'status_pendaftaran' => $validated['status_verifikasi'],
        ]);

        VerifikasiPendaftaran::create([
            'calon_santri_id' => $calonSantri->id,
            'verifikator_user_id' => $request->user()->id,
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_revisi' => $validated['catatan_revisi'] ?? null,
            'tanggal_verifikasi' => now(),
        ]);

        return back()->with('success', 'Status verifikasi pendaftaran calon santri berhasil disimpan!');
    }
}

