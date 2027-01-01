@extends('templates.auth')
@section('title', 'Reset Password')
@section('content')
 <h1 class="auth-title">Reset Password</h1>
                    <p class="auth-subtitle text-center mb-4">Masukkan password baru untuk akun Anda.</p>

                    <form action="{{ route('password.update') }}" method="POST" class="auth-form">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ $errors->first() }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email" name="email" value="{{ old('email', $email) }}" class="form-control form-control-xl @error('email') is-invalid @enderror" placeholder="Email" readonly required>
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" name="password" class="form-control form-control-xl @error('password') is-invalid @enderror" style="padding-right: 3rem;" placeholder="Password Baru" required autofocus>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <button type="button" class="form-control-icon border-0 bg-transparent toggle-password" style="left: auto; right: 0; cursor: pointer;" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" name="password_confirmation" class="form-control form-control-xl" style="padding-right: 3rem;" placeholder="Konfirmasi Password Baru" required>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <button type="button" class="form-control-icon border-0 bg-transparent toggle-password" style="left: auto; right: 0; cursor: pointer;" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-4 d-inline-flex align-items-center justify-content-center gap-2 btn-auth-submit" data-loading-text="Loading...">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <span class="btn-text">Simpan Password</span>
                        </button>
                    </form>
                </div>
            </div>
@endsection

