@extends('layouts.app')

@section('title', 'Evaluasi Periode ' . $periode->tahun)

@section('breadcrumb')
    <li class="breadcrumb-item active">Evaluasi {{ $periode->tahun }}</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Evaluasi Periode {{ $periode->tahun }}</h2>
            <p class="text-muted mb-0">
                Status:
                @php
                    $statusColors = [
                        'EVALUASI_MANDIRI' => 'bg-success',
                        'PENILAIAN_MANDIRI' => 'bg-primary',
                        'EVALUASI_FINAL' => 'bg-warning',
                        'PENILAIAN_FINAL' => 'bg-info',
                    ];
                @endphp
                <span class="badge {{ $statusColors[$periode->status] ?? 'bg-secondary' }} badge-status">
                    {{ str_replace('_', ' ', $periode->status) }}
                </span>
            </p>
        </div>
    </div>

    @forelse($evaluasis as $opdNama => $units)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0"><i class="bi bi-building me-2"></i>{{ $opdNama }}</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>Jenis</th>
                            <th>Instrumen</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($units as $evaluasi)
                        <tr>
                            <td class="fw-semibold">{{ $evaluasi->unit->nama }}</td>
                            <td>
                                <span class="badge {{ $evaluasi->unit->isUK() ? 'bg-primary' : 'bg-success' }} badge-status">
                                    {{ $evaluasi->unit->jenis }}
                                </span>
                            </td>
                            <td>{{ $evaluasi->instrumen->jenis }} v{{ $evaluasi->instrumen->versi }}</td>
                            <td>
                                @if($evaluasi->status_pengisian === 'belum')
                                    <span class="text-warning"><i class="bi bi-clock"></i> Belum diisi</span>
                                @elseif($evaluasi->status_pengisian === 'mandiri_selesai')
                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Mandiri selesai</span>
                                @else
                                    <span class="text-primary"><i class="bi bi-check-all"></i> Final selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('evaluasi.show', $evaluasi) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    {{ $evaluasi->status_pengisian === 'belum' ? 'Isi Evaluasi' : 'Lihat' }}
                                </a>
                                @if($evaluasi->status_pengisian !== 'belum')
                                <a href="{{ route('score.show', $evaluasi) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-calculator me-1"></i>Skor
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
            @if(auth()->user()->isOperatorOpd())
                Belum ada evaluasi untuk OPD Anda pada periode ini.
            @else
                Belum ada evaluasi aktif pada periode ini.
            @endif
        </div>
    </div>
    @endforelse
@endsection
