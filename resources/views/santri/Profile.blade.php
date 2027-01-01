@extends('templates.dashboard')

@section('title', 'Profil')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12">
                    <h3>Profil</h3>
                    <p class="text-subtitle text-muted">Lengkapi data diri Anda untuk unit <strong>{{ $santri->unitPendidikan?->nama_unit }}</strong> ({{ $santri->nomor_pendaftaran }}).</p>
                </div>
            </div>
        </div>

        @include('santri.partials.stepper', ['activeStepOverride' => 3])

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('santri.pendaftaran.step1') }}" class="btn btn-primary shadow d-flex align-items-center">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                Sebelumnya
            </a>
            <a href="{{ route('santri.pendaftaran.step4') }}" class="btn btn-primary shadow d-flex align-items-center @if(empty($santri->nik)) disabled @endif" @if(empty($santri->nik)) aria-disabled="true" tabindex="-1" @endif>
                Berikutnya
                <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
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
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <form id="step2BiodataForm" action="{{ route('santri.pendaftaran.step2.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">1. Identitas Diri (Wajib)</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light-info color-info d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bi bi-info-circle"></i>
                            <span>Gunakan foto formal ukuran 4x6 dengan latar belakang merah/biru.</span>
                        </div>

                        <div class="row g-4">
                            @php
                                $pasFotoUrl = str_starts_with((string) auth()->user()->avatar, '/storage/')
                                    ? auth()->user()->avatar
                                    : asset('assets/images/logo/default.webp');
                            @endphp
                            <div class="col-lg-4">
                                <div class="bg-light d-flex align-items-center justify-content-center" style="width: 100%; height: 276px; border: 1px dashed #ccc; overflow: hidden; border-radius: 4px;">
                                    <img id="pasFotoPreview"
                                        src="{{ $pasFotoUrl }}"
                                        data-default="{{ $pasFotoUrl }}"
                                        alt="Pas Foto"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/logo/default.webp') }}';"
                                        style="object-fit: cover; width: 100%; height: 100%;">
                                </div>
                                <div class="form-group text-center mt-2">
                                    <label for="inputPasFoto" class="form-label text-muted small mb-2">Upload Pas Foto (Max 2MB)</label>
                                    <input class="form-control @error('avatar') is-invalid @enderror" type="file" id="inputPasFoto" name="avatar" accept="image/jpeg,image/png,image/webp">
                                </div>
                            </div>

                            <div class="col-lg-8">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label for="inputNik" class="fw-bold">Nomor Induk Kependudukan (NIK) <span class="text-danger">*</span></label>
                                            <input type="text" name="nik" id="inputNik" class="form-control @error('nik') is-invalid @enderror" placeholder="16 digit NIK sesuai KK" maxlength="16" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)" value="{{ old('nik', $santri->nik) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label for="inputNamaSantri" class="fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_santri" id="inputNamaSantri" class="form-control @error('nama_santri') is-invalid @enderror" placeholder="Sesuai KK / Ijazah" value="{{ old('nama_santri', $santri->nama_santri ?? auth()->user()->nama_lengkap) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="inputTempatLahir" class="fw-bold">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_lahir" id="inputTempatLahir" class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Contoh: Tegal" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="inputTanggalLahir" class="fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir" id="inputTanggalLahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $santri->tanggal_lahir?->format('Y-m-d')) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="inputJenisKelamin" class="fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select name="jenis_kelamin" id="inputJenisKelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                                <option value="" disabled @selected(empty(old('jenis_kelamin', $santri->jenis_kelamin))) hidden>- Pilih Jenis Kelamin -</option>
                                                <option value="L" @selected(old('jenis_kelamin', $santri->jenis_kelamin) === 'L')>Laki - Laki</option>
                                                <option value="P" @selected(old('jenis_kelamin', $santri->jenis_kelamin) === 'P')>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="inputNoHpWali" class="fw-bold">No. HP (WhatsApp) <span class="text-danger">*</span></label>
                                            <input type="text" name="no_hp_wali" id="inputNoHpWali" class="form-control @error('no_hp_wali') is-invalid @enderror" placeholder="Contoh: 0895xxxxxxxx" value="{{ old('no_hp_wali', $santri->no_hp_wali ?? auth()->user()->no_hp) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">2. Data Orang Tua &amp; Tempat Tinggal</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="inputNamaAyah" class="fw-bold">Nama Ayah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ayah" id="inputNamaAyah" class="form-control @error('nama_ayah') is-invalid @enderror" placeholder="Masukkan nama ayah" value="{{ old('nama_ayah', $santri->nama_ayah) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="inputNamaIbu" class="fw-bold">Nama Ibu <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ibu" id="inputNamaIbu" class="form-control @error('nama_ibu') is-invalid @enderror" placeholder="Masukkan nama ibu" value="{{ old('nama_ibu', $santri->nama_ibu) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="inputAlamat" class="fw-bold">Alamat Lengkap (Sesuai KK) <span class="text-danger">*</span></label>
                                <textarea name="alamat" id="inputAlamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Kode Pos" required>{{ old('alamat', $santri->alamat) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">3. Data Akademik &amp; Berkas Persyaratan</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="inputSekolahAsal" class="fw-bold">Asal Sekolah <span class="text-danger">*</span></label>
                                <input type="text" name="sekolah_asal" id="inputSekolahAsal" class="form-control @error('sekolah_asal') is-invalid @enderror" placeholder="Contoh: SDN 1 Kalibakung" value="{{ old('sekolah_asal', $santri->sekolah_asal) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="inputNisn" class="fw-bold">NISN</label>
                                <input type="text" name="nisn" id="inputNisn" class="form-control @error('nisn') is-invalid @enderror" placeholder="Opsional" value="{{ old('nisn', $santri->nisn) }}">
                            </div>
                        </div>

                        <div class="alert alert-light-info color-info d-flex align-items-center gap-2 my-3" role="alert">
                            <i class="bi bi-info-circle"></i>
                            <span>Unggah berkas persyaratan dalam format JPG, PNG, atau PDF (maksimal 5MB per file).</span>
                        </div>

                        <div class="row mt-2">
                            @php
                                $berkasList = [
                                    'kartu_keluarga' => ['label' => 'Kartu Keluarga (KK)', 'note' => 'Wajib — digunakan untuk verifikasi biodata & OCR.'],
                                    'ijazah' => ['label' => 'Ijazah / SKL ('.($santri->unitPendidikan?->syarat_ijazah_asal ?? '-').')', 'note' => 'Kosongkan sementara jika belum menerima Ijazah/SKL.'],
                                    'akta_kelahiran' => ['label' => 'Akta Kelahiran', 'note' => 'Wajib — pastikan nama dan tanggal lahir terbaca jelas.'],
                                    'sertifikat' => ['label' => 'Sertifikat / Piagam Prestasi (Opsional)', 'note' => 'Opsional jika memiliki prestasi akademik/non-akademik.'],
                                ];
                            @endphp

                            @foreach ($berkasList as $field => $meta)
                                @php $doc = $dokumenMap->get($field); @endphp
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="file_{{ $field }}" class="fw-bold">{{ $meta['label'] }} <span class="text-muted fw-normal">(Max 5MB)</span></label>
                                        <input type="file" name="{{ $field }}" id="file_{{ $field }}" class="form-control dokumen-file-input @error($field) is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf" data-label="{{ $meta['label'] }}" data-preview-target="preview_{{ $field }}">
                                        <small class="text-muted d-block mt-1"><i class="bi bi-info-circle"></i> {{ $meta['note'] }}</small>

                                        <div id="preview_{{ $field }}" class="mt-2 d-none align-items-center flex-wrap gap-2">
                                            <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info text-white btn-preview-link">
                                                Lihat File Dipilih
                                            </a>
                                            <small class="text-muted selected-file-info"></small>
                                        </div>

                                        @if ($doc)
                                            <div class="mt-2 d-flex align-items-center flex-wrap gap-2">
                                                <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                                                    Lihat File Tersimpan
                                                </a>
                                                @if ($doc->status_dokumen === 'valid')
                                                    <span class="badge bg-success">Valid</span>
                                                @elseif ($doc->status_dokumen === 'revisi')
                                                    <span class="badge bg-danger">Perlu Revisi</span>
                                                @else
                                                    <span class="badge bg-warning">Menunggu Verifikasi</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" name="action" value="submit" class="btn btn-primary btn-lg shadow d-inline-flex align-items-center gap-2 btn-step2-submit">
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <span class="btn-text">Simpan &amp; Kirim Pendaftaran</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
