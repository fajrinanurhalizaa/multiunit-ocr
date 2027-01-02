@extends('templates.dashboard')

@section('title', 'Calon Santri')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12">
                    <h3>Calon Santri</h3>
                    <p class="text-subtitle text-muted">
                        Daftar pendaftar calon santri pada unit
                        <strong>{{ $unit?->nama_unit ?? 'Belum Ditugaskan' }}</strong>.
                    </p>
                </div>
            </div>
        </div>

        <section class="section">
            <div id="petugasSantriAlertContainer">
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
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center pb-3">
                    <h5 class="card-title mb-0">Daftar Calon Santri</h5>
                    @if ($unit)
                        <span class="badge bg-light-primary px-3 py-2">{{ $unit->nama_unit }}</span>
                    @endif
                </div>
                <div class="card-body">
                    @if (! $unit)
                        <div class="alert alert-warning mb-0">
                            Akun Anda belum ditugaskan ke unit pendidikan mana pun. Silakan hubungi Admin Yayasan.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped w-100" id="tablePetugasSantri" data-ajax-url="{{ route('petugas.santri.index') }}">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No. Pendaftaran</th>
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
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        const tablePetugasSantri = document.querySelector('#tablePetugasSantri');
        if (tablePetugasSantri) {
            $.fn.dataTable.ext.errMode = 'none';
            let retryPetugasSantri = 0;
            const dtPetugasSantri = $('#tablePetugasSantri').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: tablePetugasSantri.dataset.ajaxUrl,
                    cache: false,
                    timeout: 15000,
                    error: function (xhr, status) {
                        if (xhr.status === 401 || xhr.status === 419) {
                            window.location.reload();
                            return;
                        }
                        if (status !== 'abort' && retryPetugasSantri < 2) {
                            retryPetugasSantri++;
                            setTimeout(() => dtPetugasSantri.ajax.reload(null, false), 1500);
                        }
                    }
                },
                drawCallback: function () { retryPetugasSantri = 0; },
                language: {
                    processing: 'Memuat data...',
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(difilter dari _MAX_ total data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada pendaftar di unit ini',
                    paginate: { first: '«', last: '»', next: '›', previous: '‹' }
                },
                order: [[1, 'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nomor_pendaftaran', name: 'nomor_pendaftaran' },
                    { data: 'nama_santri', name: 'nama_santri' },
                    { data: 'email', name: 'user.email', orderable: false },
                    { data: 'no_hp_wali', name: 'no_hp_wali' },
                    { data: 'sekolah_asal', name: 'sekolah_asal' },
                    { data: 'status', name: 'status_pendaftaran', searchable: false },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });
        }
    </script>
@endpush

