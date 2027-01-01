@extends('templates.dashboard')

@section('title', 'Pilih Unit Pendidikan')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12">
                    <h3>Pilih Unit Pendidikan</h3>
                    <p class="text-subtitle text-muted">Tentukan satu unit pendidikan dan periksa persyaratan dokumen sebelum melanjutkan.</p>
                </div>
            </div>
        </div>

        @include('santri.partials.stepper', ['activeStepOverride' => 2])

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('santri.pendaftaran.step2') }}" class="btn btn-primary shadow d-flex align-items-center @if(! $santri) disabled @endif" @if(! $santri) aria-disabled="true" tabindex="-1" @endif>
                Berikutnya
                <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
            </a>
        </div>

        <section class="section">
            <div id="pendaftaranAlertContainer">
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

            <form id="step1UnitForm" action="{{ route('santri.pendaftaran.step1.store') }}" method="POST">
                @csrf
                <input type="hidden" name="unit_id" id="selectedUnitIdInput" value="{{ old('unit_id', $santri?->unit_id) }}">

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Daftar Unit Pendidikan</h4>
                    </div>
                    <div class="card-body">
                        <div class="row g-3" id="unitCardsGrid">
                            @foreach ($units as $unit)
                                @php $isSelected = $santri?->unit_id === $unit->id; @endphp
                                <div class="col-lg-4 col-md-6">
                                    <div class="card unit-select-card h-100 mb-0 {{ $isSelected ? 'selected' : '' }}">
                                        <div class="card-body d-flex flex-column">
                                            <h6 class="fw-bold text-uppercase mb-3 unit-card-title">
                                                {{ $loop->iteration }}. {{ $unit->nama_unit }}
                                            </h6>

                                            <div class="unit-quota-box mb-3">
                                                <div>
                                                    <small class="text-muted d-block">Kuota</small>
                                                    <strong>{{ $unit->kuota_penerimaan }}</strong>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Terisi</small>
                                                    <strong>{{ $unit->terisi }}</strong>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Sisa Kursi</small>
                                                    <strong class="text-primary">{{ $unit->sisa_kursi }}</strong>
                                                </div>
                                            </div>

                                            <div class="mb-3 flex-grow-1">
                                                <small class="text-muted fw-semibold d-block mb-1">Dokumen yang disiapkan:</small>
                                                <ul class="text-sm text-muted ps-3 mb-0">
                                                    <li>{{ $unit->syarat_ijazah_asal }}</li>
                                                    <li>Kartu Keluarga (KK)</li>
                                                    <li>Akta Kelahiran</li>
                                                    <li>Sertifikat (Opsional)</li>
                                                </ul>
                                            </div>

                                            <button type="submit" name="unit_id" value="{{ $unit->id }}" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 btn-unit-lanjutkan">
                                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                                <span class="btn-text">Lanjutkan</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection

