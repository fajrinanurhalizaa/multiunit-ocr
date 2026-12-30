<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Mazer Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/simple-datatables/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/sweetalert2/sweetalert2.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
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
                        <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <a href="{{ route('dashboard') }}" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item {{ request()->routeIs('datatable') ? 'active' : '' }}">
                            <a href="{{ route('datatable') }}" class='sidebar-link'>
                                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                                <span>Datatable</span>
                            </a>
                        </li>

                        <li class="sidebar-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                            <a href="{{ route('profile') }}" class='sidebar-link'>
                                <i class="bi bi-person-fill"></i>
                                <span>Profile</span>
                            </a>
                        </li>

                    </ul>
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
                            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                                <li class="nav-item dropdown me-1">
                                    <a class="nav-link active dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class='bi bi-envelope bi-sub fs-4 text-gray-600'></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <h6 class="dropdown-header">Mail</h6>
                                        </li>
                                        <li><a class="dropdown-item" href="#">No new mail</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item dropdown me-3">
                                    <a class="nav-link active dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class='bi bi-bell bi-sub fs-4 text-gray-600'></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <h6 class="dropdown-header">Notifications</h6>
                                        </li>
                                        <li><a class="dropdown-item">No notification available</a></li>
                                    </ul>
                                </li>
                            </ul>
                            <div class="dropdown">
                                <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="user-menu d-flex">
                                        <div class="user-name text-end me-3">
                                            <h6 class="mb-0 text-gray-600">John Ducky</h6>
                                            <p class="mb-0 text-sm text-gray-600">Administrator</p>
                                        </div>
                                        <div class="user-img d-flex align-items-center">
                                            <div class="avatar avatar-md">
                                                <img src="{{ asset('assets/images/logo/default.webp') }}">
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
                                    <li><a class="dropdown-item" href="#"><i
                                                class="icon-mid bi bi-box-arrow-left me-2"></i> Logout</a></li>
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

    @if (request()->routeIs('dashboard'))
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

        const profileForm = document.getElementById('profileForm');
        if (profileForm) {
            const btnSaveProfile = document.getElementById('btnSaveProfile');
            const profileAlertContainer = document.getElementById('profileAlertContainer');

            profileForm.addEventListener('submit', (e) => {
                e.preventDefault();
                setButtonLoading(btnSaveProfile, true, 'Loading...', 'Save Changes');

                setTimeout(() => {
                    setButtonLoading(btnSaveProfile, false, 'Loading...', 'Save Changes');
                    if (profileAlertContainer) {
                        profileAlertContainer.innerHTML = `
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                Profile berhasil diperbarui!
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `;
                    }
                }, 800);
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
                setButtonLoading(btnSaveData, true, 'Processing...', 'Simpan');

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
                    setButtonLoading(btnSaveData, false, 'Processing...', 'Simpan');
                }, 400);
            });
        }
    </script>

    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>