@extends('templates.dashboard')

@section('title', 'Dashboard Admin Yayasan')

@section('content')
<div class="page-heading">
    <h3>Dashboard Admin Yayasan</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple">
                                        <i class="iconly-boldShow"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Visitor</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($totalVisitor, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon blue">
                                        <i class="iconly-boldHome"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Unit</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($totalUnit, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon green">
                                        <i class="iconly-boldAdd-User"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Calon Santri</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($totalCalonSantri, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon red">
                                        <i class="iconly-boldProfile"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Petugas Unit</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($totalPetugasUnit, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h4 class="mb-1">Statistik Pengunjung</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #3b9a6d;"></span>
                                    <span class="text-muted text-sm">Pengunjung Unik:</span>
                                    <strong id="visitorPeriodTotal">{{ number_format($visitorChart['total'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div>
                                @php
                                    $filters = [
                                        '7d' => '7 Hari',
                                        '1m' => '1 Bulan',
                                        '3m' => '3 Bulan',
                                        '6m' => '6 Bulan',
                                        'all' => 'All',
                                    ];
                                @endphp
                                <select id="visitorRangeSelect" class="form-select form-select-sm" style="min-width: 130px;">
                                    @foreach ($filters as $key => $label)
                                        <option value="{{ $key }}" @selected($range === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="chart-visitor-area"
                                data-url="{{ route('admin.dashboard') }}"
                                data-initial='@json($visitorChart)'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
