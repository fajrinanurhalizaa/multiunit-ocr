@extends('templates.dashboard')

@section('title', 'Profile Admin Yayasan')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Profile Admin Yayasan</h3>
                    <p class="text-subtitle text-muted">Kelola informasi akun Admin Yayasan Anda.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div id="profileAlertContainer">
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
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Akun</h4>
                </div>

                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-xl me-3">
                            <img src="{{ auth()->user()->avatar ?: asset('assets/images/logo/default.webp') }}" alt="Avatar" referrerpolicy="no-referrer" onerror="this.onerror=null;this.src='{{ asset('assets/images/logo/default.webp') }}';">
                        </div>
                        <div>
                            <h5 class="mb-1">{{ auth()->user()->nama_lengkap }}</h5>
                            <p class="text-muted mb-0">Admin Yayasan</p>
                        </div>
                    </div>

                    <form id="profileForm" action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputNamaLengkap">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" id="inputNamaLengkap" placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap', auth()->user()->nama_lengkap) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="inputEmail">Email</label>
                                    <input type="email" class="form-control" id="inputEmail" value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputPhone">No. HP</label>
                                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" id="inputPhone" placeholder="Masukkan nomor HP" value="{{ old('no_hp', auth()->user()->no_hp) }}">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5 class="mb-1">Ubah Password</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                @if (! empty(auth()->user()->password))
                                    <div class="form-group">
                                        <label for="currentPassword">Password Saat Ini</label>
                                        <div class="position-relative">
                                            <input type="password" name="current_password" class="form-control pe-5 @error('current_password') is-invalid @enderror" id="currentPassword" placeholder="Masukkan password saat ini">
                                            <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-muted pe-3 toggle-password" style="cursor: pointer;" aria-label="Toggle password visibility">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="mt-1 text-end">
                                            <button type="button" class="btn btn-link p-0 text-sm font-bold text-decoration-none" onclick="document.getElementById('profileForgotForm').submit()">Lupa Password?</button>
                                        </div>
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label for="newPassword">Password Baru</label>
                                    <div class="position-relative">
                                        <input type="password" name="password" class="form-control pe-5 @error('password') is-invalid @enderror" id="newPassword" placeholder="Masukkan password baru">
                                        <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-muted pe-3 toggle-password" style="cursor: pointer;" aria-label="Toggle password visibility">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="confirmPassword">Konfirmasi Password Baru</label>
                                    <div class="position-relative">
                                        <input type="password" name="password_confirmation" class="form-control pe-5" id="confirmPassword" placeholder="Ulangi password baru">
                                        <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-muted pe-3 toggle-password" style="cursor: pointer;" aria-label="Toggle password visibility">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="pt-md-4">
                                    <small class="text-dark d-block mb-2 fw-bold">Persyaratan Password:</small>
                                    <ul class="list-unstyled mb-0 text-sm password-requirements" id="passwordRequirements">
                                        <li data-rule="length" class="text-muted mb-1"><i class="bi bi-circle me-1"></i> Minimal 8 karakter</li>
                                        <li data-rule="upper" class="text-muted mb-1"><i class="bi bi-circle me-1"></i> Mengandung minimal 1 huruf besar (A-Z)</li>
                                        <li data-rule="lower" class="text-muted mb-1"><i class="bi bi-circle me-1"></i> Mengandung minimal 1 huruf kecil (a-z)</li>
                                        <li data-rule="number" class="text-muted"><i class="bi bi-circle me-1"></i> Mengandung minimal 1 angka (0-9)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" id="btnSaveProfile" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <span class="btn-text">Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>

                    <form id="profileForgotForm" action="{{ route('profile.forgot-password') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
