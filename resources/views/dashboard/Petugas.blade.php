@extends('templates.dashboard')

@section('title', 'Petugas Unit')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Petugas Unit</h3>
                    <p class="text-subtitle text-muted">Kelola akun petugas verifikasi untuk setiap unit pendidikan.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div id="petugasAlertContainer">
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
                    <h5 class="card-title mb-0">Daftar Petugas Unit</h5>
                    <button type="button" id="btnTambahPetugas"
                        class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-1"
                        data-store-url="{{ route('admin.petugas.store') }}">
                        <i class="bi bi-plus fs-5 lh-1"></i>
                        <span>Tambah Petugas</span>
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped w-100" id="tablePetugas" data-ajax-url="{{ route('admin.petugas.index') }}">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Unit Pendidikan</th>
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

    <!-- Modal Tambah / Edit Petugas Unit -->
    <div class="modal fade text-left" id="petugasModal" tabindex="-1" role="dialog"
        aria-labelledby="petugasModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="petugasModalLabel">Tambah Petugas Unit</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="petugasForm" action="{{ route('admin.petugas.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="petugasFormMethod" value="POST">
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="petugasNama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="petugasNama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="petugasEmail" class="form-label">Email</label>
                            <input type="email" name="email" id="petugasEmail" class="form-control" placeholder="Masukkan email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="petugasNoHp" class="form-label">No. HP</label>
                            <input type="text" name="no_hp" id="petugasNoHp" class="form-control" placeholder="Masukkan nomor HP" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="petugasUnitId" class="form-label">Unit Pendidikan</label>
                            <select name="unit_id" id="petugasUnitId" class="form-select" required>
                                <option value="">-- Pilih Unit Pendidikan --</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->nama_unit }} ({{ strtoupper($unit->jenjang) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-1">
                            <label for="petugasPassword" class="form-label">Password</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="petugasPassword" class="form-control pe-5" placeholder="Minimal 8 karakter" minlength="8" required>
                                <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-muted pe-3 toggle-password" style="cursor: pointer;" aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small id="petugasPasswordHelp" class="text-muted d-none">Kosongkan jika tidak ingin mengubah password.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btnSavePetugas" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <i class="bi bi-check2 btn-icon"></i>
                            <span class="btn-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="deletePetugasForm" method="POST" class="d-none">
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
        const tablePetugas = document.querySelector('#tablePetugas');
        if (tablePetugas) {
            $.fn.dataTable.ext.errMode = 'none';
            let retryPetugas = 0;
            const dtPetugas = $('#tablePetugas').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: tablePetugas.dataset.ajaxUrl,
                    cache: false,
                    timeout: 15000,
                    error: function (xhr, status) {
                        if (xhr.status === 401 || xhr.status === 419) {
                            window.location.reload();
                            return;
                        }
                        if (status !== 'abort' && retryPetugas < 2) {
                            retryPetugas++;
                            setTimeout(() => dtPetugas.ajax.reload(null, false), 1500);
                        }
                    }
                },
                drawCallback: function () { retryPetugas = 0; },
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
                    { data: 'unit', name: 'unitPendidikan.nama_unit', orderable: false },
                    { data: 'status', name: 'email_verified_at', searchable: false },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            const petugasModalEl = document.getElementById('petugasModal');
            const petugasModal = new bootstrap.Modal(petugasModalEl, {
                backdrop: 'static',
                keyboard: false
            });
            const petugasModalLabel = document.getElementById('petugasModalLabel');
            const petugasForm = document.getElementById('petugasForm');
            const petugasFormMethod = document.getElementById('petugasFormMethod');
            const petugasNama = document.getElementById('petugasNama');
            const petugasEmail = document.getElementById('petugasEmail');
            const petugasNoHp = document.getElementById('petugasNoHp');
            const petugasUnitId = document.getElementById('petugasUnitId');
            const petugasPassword = document.getElementById('petugasPassword');
            const petugasPasswordHelp = document.getElementById('petugasPasswordHelp');
            const btnSavePetugas = document.getElementById('btnSavePetugas');
            const deletePetugasForm = document.getElementById('deletePetugasForm');

            document.getElementById('btnTambahPetugas')?.addEventListener('click', (e) => {
                const btn = e.currentTarget;
                petugasModalLabel.textContent = 'Tambah Petugas Unit';
                petugasForm.action = btn.dataset.storeUrl;
                petugasFormMethod.value = 'POST';
                petugasForm.reset();
                petugasUnitId.value = '';
                petugasPassword.required = true;
                petugasPasswordHelp.classList.add('d-none');
                petugasModal.show();
            });

            tablePetugas.addEventListener('click', (e) => {
                const editBtn = e.target.closest('.btn-edit-petugas');
                const deleteBtn = e.target.closest('.btn-delete-petugas');

                if (editBtn) {
                    petugasModalLabel.textContent = 'Edit Petugas Unit';
                    petugasForm.action = editBtn.dataset.updateUrl;
                    petugasFormMethod.value = 'PUT';
                    petugasNama.value = editBtn.dataset.nama || '';
                    petugasEmail.value = editBtn.dataset.email || '';
                    petugasNoHp.value = editBtn.dataset.noHp || '';
                    petugasUnitId.value = editBtn.dataset.unitId || '';
                    petugasPassword.value = '';
                    petugasPassword.required = false;
                    petugasPasswordHelp.classList.remove('d-none');
                    petugasModal.show();
                } else if (deleteBtn) {
                    const nama = deleteBtn.dataset.nama || 'petugas ini';
                    Swal.fire({
                        title: 'Hapus Petugas Unit?',
                        text: `Apakah Anda yakin ingin menghapus "${nama}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            deletePetugasForm.action = deleteBtn.dataset.deleteUrl;
                            deletePetugasForm.submit();
                        }
                    });
                }
            });

            petugasForm.addEventListener('submit', () => {
                setButtonLoading(btnSavePetugas, true, 'Loading...', 'Simpan');
            });
        }
    </script>
@endpush

