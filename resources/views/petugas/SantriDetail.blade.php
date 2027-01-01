@extends('templates.dashboard')

@section('title', 'Detail & Verifikasi Calon Santri')

@section('content')
    @php
        $user = $calonSantri->user;
        $pasFotoUrl = str_starts_with((string) $user?->avatar, '/storage/')
            ? $user->avatar
            : asset('assets/images/logo/default.webp');
        $statusBadge = match ($calonSantri->status_pendaftaran) {
            'diterima' => ['bg-success', 'Diterima'],
            'ditolak' => ['bg-danger', 'Ditolak'],
            'revisi' => ['bg-warning', 'Perlu Revisi'],
            'menunggu_verifikasi', 'submitted' => ['bg-info', 'Menunggu Verifikasi'],
            default => ['bg-secondary', 'Draft'],
        };
    @endphp

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h3 class="mb-1">Detail &amp; Verifikasi Calon Santri</h3>
                        <p class="text-subtitle text-muted mb-0">Periksa biodata, berkas persyaratan, dan tentukan status verifikasi pendaftaran.</p>
                    </div>
                    <a href="{{ route('petugas.santri.index') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>

        <section class="section mt-3">
            <div id="verifikasiAlertContainer">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <!-- 1. Informasi Akun & Pendaftaran -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">1. Informasi Akun &amp; Pendaftaran</h4>
                    <span class="badge {{ $statusBadge[0] }} px-3 py-2">{{ $statusBadge[1] }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-3 text-center">
                            <div class="bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 100%; max-width: 200px; height: 240px; border: 1px dashed #ccc; overflow: hidden; border-radius: 6px;">
                                <img src="{{ $pasFotoUrl }}"
                                    alt="Pas Foto"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/logo/default.webp') }}';"
                                    style="object-fit: cover; width: 100%; height: 100%;">
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nomor Pendaftaran</label>
                                    <input type="text" class="form-control" value="{{ $calonSantri->nomor_pendaftaran }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Unit Pendidikan Tujuan</label>
                                    <input type="text" class="form-control" value="{{ $calonSantri->unitPendidikan?->nama_unit }} ({{ strtoupper($calonSantri->unitPendidikan?->jenjang ?? '') }})" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control" value="{{ $calonSantri->nama_santri }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="text" class="form-control" value="{{ $user?->email ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">No. HP (WhatsApp)</label>
                                    <input type="text" class="form-control" value="{{ $calonSantri->no_hp_wali ?: ($user?->no_hp ?: '-') }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Asal Sekolah</label>
                                    <input type="text" class="form-control" value="{{ $calonSantri->sekolah_asal ?: '-' }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Biodata Calon Santri -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">2. Biodata Calon Santri</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIK</label>
                            <input type="text" class="form-control" value="{{ $calonSantri->nik ?: '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NISN</label>
                            <input type="text" class="form-control" value="{{ $calonSantri->nisn ?: '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tempat Lahir</label>
                            <input type="text" class="form-control" value="{{ $calonSantri->tempat_lahir ?: '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Lahir</label>
                            <input type="text" class="form-control" value="{{ $calonSantri->tanggal_lahir ? $calonSantri->tanggal_lahir->format('d/m/Y') : '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Kelamin</label>
                            <input type="text" class="form-control" value="{{ $calonSantri->jenis_kelamin === 'L' ? 'Laki - Laki' : ($calonSantri->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Ayah / Ibu</label>
                            <input type="text" class="form-control" value="{{ ($calonSantri->nama_ayah ?: '-').' / '.($calonSantri->nama_ibu ?: '-') }}" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea class="form-control" rows="2" readonly>{{ $calonSantri->alamat ?: '-' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Berkas Persyaratan & Form Verifikasi -->
            <form id="verifikasiForm" action="{{ route('petugas.santri.verifikasi', $calonSantri) }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">3. Berkas Persyaratan &amp; Verifikasi</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Jenis Dokumen</th>
                                        <th>File</th>
                                        <th>Status Berkas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($calonSantri->dokumen as $doc)
                                        <tr>
                                            <td class="text-capitalize align-middle">{{ str_replace('_', ' ', $doc->jenis_dokumen) }}</td>
                                            <td class="align-middle">
                                                <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                                                    Lihat File
                                                </a>
                                            </td>
                                            <td class="align-middle" style="max-width: 220px;">
                                                <select name="dokumen_status[{{ $doc->id }}]" class="form-select form-select-sm">
                                                    <option value="pending" @selected($doc->status_dokumen === 'pending')>Menunggu Verifikasi</option>
                                                    <option value="valid" @selected($doc->status_dokumen === 'valid')>Valid</option>
                                                    <option value="revisi" @selected($doc->status_dokumen === 'revisi')>Perlu Revisi</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Belum ada berkas yang diunggah.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="statusVerifikasi" class="form-label fw-bold">Keputusan Verifikasi <span class="text-danger">*</span></label>
                                <select name="status_verifikasi" id="statusVerifikasi" class="form-select @error('status_verifikasi') is-invalid @enderror" required>
                                    <option value="">-- Pilih Status Verifikasi --</option>
                                    <option value="diterima" @selected(old('status_verifikasi', $calonSantri->status_pendaftaran) === 'diterima')>Diterima</option>
                                    <option value="revisi" @selected(old('status_verifikasi', $calonSantri->status_pendaftaran) === 'revisi')>Perlu Revisi</option>
                                    <option value="ditolak" @selected(old('status_verifikasi', $calonSantri->status_pendaftaran) === 'ditolak')>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <label for="catatanRevisi" class="form-label fw-bold">Catatan Verifikasi / Revisi</label>
                                <textarea name="catatan_revisi" id="catatanRevisi" rows="2" class="form-control @error('catatan_revisi') is-invalid @enderror" placeholder="Wajib diisi jika status Perlu Revisi atau Ditolak">{{ old('catatan_revisi') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" id="btnSimpanVerifikasi" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <span class="btn-text">Simpan Verifikasi</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- 4. Riwayat Verifikasi -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">4. Riwayat Verifikasi</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Petugas</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($calonSantri->verifikasi as $log)
                                    <tr>
                                        <td>{{ $log->tanggal_verifikasi?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $log->verifikator?->nama_lengkap ?? '-' }}</td>
                                        <td>
                                            @if ($log->status_verifikasi === 'diterima')
                                                <span class="badge bg-success">Diterima</span>
                                            @elseif ($log->status_verifikasi === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-warning">Perlu Revisi</span>
                                            @endif
                                        </td>
                                        <td>{{ $log->catatan_revisi ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada riwayat verifikasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        const verifikasiForm = document.getElementById('verifikasiForm');
        if (verifikasiForm) {
            const btnSimpanVerifikasi = document.getElementById('btnSimpanVerifikasi');
            verifikasiForm.addEventListener('submit', () => {
                setButtonLoading(btnSimpanVerifikasi, true, 'Loading...', 'Simpan Verifikasi');
            });
        }
    </script>
@endpush

