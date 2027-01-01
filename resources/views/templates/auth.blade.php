<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/sweetalert2/sweetalert2.min.css') }}">
    <link rel="icon" href="{{ asset('assets/images/logo/logo.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/logo.png') }}" type="image/png">
    <style>
        .toggle-password:focus,
        .toggle-password:focus-visible {
            outline: none;
            box-shadow: none;
        }
    </style>
</head>

<body>
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-6 col-12">
                <div id="auth-left">
                    @yield('content')
              <div class="col-lg-6 d-none d-lg-block">
                <div id="auth-right">
                    <div class="auth-right-box">
                        <img src="{{ asset('assets/images/logo/logo_full.png') }}" alt="Logo" class="auth-right-logo">
                    </div>

                    <div class="auth-right-content">
                        <h2 class="auth-right-title">Sistem Penerimaan Santri Baru</h2>
                        <span class="auth-right-year">Tahun Ajaran 2026 / 2027</span>

                        <div class="auth-right-features">
                            <div class="auth-right-feature">
                                <i class="bi bi-building"></i>
                                <div>
                                    <strong>Multiunit</strong>
                                    <small>Pondok, SD, SMP, MA &amp; SMK</small>
                                </div>
                            </div>
                            <div class="auth-right-feature">
                                <i class="bi bi-file-earmark-arrow-up"></i>
                                <div>
                                    <strong>Berkas Online</strong>
                                    <small>Unggah dokumen cepat &amp; praktis</small>
                                </div>
                            </div>
                            <div class="auth-right-feature">
                                <i class="bi bi-patch-check"></i>
                                <div>
                                    <strong>Pantau Status</strong>
                                    <small>Hasil verifikasi secara real-time</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?hl=id" async defer></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = btn.closest('.form-group')?.querySelector('input');
                const icon = btn.querySelector('i');
                if (!input || !icon) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            });
        });

        function setAuthButtonLoading(button, isLoading) {
            if (!button) return;
            const spinner = button.querySelector('.spinner-border');
            const icon = button.querySelector('.btn-icon');
            const textEl = button.querySelector('.btn-text');

            if (!button.dataset.defaultText && textEl) {
                button.dataset.defaultText = textEl.textContent;
            }

            button.disabled = isLoading;
            if (spinner) {
                spinner.classList.toggle('d-none', !isLoading);
            }
            if (icon) {
                icon.classList.toggle('d-none', isLoading);
            }
            if (textEl) {
                textEl.textContent = isLoading
                    ? (button.dataset.loadingText || 'Loading...')
                    : button.dataset.defaultText;
            }
        }

        document.querySelectorAll('.auth-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                const submitBtn = form.querySelector('.btn-auth-submit');
                if (form.getAttribute('action') === '#') {
                    e.preventDefault();
                    setAuthButtonLoading(submitBtn, true);
                    setTimeout(() => setAuthButtonLoading(submitBtn, false), 600);
                    return;
                }
                setAuthButtonLoading(submitBtn, true);
            });
        });

        document.querySelectorAll('.btn-google-auth').forEach((btn) => {
            btn.addEventListener('click', () => {
                setAuthButtonLoading(btn, true);
            });
        });

        document.querySelectorAll('.logout-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                Swal.fire({
                    title: 'Keluar dari Akun?',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>

</html>