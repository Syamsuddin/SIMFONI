@extends('layouts.app')

@section('title', 'Nilai ' . $evaluasi->unit->nama)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('evaluasi.index', $evaluasi->periode_id) }}">Evaluasi {{ $evaluasi->periode->tahun }}</a></li>
    <li class="breadcrumb-item active">Nilai {{ $evaluasi->unit->opd->nama }} — {{ $evaluasi->unit->nama }}</li>
@endsection

@php
    $predikatColors = [
        'AA' => 'bg-success',
        'A'  => 'bg-success',
        'BB' => 'bg-primary',
        'B'  => 'bg-primary',
        'CC' => 'bg-warning',
        'C'  => 'bg-danger',
        'D'  => 'bg-danger',
    ];
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Nilai Evaluasi</h2>
            <p class="text-muted mb-0">
                {{ $evaluasi->unit->opd->nama }} —
                <span class="badge {{ $evaluasi->unit->isUK() ? 'bg-primary' : 'bg-success' }} badge-status">{{ $evaluasi->unit->jenis }}</span>
                {{ $evaluasi->unit->nama }}
            </p>
        </div>
    </div>

    {{-- KPI: Nilai Total + Predikat --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="kpi-label">Nilai Total</div>
                    <div class="display-3 fw-bold" style="color: var(--primary);">
                        {{ number_format($hasil['nilai_total'], 2) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="kpi-label">Predikat</div>
                    <div class="display-3 fw-bold">
                        <span class="badge {{ $predikatColors[$hasil['predikat_kode']] ?? 'bg-secondary' }}" style="font-size: 2rem; padding: 0.5rem 1.5rem;">
                            {{ $hasil['predikat_kode'] }}
                        </span>
                    </div>
                    <div class="text-muted mt-2">{{ $hasil['predikat_label'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="kpi-label">Instrumen</div>
                    <div class="fs-4 fw-bold">{{ $evaluasi->instrumen->jenis }}</div>
                    <div class="text-muted">v{{ $evaluasi->instrumen->versi }} · {{ $evaluasi->periode->tahun }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rincian per Aspek --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Rincian Nilai per Aspek</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Aspek</th>
                            <th class="text-end">Bobot</th>
                            <th class="text-end">Nilai Aspek</th>
                            <th class="text-end">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil['rincian'] as $aspek)
                        <tr class="fw-semibold" style="background-color: var(--bg-muted);">
                            <td>{{ $aspek['nomor'] }}</td>
                            <td>{{ $aspek['nama'] }}</td>
                            <td class="text-end">{{ number_format($aspek['bobot_aspek'] * 100, 1) }}%</td>
                            <td class="text-end">{{ number_format($aspek['nilai_aspek'], 2) }}</td>
                            <td class="text-end">{{ number_format($aspek['nilai_akhir_aspek'], 2) }}</td>
                        </tr>
                        @foreach($aspek['sub_aspeks'] as $sa)
                        <tr>
                            <td class="ps-4 text-muted">{{ $sa['nomor'] }}</td>
                            <td class="ps-4">{{ $sa['nama'] }}</td>
                            <td class="text-end text-muted">{{ number_format($sa['bobot_sub_aspek'] * 100, 1) }}%</td>
                            <td class="text-end text-muted">
                                {{ $sa['jumlah_dinilai'] }} pernyataan ·
                                {{ $sa['nilai_sub_aspek'] }}/{{ $sa['standar_sub_aspek'] }}
                            </td>
                            <td class="text-end">{{ number_format($sa['nilai_tertimbang'], 2) }}</td>
                        </tr>
                        @endforeach
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold fs-5" style="background-color: var(--bg-muted);">
                            <td colspan="4" class="text-end">NILAI TOTAL</td>
                            <td class="text-end" style="color: var(--primary);">{{ number_format($hasil['nilai_total'], 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Predikat Reference Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0"><i class="bi bi-award me-2"></i>Tabel Predikat</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nilai</th>
                            <th>Predikat</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $predikatTable = [
                                ['range' => '> 90', 'kode' => 'AA', 'label' => 'Sangat Memuaskan'],
                                ['range' => '> 80', 'kode' => 'A', 'label' => 'Memuaskan'],
                                ['range' => '> 70', 'kode' => 'BB', 'label' => 'Sangat Baik'],
                                ['range' => '> 60', 'kode' => 'B', 'label' => 'Baik'],
                                ['range' => '> 50', 'kode' => 'CC', 'label' => 'Cukup'],
                                ['range' => '> 30', 'kode' => 'C', 'label' => 'Kurang'],
                                ['range' => '0 - 30', 'kode' => 'D', 'label' => 'Sangat Kurang'],
                            ];
                        @endphp
                        @foreach($predikatTable as $row)
                        <tr class="{{ $hasil['predikat_kode'] === $row['kode'] ? 'table-primary fw-bold' : '' }}">
                            <td>{{ $row['range'] }}</td>
                            <td>
                                <span class="badge {{ $predikatColors[$row['kode']] ?? 'bg-secondary' }} badge-status">
                                    {{ $row['kode'] }}
                                </span>
                            </td>
                            <td>
                                {{ $row['label'] }}
                                @if($hasil['predikat_kode'] === $row['kode'])
                                    <i class="bi bi-arrow-left-circle-fill text-primary ms-2"></i>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
