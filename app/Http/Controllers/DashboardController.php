<?php

namespace App\Http\Controllers;

use App\Models\CalonSantri;
use App\Models\DokumenPendaftaran;
use App\Models\UnitPendidikan;
use App\Models\User;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin_yayasan' => redirect()->route('admin.dashboard'),
            'petugas_unit' => redirect()->route('petugas.dashboard'),
            default => redirect()->route('santri.dashboard'),
        };
    }

    public function adminDashboard(Request $request)
    {
        $range = $request->query('range', '7d');
        if (! in_array($range, ['7d', '1m', '3m', '6m', 'all'], true)) {
            $range = '7d';
        }

        if ($request->ajax()) {
            return response()->json($this->getVisitorChartData($range));
        }

        $totalVisitor = Visitor::count();
        $totalUnit = UnitPendidikan::count();
        $totalCalonSantri = User::where('role', 'santri')->count();
        $totalPetugasUnit = User::where('role', 'petugas_unit')->count();
        $visitorChart = $this->getVisitorChartData($range);

        return view('dashboard.Dashboard', compact(
            'totalVisitor',
            'totalUnit',
            'totalCalonSantri',
            'totalPetugasUnit',
            'visitorChart',
            'range'
        ));
    }

    private function getVisitorChartData(string $range): array
    {
        $today = Carbon::today();
        $labels = [];
        $data = [];

        if (in_array($range, ['7d', '1m', '3m'], true)) {
            $days = match ($range) {
                '1m' => 30,
                '3m' => 90,
                default => 7,
            };

            $startDate = $today->copy()->subDays($days - 1);

            $counts = Visitor::selectRaw('DATE(visited_at) as d, COUNT(*) as total')
                ->whereDate('visited_at', '>=', $startDate)
                ->whereDate('visited_at', '<=', $today)
                ->groupBy('d')
                ->pluck('total', 'd');

            for ($i = 0; $i < $days; $i++) {
                $date = $startDate->copy()->addDays($i);
                $key = $date->toDateString();
                $labels[] = $date->translatedFormat('d M');
                $data[] = (int) ($counts[$key] ?? 0);
            }
        } else {
            if ($range === '6m') {
                $startMonth = $today->copy()->startOfMonth()->subMonths(5);
            } else {
                $firstVisit = Visitor::min('visited_at');
                $startMonth = $firstVisit
                    ? Carbon::parse($firstVisit)->startOfMonth()
                    : $today->copy()->startOfMonth()->subMonths(5);
            }

            $endMonth = $today->copy()->startOfMonth();

            $counts = Visitor::selectRaw("DATE_FORMAT(visited_at, '%Y-%m') as ym, COUNT(*) as total")
                ->whereDate('visited_at', '>=', $startMonth)
                ->groupBy('ym')
                ->pluck('total', 'ym');

            $cursor = $startMonth->copy();
            while ($cursor <= $endMonth) {
                $key = $cursor->format('Y-m');
                $labels[] = $cursor->translatedFormat('M Y');
                $data[] = (int) ($counts[$key] ?? 0);
                $cursor->addMonth();
            }
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'total' => array_sum($data),
        ];
    }

    public function petugasDashboard()
    {
        return view('petugas.Dashboard');
    }

    public function santriDashboard()
    {
        return view('santri.Dashboard');
    }

    public function datatable()
    {
        return view('dashboard.Datatable');
    }

    public function profile(Request $request)
    {
        return match ($request->user()->role) {
            'admin_yayasan' => redirect()->route('admin.profile'),
            'petugas_unit' => redirect()->route('petugas.profile'),
            default => redirect()->route('santri.profile'),
        };
    }

    public function adminProfile()
    {
        return view('dashboard.Profile');
    }

    public function petugasProfile()
    {
        return view('petugas.Profile');
    }

    public function santriProfile(Request $request)
    {
        $santri = $request->user()->calonSantri()->with('dokumen')->first();
        $units = UnitPendidikan::where('status_aktif', true)->orderBy('nama_unit')->get();
        $dokumenMap = $santri ? $santri->dokumen->keyBy('jenis_dokumen') : collect();

        return view('santri.Profile', compact('santri', 'units', 'dokumenMap'));
    }

    public function updateSantriProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'unit_id' => ['required', 'uuid', 'exists:unit_pendidikan,id'],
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
            'no_ijazah' => ['nullable', 'string', 'max:50'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kartu_keluarga' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'ijazah' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'akta_kelahiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'sertifikat' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'unit_id.required' => 'Unit pendidikan wajib dipilih.',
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

        $existingSantri = $user->calonSantri;
        $unit = UnitPendidikan::findOrFail($validated['unit_id']);

        $nomorPendaftaran = $existingSantri?->nomor_pendaftaran;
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

        $santri = CalonSantri::updateOrCreate(
            ['user_id' => $user->id],
            [
                'unit_id' => $validated['unit_id'],
                'tahun_ajaran' => $existingSantri?->tahun_ajaran ?? '2026/2027',
                'nomor_pendaftaran' => $nomorPendaftaran,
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
                'no_ijazah' => $validated['no_ijazah'] ?? null,
                'sekolah_asal' => $validated['sekolah_asal'],
                'status_pendaftaran' => $existingSantri?->status_pendaftaran ?? 'draft',
            ]
        );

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

        return back()->with('success', 'Data diri dan berkas pendaftaran berhasil disimpan!');
    }

    public function santriPassword()
    {
        return view('santri.UbahPassword');
    }

    public function updateSantriPassword(Request $request)
    {
        $user = $request->user();
        $hasExistingPassword = ! empty($user->password);

        $rules = [
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ];

        if ($hasExistingPassword) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.regex' => 'Password baru harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($hasExistingPassword && ! hash_equals($user->password, hash('sha256', $validated['current_password']))) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->update([
            'password' => hash('sha256', $validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $wantsPasswordChange = $request->filled('password') || $request->filled('password_confirmation') || $request->filled('current_password');
        $hasExistingPassword = ! empty($user->password);

        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ];

        if ($wantsPasswordChange) {
            if ($hasExistingPassword) {
                $rules['current_password'] = ['required', 'string'];
            }
            $rules['password'] = [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ];
        }

        $validated = $request->validate($rules, [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 150 karakter.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'current_password.required' => 'Password saat ini wajib diisi untuk mengubah password.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.regex' => 'Password baru harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($wantsPasswordChange && $hasExistingPassword) {
            if (! hash_equals($user->password, hash('sha256', $validated['current_password']))) {
                return back()
                    ->withErrors(['current_password' => 'Password saat ini salah.'])
                    ->withInput($request->except(['current_password', 'password', 'password_confirmation']));
            }
        }

        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if ($wantsPasswordChange) {
            $data['password'] = hash('sha256', $validated['password']);
        }

        $user->update($data);

        return back()->with('success', $wantsPasswordChange
            ? 'Profil dan password berhasil diperbarui!'
            : 'Profil berhasil diperbarui!');
    }

    public function sendResetPasswordLink(Request $request)
    {
        $email = $request->user()->email;
        $status = Password::sendResetLink(['email' => $email]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', "Tautan reset password telah dikirim ke email {$email}. Silakan cek kotak masuk atau folder spam.");
        }

        return back()->withErrors(['email' => 'Gagal mengirim tautan reset password. Silakan coba lagi.']);
    }
}
