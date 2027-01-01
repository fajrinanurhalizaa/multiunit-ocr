@extends('templates.auth')
@section('title', 'Lupa Password')
@section('content')
 <h1 class="auth-title">Lupa Password</h1>
                    <p class="auth-subtitle text-center mb-4">Masukkan email Anda untuk mendapatkan tautan reset password Anda.</p>

                    <form action="{{ route('password.email') }}" method="POST" class="auth-form">
                        @csrf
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
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-xl @error('email') is-invalid @enderror" placeholder="Email" required autofocus>
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                        <div class="auth-form-footer d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                            <p class="text-gray-600 mb-0">Ingat akun Anda? <a href="{{ route('login') }}"
                                    class="font-bold">Masuk</a></p>
                        </div>
                        <div class="d-flex justify-content-center my-3">
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-2 d-inline-flex align-items-center justify-content-center gap-2 btn-auth-submit" data-loading-text="Loading...">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <span class="btn-text">Kirim</span>
                        </button>
                    </form>
                </div>
            </div>
@endsection
