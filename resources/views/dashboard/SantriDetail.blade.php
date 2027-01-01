@extends('templates.dashboard')

@section('title', 'Detail Calon Santri')

@section('content')
    @php
        $santri = $user->calonSantri;
        $pasFotoUrl = str_starts_with((string) $user->avatar, '/storage/')
            ? $user->avatar
            : asset('assets/images/logo/default.webp');
        $statusBadge = match ($santri?->status_pendaftaran) {
            'diterima' => ['bg-success', 'Diterima'],
            'ditolak' => ['bg-danger', 'Ditolak'],
            'revisi' => ['bg-warning', 'Perlu Revisi'],
            'menunggu_verifikasi', 'submitted' => ['bg-info', 'Menunggu Verifikasi'],
            'draft' => ['bg-secondary', 'Draft'],
            default => ['bg-light-secondary', 'Belum Daftar'],
        };
    @endphp

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h3 class="mb-1">Detail Calon Santri</h3>
                        <p class="text-subtitle text-muted mb-0">Informasi lengkap akun, biodata, dan berkas persyaratan calon santri.</p>
                    </div>
                    <a href="{{ route('admin.santri.index') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>

        <section class="section mt-3">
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
                                    <input type="text" class="form-control" value="{{ $santri?->nomor_pendaftaran ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Unit Pendidikan Tujuan</label>
                                    <input type="text" class="form-control" value="{{ $santri?->unitPendidikan ? $santri->unitPendidikan->nama_unit.' ('.strtoupper($santri->unitPendidikan->jenjang).')' : '-' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control" value="{{ $santri?->nama_santri ?? $user->nama_lengkap }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="text" class="form-control" value="{{ $user->email }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">No. HP (WhatsApp)</label>
                                    <input type="text" class="form-control" value="{{ $santri?->no_hp_wali ?: ($user->no_hp ?: '-') }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Status Verifikasi Email</label>
                                    <input type="text" class="form-control" value="{{ $user->email_verified_at ? 'Terverifikasi ('.$user->email_verified_at->format('d/m/Y H:i').')' : 'Belum Verifikasi' }}" readonly>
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
                    @if ($santri)
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NIK</label>
                                <input type="text" class="form-control" value="{{ $santri->nik ?: '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NISN</label>
                                <input type="text" class="form-control" value="{{ $santri->nisn ?: '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <input type="text" class="form-control" value="{{ $santri->tempat_lahir ?: '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="text" class="form-control" value="{{ $santri->tanggal_lahir ? $santri->tanggal_lahir->format('d/m/Y') : '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <input type="text" class="form-control" value="{{ $santri->jenis_kelamin === 'L' ? 'Laki - Laki' : ($santri->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Asal Sekolah</label>
                                <input type="text" class="form-control" value="{{ $santri->sekolah_asal ?: '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Ayah</label>
                                <input type="text" class="form-control" value="{{ $santri->nama_ayah ?: '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Ibu</label>
                                <input type="text" class="form-control" value="{{ $santri->nama_ibu ?: '-' }}" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea class="form-control" rows="2" readonly>{{ $santri->alamat ?: '-' }}</textarea>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Calon santri ini belum memilih unit pendidikan atau mengisi biodata pendaftaran.</p>
                    @endif
                </div>
            </div>

            <!-- 3. Berkas Persyaratan -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">3. Berkas Persyaratan Terunggah</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Jenis Dokumen</th>
                                    <th>Status</th>
                                    <th>File</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($santri?->dokumen ?? collect() as $doc)
                                    <tr>
                                        <td class="text-capitalize">{{ str_replace('_', ' ', $doc->jenis_dokumen) }}</td>
                                        <td>
                                            @if ($doc->status_dokumen === 'valid')
                                                <span class="badge bg-success">Valid</span>
                                            @elseif ($doc->status_dokumen === 'revisi')
                                                <span class="badge bg-danger">Perlu Revisi</span>
                                            @else
                                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                                                Lihat File
                                            </a>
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
                </div>
            </div>
        </section>
    </div>
@endsection

