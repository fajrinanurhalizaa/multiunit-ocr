@extends('templates.dashboard')

@section('title', 'Status & Bukti Pendaftaran')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12">
                    <h3>Status &amp; Bukti Pendaftaran</h3>
                    <p class="text-subtitle text-muted">Pantau status verifikasi pendaftaran santri baru Anda.</p>
                </div>
            </div>
        </div>

        @include('santri.partials.stepper', ['activeStepOverride' => 4])

        <div class="d-flex justify-content-start mb-3">
            <a href="{{ route('santri.pendaftaran.step2') }}" class="btn btn-primary shadow d-flex align-items-center">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                Sebelumnya
            </a>
        </div>

        <section class="section">
            <div id="pendaftaranAlertContainer">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Ringkasan Pendaftaran</h4>
                    @php
                        $statusBadge = match ($santri->status_pendaftaran) {
                            'diterima' => ['bg-success', 'Diterima'],
                            'ditolak' => ['bg-danger', 'Ditolak'],
                            'revisi' => ['bg-warning', 'Perlu Revisi'],
                            'menunggu_verifikasi', 'submitted' => ['bg-info', 'Menunggu Verifikasi'],
                            default => ['bg-secondary', 'Draft'],
                        };
                    @endphp
                    <span class="badge {{ $statusBadge[0] }} px-3 py-2">{{ $statusBadge[1] }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nomor Pendaftaran</label>
                            <input type="text" class="form-control" value="{{ $santri->nomor_pendaftaran }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Unit Pendidikan Tujuan</label>
                            <input type="text" class="form-control" value="{{ $santri->unitPendidikan?->nama_unit }} ({{ strtoupper($santri->unitPendidikan?->jenjang ?? '') }})" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Calon Santri</label>
                            <input type="text" class="form-control" value="{{ $santri->nama_santri }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIK</label>
                            <input type="text" class="form-control" value="{{ $santri->nik ?: '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Asal Sekolah</label>
                            <input type="text" class="form-control" value="{{ $santri->sekolah_asal ?: '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">No. HP (WhatsApp)</label>
                            <input type="text" class="form-control" value="{{ $santri->no_hp_wali ?: '-' }}" readonly>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Berkas Terunggah</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Jenis Dokumen</th>
                                    <th>Status</th>
                                    <th>File</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($santri->dokumen as $doc)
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

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-primary shadow" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Cetak Bukti Pendaftaran
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

