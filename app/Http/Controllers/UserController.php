<?php

namespace App\Http\Controllers;

use App\Models\UnitPendidikan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function petugasIndex(Request $request)
    {
        if ($request->ajax()) {
            $query = User::with('unitPendidikan')
                ->where('role', 'petugas_unit')
                ->select('users.*');

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('no_hp', fn (User $item) => $item->no_hp ?: '-')
                ->addColumn('unit', function (User $item) {
                    if ($item->unitPendidikan) {
                        return '<span class="badge bg-light-primary">'.e($item->unitPendidikan->nama_unit).'</span>';
                    }

                    return '<span class="text-muted">-</span>';
                })
                ->addColumn('status', function (User $item) {
                    return $item->email_verified_at
                        ? '<span class="badge bg-success">Terverifikasi</span>'
                        : '<span class="badge bg-warning">Belum Verifikasi</span>';
                })
                ->addColumn('aksi', function (User $item) {
                    $updateUrl = e(route('admin.petugas.update', $item));
                    $deleteUrl = e(route('admin.petugas.destroy', $item));
                    $nama = e($item->nama_lengkap);
                    $email = e($item->email);
                    $noHp = e($item->no_hp ?? '');
                    $unitId = e($item->unit_id ?? '');

                    return '<div class="d-flex gap-1 justify-content-center">'
                        .'<button type="button" class="btn btn-sm btn-warning btn-edit-petugas"'
                        .' data-update-url="'.$updateUrl.'"'
                        .' data-nama="'.$nama.'"'
                        .' data-email="'.$email.'"'
                        .' data-no-hp="'.$noHp.'"'
                        .' data-unit-id="'.$unitId.'">'
                        .'<i class="bi bi-pencil-square"></i> Edit</button>'
                        .'<button type="button" class="btn btn-sm btn-danger btn-delete-petugas"'
                        .' data-delete-url="'.$deleteUrl.'"'
                        .' data-nama="'.$nama.'">'
                        .'<i class="bi bi-trash"></i> Hapus</button>'
                        .'</div>';
                })
                ->rawColumns(['unit', 'status', 'aksi'])
                ->toJson();
        }

        $units = UnitPendidikan::where('status_aktif', true)
            ->orderBy('nama_unit')
            ->get();

        return view('dashboard.Petugas', compact('units'));
    }

    public function storePetugas(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'unit_id' => ['required', 'uuid', 'exists:unit_pendidikan,id'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'unit_id.required' => 'Unit pendidikan wajib dipilih.',
            'unit_id.exists' => 'Unit pendidikan tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => 'petugas_unit',
            'unit_id' => $validated['unit_id'],
            'password' => hash('sha256', $validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Petugas unit berhasil ditambahkan!');
    }

    public function updatePetugas(Request $request, User $user)
    {
        if ($user->role !== 'petugas_unit') {
            abort(403);
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['required', 'string', 'max:20'],
            'unit_id' => ['required', 'uuid', 'exists:unit_pendidikan,id'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan user lain.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'unit_id.required' => 'Unit pendidikan wajib dipilih.',
            'unit_id.exists' => 'Unit pendidikan tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'unit_id' => $validated['unit_id'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = hash('sha256', $validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Data petugas unit berhasil diperbarui!');
    }

    public function destroyPetugas(User $user)
    {
        if ($user->role !== 'petugas_unit') {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Petugas unit berhasil dihapus!');
    }

    public function santriIndex(Request $request)
    {
        if ($request->ajax()) {
            $query = User::with('calonSantri')
                ->where('role', 'santri')
                ->select('users.*');

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('no_hp', fn (User $item) => $item->no_hp ?: ($item->calonSantri?->no_hp_wali ?: '-'))
                ->addColumn('sekolah_asal', fn (User $item) => $item->calonSantri?->sekolah_asal ?: '-')
                ->addColumn('status', function (User $item) {
                    $status = $item->calonSantri?->status_pendaftaran;

                    return match ($status) {
                        'diterima' => '<span class="badge bg-success">Diterima</span>',
                        'ditolak' => '<span class="badge bg-danger">Ditolak</span>',
                        'revisi' => '<span class="badge bg-warning">Perlu Revisi</span>',
                        'menunggu_verifikasi', 'submitted' => '<span class="badge bg-info">Menunggu Verifikasi</span>',
                        'draft' => '<span class="badge bg-secondary">Draft</span>',
                        default => '<span class="badge bg-light-secondary">Belum Daftar</span>',
                    };
                })
                ->addColumn('aksi', function (User $item) {
                    $detailUrl = e(route('admin.santri.show', $item));
                    $deleteUrl = e(route('admin.santri.destroy', $item));
                    $nama = e($item->nama_lengkap);

                    return '<div class="d-flex gap-1 justify-content-center">'
                        .'<a href="'.$detailUrl.'" class="btn btn-sm btn-info text-white">'
                        .'<i class="bi bi-info-circle"></i> Detail</a>'
                        .'<button type="button" class="btn btn-sm btn-danger btn-delete-santri"'
                        .' data-delete-url="'.$deleteUrl.'"'
                        .' data-nama="'.$nama.'">'
                        .'<i class="bi bi-trash"></i> Hapus</button>'
                        .'</div>';
                })
                ->rawColumns(['status', 'aksi'])
                ->toJson();
        }

        return view('dashboard.Santri');
    }

    public function showSantri(User $user)
    {
        if ($user->role !== 'santri') {
            abort(404);
        }

        $user->load(['calonSantri.unitPendidikan', 'calonSantri.dokumen']);

        return view('dashboard.SantriDetail', compact('user'));
    }

    public function storeSantri(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => 'santri',
            'unit_id' => null,
            'password' => hash('sha256', $validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.santri.index')
            ->with('success', 'Akun calon santri berhasil ditambahkan!');
    }

    public function updateSantri(Request $request, User $user)
    {
        if ($user->role !== 'santri') {
            abort(403);
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan user lain.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = hash('sha256', $validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.santri.index')
            ->with('success', 'Data calon santri berhasil diperbarui!');
    }

    public function destroySantri(User $user)
    {
        if ($user->role !== 'santri') {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.santri.index')
            ->with('success', 'Akun calon santri berhasil dihapus!');
    }
}
