<?php

namespace App\Http\Controllers\Santri;

use App\Http\Controllers\Controller;
use App\Models\CalonSantri;
use App\Models\DokumenPendaftaran;
use App\Models\UnitPendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $santri = $request->user()->calonSantri;

        if (! $santri) {
            return redirect()->route('santri.pendaftaran.step1');
        }

        if (in_array($santri->status_pendaftaran, ['submitted', 'menunggu_verifikasi', 'diterima', 'ditolak'], true)) {
            return redirect()->route('santri.pendaftaran.step4');
        }

        return redirect()->route('santri.pendaftaran.step1');
    }

    public function step1(Request $request)
    {
        $santri = $request->user()->calonSantri;
        $units = UnitPendidikan::where('status_aktif', true)
            ->orderBy('nama_unit')
            ->get()
            ->map(function (UnitPendidikan $unit) {
                $terisi = CalonSantri::where('unit_id', $unit->id)
                    ->where('status_pendaftaran', '!=', 'ditolak')
                    ->count();
                $unit->terisi = $terisi;
                $unit->sisa_kursi = max(0, $unit->kuota_penerimaan - $terisi);

                return $unit;
            });

        $selectedUnit = $santri
            ? $units->firstWhere('id', $santri->unit_id)
            : $units->first();

        return view('santri.PilihUnit', compact('santri', 'units', 'selectedUnit'));
    }

    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'uuid', 'exists:unit_pendidikan,id'],
        ], [
            'unit_id.required' => 'Silakan pilih salah satu unit pendidikan terlebih dahulu.',
            'unit_id.exists' => 'Unit pendidikan yang dipilih tidak valid.',
        ]);

        $user = $request->user();
        $unit = UnitPendidikan::findOrFail($validated['unit_id']);
        $existing = $user->calonSantri;

        $nomorPendaftaran = $existing?->nomor_pendaftaran;
        if (! $nomorPendaftaran) {
            $year = date('Y');
            $jenjangCode = strtoupper($unit->jenjang);
            $count = CalonSantri::where('unit_id', $unit->id)->count() + 1;
            $nomorPendaftaran = sprintf('PSB-%s-%s-%04d', $year, $jenjangCode, $count);
            while (CalonSantri::where('nomor_pendaftaran', $nomorPendaftaran)->exists()) {
                $count++;
                $nomorPendaftaran = sprintf('PSB-%s-%s-%04d', $year, $jenjangCode, $count);
            }
        }

        CalonSantri::updateOrCreate(
            ['user_id' => $user->id],
            [
                'unit_id' => $unit->id,
                'tahun_ajaran' => $existing?->tahun_ajaran ?? '2026/2027',
                'nomor_pendaftaran' => $nomorPendaftaran,
                'nama_santri' => $existing?->nama_santri ?: $user->nama_lengkap,
                'no_hp_wali' => $existing?->no_hp_wali ?: $user->no_hp,
                'status_pendaftaran' => $existing?->status_pendaftaran ?? 'draft',
            ]
        );

        return redirect()->route('santri.pendaftaran.step2')
            ->with('success', "Unit {$unit->nama_unit} berhasil dipilih. Silakan lengkapi biodata Anda.");
    }

    public function step2(Request $request)
    {
        $santri = $request->user()->calonSantri()->with(['unitPendidikan', 'dokumen'])->first();

        if (! $santri) {
            return redirect()->route('santri.pendaftaran.step1')
                ->with('error', 'Silakan pilih unit pendidikan terlebih dahulu.');
        }

        $dokumenMap = $santri->dokumen->keyBy('jenis_dokumen');

        return view('santri.Profile', compact('santri', 'dokumenMap'));
    }

    public function storeStep2(Request $request)
    {
        $user = $request->user();
        $santri = $user->calonSantri;

        if (! $santri) {
            return redirect()->route('santri.pendaftaran.step1')
                ->with('error', 'Silakan pilih unit pendidikan terlebih dahulu.');
        }

        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
            'nama_santri' => ['required', 'string', 'max:150'],
            'tempat_lahir' => ['required', 'string', 'max:50'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp_wali' => ['required', 'string', 'max:20'],
            'nama_ayah' => ['required', 'string', 'max:100'],
            'nama_ibu' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'sekolah_asal' => ['required', 'string', 'max:100'],
            'nisn' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kartu_keluarga' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'ijazah' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'akta_kelahiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'sertifikat' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nama_santri.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'no_hp_wali.required' => 'No. HP (WhatsApp) wajib diisi.',
            'nama_ayah.required' => 'Nama ayah wajib diisi.',
            'nama_ibu.required' => 'Nama ibu wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'sekolah_asal.required' => 'Asal sekolah wajib diisi.',
            'avatar.image' => 'Pas foto harus berupa gambar.',
            'avatar.max' => 'Ukuran pas foto maksimal 2MB.',
            'kartu_keluarga.mimes' => 'Kartu Keluarga harus berformat JPG, PNG, atau PDF.',
            'kartu_keluarga.max' => 'Ukuran Kartu Keluarga maksimal 5MB.',
            'ijazah.mimes' => 'Ijazah / SKL harus berformat JPG, PNG, atau PDF.',
            'ijazah.max' => 'Ukuran Ijazah / SKL maksimal 5MB.',
            'akta_kelahiran.mimes' => 'Akta Kelahiran harus berformat JPG, PNG, atau PDF.',
            'akta_kelahiran.max' => 'Ukuran Akta Kelahiran maksimal 5MB.',
            'sertifikat.mimes' => 'Sertifikat harus berformat JPG, PNG, atau PDF.',
            'sertifikat.max' => 'Ukuran Sertifikat maksimal 5MB.',
        ]);

        $userData = [
            'nama_lengkap' => $validated['nama_santri'],
            'no_hp' => $validated['no_hp_wali'],
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $user->avatar));
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $userData['avatar'] = '/storage/'.$avatarPath;
        }

        $user->update($userData);

        $santriData = [
            'nik' => $validated['nik'],
            'nisn' => $validated['nisn'] ?? null,
            'nama_santri' => $validated['nama_santri'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'alamat' => $validated['alamat'],
            'nama_ayah' => $validated['nama_ayah'],
            'nama_ibu' => $validated['nama_ibu'],
            'no_hp_wali' => $validated['no_hp_wali'],
            'sekolah_asal' => $validated['sekolah_asal'],
        ];

        if ($request->input('action') === 'submit') {
            $santriData['status_pendaftaran'] = 'menunggu_verifikasi';
        }

        $santri->update($santriData);

        foreach (['kartu_keluarga', 'ijazah', 'akta_kelahiran', 'sertifikat'] as $jenis) {
            if ($request->hasFile($jenis)) {
                $file = $request->file($jenis);
                $existingDoc = DokumenPendaftaran::where('calon_santri_id', $santri->id)
                    ->where('jenis_dokumen', $jenis)
                    ->first();

                if ($existingDoc && $existingDoc->file_path) {
                    Storage::disk('public')->delete($existingDoc->file_path);
                }

                $storedPath = $file->store('dokumen-pendaftaran/'.$santri->id, 'public');

                DokumenPendaftaran::updateOrCreate(
                    [
                        'calon_santri_id' => $santri->id,
                        'jenis_dokumen' => $jenis,
                    ],
                    [
                        'file_path' => $storedPath,
                        'file_mime' => $file->getMimeType() ?: $file->getClientMimeType(),
                        'file_size_kb' => (int) ceil($file->getSize() / 1024),
                        'status_dokumen' => 'pending',
                        'catatan_dokumen' => null,
                    ]
                );
            }
        }

        if ($request->input('action') === 'submit') {
            return redirect()->route('santri.pendaftaran.step4')
                ->with('success', 'Pendaftaran Anda berhasil dikirim dan sedang menunggu verifikasi petugas unit!');
        }

        return back()->with('success', 'Biodata dan berkas berhasil disimpan sebagai draft!');
    }

    public function step4(Request $request)
    {
        $santri = $request->user()->calonSantri()->with(['unitPendidikan', 'dokumen'])->first();

        if (! $santri) {
            return redirect()->route('santri.pendaftaran.step1')
                ->with('error', 'Silakan mulai pendaftaran dengan memilih unit pendidikan.');
        }

        return view('santri.StatusPendaftaran', compact('santri'));
    }
}

