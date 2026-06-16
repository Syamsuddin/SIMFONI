@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard Overview</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Dashboard Overview</h2>
            <p class="text-muted mb-0">Ringkasan Monitoring & Evaluasi Kearsipan {{ date('Y') }}</p>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card kpi-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="kpi-icon text-white mb-3" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="kpi-label">Total OPD</div>
                    <div class="kpi-value">{{ $totalOpd }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card kpi-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="kpi-icon text-white mb-3" style="background: linear-gradient(135deg, #F093FB 0%, #F5576C 100%);">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="kpi-label">Total User</div>
                    <div class="kpi-value">{{ $totalUser }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card kpi-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="kpi-icon text-white mb-3" style="background: linear-gradient(135deg, #4FACFE 0%, #00F2FE 100%);">
                        <i class="bi bi-layers"></i>
                    </div>
                    <div class="kpi-label">Total Unit</div>
                    <div class="kpi-value">{{ $totalUnit }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card kpi-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="kpi-icon text-white mb-3" style="background: linear-gradient(135deg, #FA709A 0%, #FEE140 100%);">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="kpi-label">Periode Aktif</div>
                    <div class="kpi-value">{{ $periodeAktif?->tahun ?? '-' }}</div>
                    @if($periodeAktif)
                    <div class="kpi-trend">
                        @php
                            $sc = [
                                'PERSIAPAN' => 'text-secondary',
                                'EVALUASI_MANDIRI' => 'text-success',
                                'PENILAIAN_MANDIRI' => 'text-primary',
                                'EVALUASI_FINAL' => 'text-warning',
                                'PENILAIAN_FINAL' => 'text-info',
                            ];
                        @endphp
                        <span class="{{ $sc[$periodeAktif->status] ?? 'text-muted' }}">
                            {{ str_replace('_', ' ', $periodeAktif->status) }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Evaluasi Aktif --}}
    @if($periodeAktif && isset($totalEvaluasi) && $totalEvaluasi > 0)
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Progres Periode {{ $periodeAktif->tahun }}</h5>
                </div>
                <div class="card-body">
                    @php $pct = $totalEvaluasi > 0 ? round(($evaluasiSelesai / $totalEvaluasi) * 100) : 0; @endphp
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $evaluasiSelesai }} / {{ $totalEvaluasi }} unit selesai</span>
                        <strong>{{ $pct }}%</strong>
                    </div>
                    <div class="progress" style="height: 24px;">
                        <div class="progress-bar bg-primary" style="width: {{ $pct }}%">{{ $pct }}%</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Akses Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('periode.show', $periodeAktif) }}" class="btn btn-outline-primary text-start">
                                <i class="bi bi-calendar-range me-2"></i>Kelola Periode
                            </a>
                            <a href="{{ route('opd.index') }}" class="btn btn-outline-primary text-start">
                                <i class="bi bi-building me-2"></i>Kelola OPD
                            </a>
                        @endif
                        @if(auth()->user()->isOperatorOpd() && in_array($periodeAktif->status, ['EVALUASI_MANDIRI', 'EVALUASI_FINAL']))
                            <a href="{{ route('evaluasi.index', $periodeAktif) }}" class="btn btn-primary text-start">
                                <i class="bi bi-pencil-square me-2"></i>Isi Evaluasi
                            </a>
                        @endif
                        @if(auth()->user()->isAuditor() && in_array($periodeAktif->status, ['PENILAIAN_MANDIRI', 'PENILAIAN_FINAL']))
                            <a href="{{ route('penilaian.index', $periodeAktif) }}" class="btn btn-primary text-start">
                                <i class="bi bi-pencil-square me-2"></i>Mulai Penilaian
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Rekap Hasil (Periode SELESAI) --}}
    @if(isset($periodeSelesai) && isset($hasilRekap) && $hasilRekap->isNotEmpty())
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-award me-2"></i>Rekap Hasil Evaluasi {{ $periodeSelesai->tahun }}</h5>
            <span class="badge bg-dark badge-status"><i class="bi bi-lock-fill me-1"></i>SELESAI</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>OPD</th>
                            <th>Unit</th>
                            <th>Jenis</th>
                            <th class="text-end">Nilai</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $predikatColors = [
                                'AA' => 'bg-success', 'A' => 'bg-success',
                                'BB' => 'bg-primary', 'B' => 'bg-primary',
                                'CC' => 'bg-warning', 'C' => 'bg-danger', 'D' => 'bg-danger',
                            ];
                        @endphp
                        @foreach($hasilRekap->sortBy('evaluasiUnit.unit.opd.nama') as $hasil)
                        <tr>
                            <td class="fw-semibold">{{ $hasil->evaluasiUnit->unit->opd->nama }}</td>
                            <td>{{ $hasil->evaluasiUnit->unit->nama }}</td>
                            <td>
                                <span class="badge {{ $hasil->evaluasiUnit->unit->isUK() ? 'bg-primary' : 'bg-success' }} badge-status">
                                    {{ $hasil->evaluasiUnit->unit->jenis }}
                                </span>
                            </td>
                            <td class="text-end fw-bold">{{ number_format($hasil->nilai_total, 2) }}</td>
                            <td>
                                <span class="badge {{ $predikatColors[$hasil->predikat_kode] ?? 'bg-secondary' }} badge-status">
                                    {{ $hasil->predikat_kode }}
                                </span>
                                <small class="text-muted">{{ $hasil->predikat_label }}</small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Welcome for empty state --}}
    @if(!$periodeAktif && (!isset($periodeSelesai) || !isset($hasilRekap) || $hasilRekap->isEmpty()))
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Selamat Datang</h5>
                </div>
                <div class="card-body">
                    <p>Anda login sebagai <strong>{{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</strong>.</p>
                    <p class="text-muted">Belum ada periode evaluasi aktif. Admin dapat membuat periode baru dari menu Pengaturan.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection
