<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/simple-datatables/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/sweetalert2/sweetalert2.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="icon" href="{{ asset('assets/images/logo/logo.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/logo.png') }}" type="image/png">
    <style>
        .toggle-password:focus,
        .toggle-password:focus-visible {
            outline: none;
            box-shadow: none;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="{{ route('dashboard') }}"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" srcset=""></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        @if (auth()->user()?->role === 'admin_yayasan')
                            <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}" class='sidebar-link'>
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('admin.unit-pendidikan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.unit-pendidikan.index') }}" class='sidebar-link'>
                                    <i class="bi bi-building"></i>
                                    <span>Unit Pendidikan</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.petugas.index') }}" class='sidebar-link'>
                                    <i class="bi bi-person-badge-fill"></i>
                                    <span>Petugas Unit</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('admin.santri.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.santri.index') }}" class='sidebar-link'>
                                    <i class="bi bi-people-fill"></i>
                                    <span>Calon Santri</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('datatable') ? 'active' : '' }}">
                                <a href="{{ route('datatable') }}" class='sidebar-link'>
                                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                                    <span>Datatable</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                                <a href="{{ route('admin.profile') }}" class='sidebar-link'>
                                    <i class="bi bi-person-fill"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                        @elseif (auth()->user()?->role === 'petugas_unit')
                            <li class="sidebar-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('petugas.dashboard') }}" class='sidebar-link'>
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('petugas.santri.*') ? 'active' : '' }}">
                                <a href="{{ route('petugas.santri.index') }}" class='sidebar-link'>
                                    <i class="bi bi-people-fill"></i>
                                    <span>Calon Santri</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('petugas.profile') ? 'active' : '' }}">
                                <a href="{{ route('petugas.profile') }}" class='sidebar-link'>
                                    <i class="bi bi-person-fill"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                        @else
                            <li class="sidebar-item {{ request()->routeIs('santri.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('santri.dashboard') }}" class='sidebar-link'>
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('santri.profile') || request()->routeIs('santri.pendaftaran.*') ? 'active' : '' }}">
                                <a href="{{ route('santri.profile') }}" class='sidebar-link'>
                                    <i class="bi bi-person-fill"></i>
                                    <span>Profile</span>
                                </a>
                            </li>

                            <li class="sidebar-item {{ request()->routeIs('santri.password') ? 'active' : '' }}">
                                <a href="{{ route('santri.password') }}" class='sidebar-link'>
                                    <i class="bi bi-shield-lock-fill"></i>
                                    <span>Ubah Password</span>
                                </a>
                            </li>
                        @endif

                    </ul>
                </div>
                <div class="sidebar-footer">
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-box-arrow-left"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main" class='layout-navbar'>
            <header class='mb-3'>
                <nav class="navbar navbar-expand navbar-light ">
                    <div class="container-fluid">
                        <a href="#" class="burger-btn d-block">
                            <i class="bi bi-justify fs-3"></i>
                        </a>

                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <div class="dropdown ms-auto">
                                <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="user-menu d-flex align-items-center">
                                        <div class="user-name text-end me-3">
                                            <h5 class="mb-0 text-gray-600" style="font-size: 1.08rem;">{{ auth()->user()->nama_lengkap ?? 'User' }}</h5>
                                        </div>
                                        <div class="user-img d-flex align-items-center">
                                            <div class="avatar avatar-md">
                                                <img src="{{ auth()->user()?->avatar ?: asset('assets/images/logo/default.webp') }}" alt="Avatar" referrerpolicy="no-referrer" onerror="this.onerror=null;this.src='{{ asset('assets/images/logo/default.webp') }}';">
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="icon-mid bi bi-person me-2"></i>
                                            Profile</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="icon-mid bi bi-gear me-2"></i>
                                            Settings</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="icon-mid bi bi-box-arrow-left me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            </header>
            <div id="main-content">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    @if (request()->routeIs('admin.dashboard'))
        <script src="{{ asset('assets/vendors/apexcharts/apexcharts.js') }}"></script>
        <script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>
    @endif

    <script src="{{ asset('assets/vendors/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        function setButtonLoading(button, isLoading, loadingText = 'Loading...', defaultText = 'Save Changes') {
            if (!button) return;
            const spinner = button.querySelector('.spinner-border');
            const icon = button.querySelector('.btn-icon');
            const textEl = button.querySelector('.btn-text');

            button.disabled = isLoading;
            if (spinner) {
                spinner.classList.toggle('d-none', !isLoading);
            }
            if (icon) {
                icon.classList.toggle('d-none', isLoading);
            }
            if (textEl) {
                textEl.textContent = isLoading ? loadingText : defaultText;
            }
        }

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

        document.querySelectorAll('.alert.alert-dismissible').forEach((alertEl) => {
            setTimeout(() => {
                if (!alertEl.isConnected) return;
                alertEl.classList.remove('show');
                setTimeout(() => alertEl.remove(), 200);
            }, 5000);
        });

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.toggle-password');
            if (!btn) return;
            const input = btn.parentElement?.querySelector('input');
            const icon = btn.querySelector('i');
            if (!input || !icon) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !isPassword);
            icon.classList.toggle('bi-eye-slash', isPassword);
        });

        const newPasswordInput = document.getElementById('newPassword');
        const passwordRequirements = document.getElementById('passwordRequirements');
        if (newPasswordInput && passwordRequirements) {
            const rules = {
                length: (val) => val.length >= 8,
                upper: (val) => /[A-Z]/.test(val),
                lower: (val) => /[a-z]/.test(val),
                number: (val) => /[0-9]/.test(val),
            };

            newPasswordInput.addEventListener('input', () => {
                const val = newPasswordInput.value;
                Object.entries(rules).forEach(([key, check]) => {
                    const item = passwordRequirements.querySelector(`[data-rule="${key}"]`);
                    if (!item) return;
                    const icon = item.querySelector('i');
                    const passed = val.length > 0 && check(val);

                    item.classList.toggle('text-success', passed);
                    item.classList.toggle('text-muted', !passed);
                    if (icon) {
                        icon.classList.toggle('bi-check-circle-fill', passed);
                        icon.classList.toggle('bi-circle', !passed);
                    }
                });
            });
        }

        const inputPasFoto = document.getElementById('inputPasFoto');
        const pasFotoPreview = document.getElementById('pasFotoPreview');
        if (inputPasFoto && pasFotoPreview) {
            const defaultFotoSrc = pasFotoPreview.dataset.default || pasFotoPreview.src;
            inputPasFoto.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) {
                    pasFotoPreview.src = defaultFotoSrc;
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Ukuran File Terlalu Besar',
                        text: 'Ukuran Pas Foto tidak boleh lebih dari 2MB.',
                        confirmButtonText: 'OK',
                    });
                    inputPasFoto.value = '';
                    pasFotoPreview.src = defaultFotoSrc;
                    return;
                }
                const reader = new FileReader();
                reader.onload = (ev) => {
                    pasFotoPreview.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        const profileForm = document.getElementById('profileForm');
        if (profileForm) {
            const btnSaveProfile = document.getElementById('btnSaveProfile');
            const defaultLabel = btnSaveProfile?.querySelector('.btn-text')?.textContent || 'Simpan Perubahan';

            profileForm.addEventListener('submit', () => {
                setButtonLoading(btnSaveProfile, true, 'Loading...', defaultLabel);
            });
        }

        const santriPasswordForm = document.getElementById('santriPasswordForm');
        if (santriPasswordForm) {
            const btnSaveSantriPassword = document.getElementById('btnSaveSantriPassword');

            santriPasswordForm.addEventListener('submit', () => {
                setButtonLoading(btnSaveSantriPassword, true, 'Loading...', 'Simpan Password');
            });
        }

        const step1UnitForm = document.getElementById('step1UnitForm');
        if (step1UnitForm) {
            const unitInput = document.getElementById('selectedUnitIdInput');
            const lanjutButtons = step1UnitForm.querySelectorAll('.btn-unit-lanjutkan');
            let clickedUnitBtn = null;

            lanjutButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    clickedUnitBtn = btn;
                    if (unitInput) {
                        unitInput.value = btn.value;
                    }
                });
            });

            step1UnitForm.addEventListener('submit', (e) => {
                const activeBtn = e.submitter || clickedUnitBtn;
                if (activeBtn && unitInput && activeBtn.value) {
                    unitInput.value = activeBtn.value;
                }
                lanjutButtons.forEach((btn) => {
                    if (btn === activeBtn) {
                        setButtonLoading(btn, true, 'Loading...', 'Lanjutkan');
                    } else {
                        btn.disabled = true;
                    }
                });
            });
        }

        const dokumenFileInputs = document.querySelectorAll('.dokumen-file-input');
        if (dokumenFileInputs.length > 0) {
            const maxDocSize = 5 * 1024 * 1024;
            const objectUrls = new Map();

            dokumenFileInputs.forEach((input) => {
                input.addEventListener('change', (e) => {
                    const file = e.target.files?.[0];
                    const targetId = input.dataset.previewTarget;
                    const previewWrap = targetId ? document.getElementById(targetId) : null;

                    if (objectUrls.has(input.id)) {
                        URL.revokeObjectURL(objectUrls.get(input.id));
                        objectUrls.delete(input.id);
                    }

                    if (!file) {
                        if (previewWrap) {
                            previewWrap.classList.add('d-none');
                            previewWrap.classList.remove('d-flex');
                        }
                        return;
                    }

                    if (file.size > maxDocSize) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Ukuran File Terlalu Besar',
                            text: 'Ukuran dokumen tidak boleh lebih dari 5MB.',
                            confirmButtonText: 'OK',
                        });
                        input.value = '';
                        if (previewWrap) {
                            previewWrap.classList.add('d-none');
                            previewWrap.classList.remove('d-flex');
                        }
                        return;
                    }

                    if (previewWrap) {
                        const url = URL.createObjectURL(file);
                        objectUrls.set(input.id, url);
                        const link = previewWrap.querySelector('.btn-preview-link');
                        const info = previewWrap.querySelector('.selected-file-info');
                        if (link) {
                            link.href = url;
                        }
                        if (info) {
                            info.textContent = file.name;
                        }
                        previewWrap.classList.remove('d-none');
                        previewWrap.classList.add('d-flex');
                    }
                });
            });
        }

        const step2BiodataForm = document.getElementById('step2BiodataForm');
        if (step2BiodataForm) {
            let clickedStep2Btn = null;
            const step2Buttons = step2BiodataForm.querySelectorAll('.btn-step2-submit');

            step2Buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    clickedStep2Btn = btn;
                });
            });

            step2BiodataForm.addEventListener('submit', (e) => {
                const activeBtn = e.submitter || clickedStep2Btn || step2Buttons[0];
                if (activeBtn && activeBtn.name) {
                    let hiddenAction = step2BiodataForm.querySelector('input[type="hidden"][name="action"]');
                    if (!hiddenAction) {
                        hiddenAction = document.createElement('input');
                        hiddenAction.type = 'hidden';
                        hiddenAction.name = activeBtn.name;
                        step2BiodataForm.appendChild(hiddenAction);
                    }
                    hiddenAction.value = activeBtn.value;
                }

                step2Buttons.forEach((btn) => {
                    if (btn === activeBtn) {
                        const defaultText = btn.querySelector('.btn-text')?.textContent || 'Simpan';
                        setButtonLoading(btn, true, 'Loading...', defaultText);
                    } else {
                        btn.disabled = true;
                    }
                });
            });
        }

        const table1 = document.querySelector('#table1');
        if (table1) {
            let dataTable = new simpleDatatables.DataTable(table1);

            const dataModalEl = document.getElementById('dataModal');
            const dataModal = new bootstrap.Modal(dataModalEl, {
                backdrop: 'static',
                keyboard: false
            });
            const dataModalLabel = document.getElementById('dataModalLabel');
            const dataForm = document.getElementById('dataForm');
            const editRowIndexInput = document.getElementById('editRowIndex');
            const inputName = document.getElementById('inputName');
            const inputEmail = document.getElementById('inputEmail');
            const inputPhone = document.getElementById('inputPhone');
            const inputCity = document.getElementById('inputCity');
            const inputStatus = document.getElementById('inputStatus');
            const alertContainer = document.getElementById('alertContainer');

            let alertTimeout = null;
            function showDismissableAlert(message, type = 'success') {
                if (alertTimeout) {
                    clearTimeout(alertTimeout);
                }
                alertContainer.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                const alertEl = alertContainer.querySelector('.alert');
                alertTimeout = setTimeout(() => {
                    if (alertEl && document.body.contains(alertEl)) {
                        new bootstrap.Alert(alertEl).close();
                    }
                }, 5000);
            }

            function buildStatusBadge(status) {
                return status === 'Active'
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            }

            function buildActionButtons() {
                return `
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                        <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                    </div>
                `;
            }

            function renumberRows() {
                dataTable.data.forEach((row, idx) => {
                    if (row && row.cells && row.cells[0]) {
                        row.cells[0].textContent = String(idx + 1);
                    }
                });
                dataTable.update();
            }

            document.getElementById('btnTambah').addEventListener('click', () => {
                dataModalLabel.textContent = 'Tambah Data';
                editRowIndexInput.value = '';
                dataForm.reset();
                inputStatus.value = 'Active';
                dataModal.show();
            });

            table1.addEventListener('click', (e) => {
                const editBtn = e.target.closest('.btn-warning');
                const deleteBtn = e.target.closest('.btn-danger');
                if (!editBtn && !deleteBtn) return;

                const tr = e.target.closest('tr');
                if (!tr || typeof tr.dataIndex === 'undefined') return;
                const rowIndex = tr.dataIndex;
                const rowObj = dataTable.data[rowIndex];
                if (!rowObj) return;

                if (editBtn) {
                    dataModalLabel.textContent = 'Edit Data';
                    editRowIndexInput.value = String(rowIndex);
                    inputName.value = tr.cells[1].textContent.trim();
                    inputEmail.value = tr.cells[2].textContent.trim();
                    inputPhone.value = tr.cells[3].textContent.trim();
                    inputCity.value = tr.cells[4].textContent.trim();
                    inputStatus.value = tr.cells[5].textContent.trim();
                    dataModal.show();
                } else if (deleteBtn) {
                    const name = tr.cells[1].textContent.trim();
                    Swal.fire({
                        title: 'Hapus Data?',
                        text: `Apakah Anda yakin ingin menghapus data "${name}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            dataTable.rows().remove(rowIndex);
                            renumberRows();
                            showDismissableAlert(`Data <strong>${name}</strong> berhasil dihapus!`, 'success');
                        }
                    });
                }
            });

            const btnSaveData = document.getElementById('btnSaveData');
            dataForm.addEventListener('submit', (e) => {
                e.preventDefault();
                setButtonLoading(btnSaveData, true, 'Loading...', 'Simpan');

                const name = inputName.value.trim();
                const email = inputEmail.value.trim();
                const phone = inputPhone.value.trim();
                const city = inputCity.value.trim();
                const status = inputStatus.value;
                const editIdx = editRowIndexInput.value;

                setTimeout(() => {
                    if (editIdx === '') {
                        const nextNo = String(dataTable.data.length + 1);
                        dataTable.rows().add([
                            nextNo,
                            name,
                            email,
                            phone,
                            city,
                            buildStatusBadge(status),
                            buildActionButtons()
                        ]);
                        dataModal.hide();
                        showDismissableAlert(`Data <strong>${name}</strong> berhasil ditambahkan!`, 'success');
                    } else {
                        const idx = parseInt(editIdx, 10);
                        const row = dataTable.data[idx];
                        if (row) {
                            row.cells[1].textContent = name;
                            row.cells[2].textContent = email;
                            row.cells[3].textContent = phone;
                            row.cells[4].textContent = city;
                            row.cells[5].innerHTML = buildStatusBadge(status);
                            row.cells[6].innerHTML = buildActionButtons();
                            dataTable.update();
                        }
                        dataModal.hide();
                        showDismissableAlert(`Data <strong>${name}</strong> berhasil diperbarui!`, 'success');
                    }
                    setButtonLoading(btnSaveData, false, 'Loading...', 'Simpan');
                }, 400);
            });
        }
    </script>

    @stack('scripts')
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>