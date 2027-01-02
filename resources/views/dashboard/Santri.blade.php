@extends('templates.dashboard')

@section('title', 'Calon Santri')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Calon Santri</h3>
                    <p class="text-subtitle text-muted">Kelola akun pendaftar calon santri baru.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div id="santriAlertContainer">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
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
                <div class="card-header d-flex justify-content-between align-items-center pb-3">
                    <h5 class="card-title mb-0">Daftar Akun Calon Santri</h5>
                    <button type="button" id="btnTambahSantri"
                        class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-1"
                        data-store-url="{{ route('admin.santri.store') }}">
                        <i class="bi bi-plus fs-5 lh-1"></i>
                        <span>Tambah Santri</span>
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped w-100" id="tableSantri" data-ajax-url="{{ route('admin.santri.index') }}">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Sekolah Asal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Tambah / Edit Calon Santri -->
    <div class="modal fade text-left" id="santriModal" tabindex="-1" role="dialog"
        aria-labelledby="santriModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="santriModalLabel">Tambah Calon Santri</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="santriForm" action="{{ route('admin.santri.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="santriFormMethod" value="POST">
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="santriNama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="santriNama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="santriEmail" class="form-label">Email</label>
                            <input type="email" name="email" id="santriEmail" class="form-control" placeholder="Masukkan email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="santriNoHp" class="form-label">No. HP</label>
                            <input type="text" name="no_hp" id="santriNoHp" class="form-control" placeholder="Masukkan nomor HP" required>
                        </div>
                        <div class="form-group mb-1">
                            <label for="santriPassword" class="form-label">Password</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="santriPassword" class="form-control pe-5" placeholder="Minimal 8 karakter" minlength="8" required>
                                <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-muted pe-3 toggle-password" style="cursor: pointer;" aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small id="santriPasswordHelp" class="text-muted d-none">Kosongkan jika tidak ingin mengubah password.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btnSaveSantri" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <i class="bi bi-check2 btn-icon"></i>
                            <span class="btn-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="deleteSantriForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        const tableSantri = document.querySelector('#tableSantri');
        if (tableSantri) {
            $.fn.dataTable.ext.errMode = 'none';
            let retrySantri = 0;
            const dtSantri = $('#tableSantri').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: tableSantri.dataset.ajaxUrl,
                    cache: false,
                    timeout: 15000,
                    error: function (xhr, status) {
                        if (xhr.status === 401 || xhr.status === 419) {
                            window.location.reload();
                            return;
                        }
                        if (status !== 'abort' && retrySantri < 2) {
                            retrySantri++;
                            setTimeout(() => dtSantri.ajax.reload(null, false), 1500);
                        }
                    }
                },
                drawCallback: function () { retrySantri = 0; },
                language: {
                    processing: 'Memuat data...',
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(difilter dari _MAX_ total data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data tersedia',
                    paginate: { first: '«', last: '»', next: '›', previous: '‹' }
                },
                order: [[1, 'asc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama_lengkap', name: 'nama_lengkap' },
                    { data: 'email', name: 'email' },
                    { data: 'no_hp', name: 'no_hp' },
                    { data: 'sekolah_asal', name: 'calonSantri.sekolah_asal', orderable: false },
                    { data: 'status', name: 'email_verified_at', searchable: false },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            const santriModalEl = document.getElementById('santriModal');
            const santriModal = new bootstrap.Modal(santriModalEl, {
                backdrop: 'static',
                keyboard: false
            });
            const santriModalLabel = document.getElementById('santriModalLabel');
            const santriForm = document.getElementById('santriForm');
            const santriFormMethod = document.getElementById('santriFormMethod');
            const santriNama = document.getElementById('santriNama');
            const santriEmail = document.getElementById('santriEmail');
            const santriNoHp = document.getElementById('santriNoHp');
            const santriPassword = document.getElementById('santriPassword');
            const santriPasswordHelp = document.getElementById('santriPasswordHelp');
            const btnSaveSantri = document.getElementById('btnSaveSantri');
            const deleteSantriForm = document.getElementById('deleteSantriForm');

            document.getElementById('btnTambahSantri')?.addEventListener('click', (e) => {
                const btn = e.currentTarget;
                santriModalLabel.textContent = 'Tambah Calon Santri';
                santriForm.action = btn.dataset.storeUrl;
                santriFormMethod.value = 'POST';
                santriForm.reset();
                santriPassword.required = true;
                santriPasswordHelp.classList.add('d-none');
                santriModal.show();
            });

            tableSantri.addEventListener('click', (e) => {
                const deleteBtn = e.target.closest('.btn-delete-santri');

                if (deleteBtn) {
                    const nama = deleteBtn.dataset.nama || 'calon santri ini';
                    Swal.fire({
                        title: 'Hapus Calon Santri?',
                        text: `Apakah Anda yakin ingin menghapus "${nama}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            deleteSantriForm.action = deleteBtn.dataset.deleteUrl;
                            deleteSantriForm.submit();
                        }
                    });
                }
            });

            santriForm.addEventListener('submit', () => {
                setButtonLoading(btnSaveSantri, true, 'Loading...', 'Simpan');
            });
        }
    </script>
@endpush

