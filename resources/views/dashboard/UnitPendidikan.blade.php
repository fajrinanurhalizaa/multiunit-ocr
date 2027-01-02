@extends('templates.dashboard')

@section('title', 'Unit Pendidikan')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Unit Pendidikan</h3>
                    <p class="text-subtitle text-muted">Kelola master unit pendidikan, kuota penerimaan, dan syarat ijazah asal.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div id="unitAlertContainer">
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
                    <h5 class="card-title mb-0">Daftar Unit Pendidikan</h5>
                    <button type="button" id="btnTambahUnit"
                        class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-1"
                        data-store-url="{{ route('admin.unit-pendidikan.store') }}">
                        <i class="bi bi-plus fs-5 lh-1"></i>
                        <span>Tambah Unit</span>
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped w-100" id="tableUnits" data-ajax-url="{{ route('admin.unit-pendidikan.index') }}">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Unit</th>
                                    <th>Jenjang</th>
                                    <th>Kuota</th>
                                    <th>Syarat Ijazah Asal</th>
                                    <th>Petugas</th>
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

    <!-- Modal Tambah / Edit Unit Pendidikan -->
    <div class="modal fade text-left" id="unitModal" tabindex="-1" role="dialog"
        aria-labelledby="unitModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="unitModalLabel">Tambah Unit Pendidikan</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="unitForm" action="{{ route('admin.unit-pendidikan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="unitFormMethod" value="POST">
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="unitNama" class="form-label">Nama Unit</label>
                            <input type="text" name="nama_unit" id="unitNama" class="form-control" placeholder="Contoh: SMP Darussalam" maxlength="50" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="unitJenjang" class="form-label">Jenjang</label>
                            <select name="jenjang" id="unitJenjang" class="form-select" required>
                                <option value="pondok">Pondok</option>
                                <option value="sd">SD</option>
                                <option value="smp">SMP</option>
                                <option value="ma">MA</option>
                                <option value="smk">SMK</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="unitKuota" class="form-label">Kuota Penerimaan</label>
                            <input type="number" name="kuota_penerimaan" id="unitKuota" class="form-control" placeholder="Contoh: 120" min="0" value="0" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="unitSyarat" class="form-label">Syarat Ijazah Asal</label>
                            <input type="text" name="syarat_ijazah_asal" id="unitSyarat" class="form-control" placeholder="Contoh: Ijazah SD / MI" maxlength="50" required>
                        </div>
                        <div class="form-group mb-1">
                            <label for="unitStatus" class="form-label">Status</label>
                            <select name="status_aktif" id="unitStatus" class="form-select" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btnSaveUnit" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <i class="bi bi-check2 btn-icon"></i>
                            <span class="btn-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="deleteUnitForm" method="POST" class="d-none">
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
        const tableUnits = document.querySelector('#tableUnits');
        if (tableUnits) {
            $.fn.dataTable.ext.errMode = 'none';
            let retryUnits = 0;
            const dtUnits = $('#tableUnits').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: tableUnits.dataset.ajaxUrl,
                    cache: false,
                    timeout: 15000,
                    error: function (xhr, status) {
                        if (xhr.status === 401 || xhr.status === 419) {
                            window.location.reload();
                            return;
                        }
                        if (status !== 'abort' && retryUnits < 2) {
                            retryUnits++;
                            setTimeout(() => dtUnits.ajax.reload(null, false), 1500);
                        }
                    }
                },
                drawCallback: function () { retryUnits = 0; },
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
                    { data: 'nama_unit', name: 'nama_unit' },
                    { data: 'jenjang', name: 'jenjang' },
                    { data: 'kuota_penerimaan', name: 'kuota_penerimaan' },
                    { data: 'syarat_ijazah_asal', name: 'syarat_ijazah_asal' },
                    { data: 'petugas_count', name: 'petugas_count', searchable: false },
                    { data: 'status_aktif', name: 'status_aktif', searchable: false },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            const unitModalEl = document.getElementById('unitModal');
            const unitModal = new bootstrap.Modal(unitModalEl, {
                backdrop: 'static',
                keyboard: false
            });
            const unitModalLabel = document.getElementById('unitModalLabel');
            const unitForm = document.getElementById('unitForm');
            const unitFormMethod = document.getElementById('unitFormMethod');
            const unitNama = document.getElementById('unitNama');
            const unitJenjang = document.getElementById('unitJenjang');
            const unitKuota = document.getElementById('unitKuota');
            const unitSyarat = document.getElementById('unitSyarat');
            const unitStatus = document.getElementById('unitStatus');
            const btnSaveUnit = document.getElementById('btnSaveUnit');
            const deleteUnitForm = document.getElementById('deleteUnitForm');

            document.getElementById('btnTambahUnit')?.addEventListener('click', (e) => {
                const btn = e.currentTarget;
                unitModalLabel.textContent = 'Tambah Unit Pendidikan';
                unitForm.action = btn.dataset.storeUrl;
                unitFormMethod.value = 'POST';
                unitForm.reset();
                unitJenjang.value = 'pondok';
                unitKuota.value = '0';
                unitStatus.value = '1';
                unitModal.show();
            });

            tableUnits.addEventListener('click', (e) => {
                const editBtn = e.target.closest('.btn-edit-unit');
                const deleteBtn = e.target.closest('.btn-delete-unit');

                if (editBtn) {
                    unitModalLabel.textContent = 'Edit Unit Pendidikan';
                    unitForm.action = editBtn.dataset.updateUrl;
                    unitFormMethod.value = 'PUT';
                    unitNama.value = editBtn.dataset.namaUnit || '';
                    unitJenjang.value = editBtn.dataset.jenjang || 'pondok';
                    unitKuota.value = editBtn.dataset.kuota || '0';
                    unitSyarat.value = editBtn.dataset.syarat || '';
                    unitStatus.value = editBtn.dataset.status || '1';
                    unitModal.show();
                } else if (deleteBtn) {
                    const namaUnit = deleteBtn.dataset.namaUnit || 'unit ini';
                    Swal.fire({
                        title: 'Hapus Unit Pendidikan?',
                        text: `Apakah Anda yakin ingin menghapus "${namaUnit}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            deleteUnitForm.action = deleteBtn.dataset.deleteUrl;
                            deleteUnitForm.submit();
                        }
                    });
                }
            });

            unitForm.addEventListener('submit', () => {
                setButtonLoading(btnSaveUnit, true, 'Loading...', 'Simpan');
            });
        }
    </script>
@endpush

