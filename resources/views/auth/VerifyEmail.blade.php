@extends('templates.auth')
@section('title', 'Verifikasi Email')
@section('content')
 <h1 class="auth-title">Verifikasi Email</h1>
                    <p class="auth-subtitle text-center mb-4">Kami telah mengirimkan tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Silakan buka email Anda dan klik tautan verifikasi untuk melanjutkan.</p>

                    <div class="auth-form-footer">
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

                    <form action="{{ route('verification.send') }}" method="POST" class="auth-form mt-3">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg d-inline-flex align-items-center justify-content-center gap-2 btn-auth-submit" data-loading-text="Loading...">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <span class="btn-text">Kirim Ulang Tautan Verifikasi</span>
                        </button>
                    </form>

                    <form action="{{ route('logout') }}" method="POST" class="mt-3 logout-form">
                        @csrf
                        <button type="submit" class="btn btn-link btn-block text-muted text-decoration-none">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
@endsection
