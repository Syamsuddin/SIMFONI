@extends('layouts.app')

@section('title', 'Penilaian Periode ' . $periode->tahun)

@section('breadcrumb')
    <li class="breadcrumb-item active">Penilaian {{ $periode->tahun }}</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Penilaian Periode {{ $periode->tahun }}</h2>
            <p class="text-muted mb-0">
                Status:
                <span class="badge {{ $periode->status === 'PENILAIAN_MANDIRI' ? 'bg-primary' : 'bg-info' }} badge-status">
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
                            <th>Status Evaluasi</th>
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
                            <td>
                                @if($evaluasi->status_pengisian === 'mandiri_selesai')
                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Siap dinilai</span>
                                @elseif($evaluasi->status_pengisian === 'belum')
                                    <span class="text-warning"><i class="bi bi-clock"></i> Belum diisi operator</span>
                                @else
                                    <span class="text-primary"><i class="bi bi-check-all"></i> {{ $evaluasi->status_pengisian }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('penilaian.show', $evaluasi) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Nilai
                                </a>
                                <a href="{{ route('score.show', $evaluasi) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-calculator me-1"></i>Skor
                                </a>
                                @if($isFinal ?? false)
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-danger dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('pdf.rhas-final', $evaluasi) }}" target="_blank">RHAS Final</a></li>
                                        <li><a class="dropdown-item" href="{{ route('pdf.rekapitulasi', $evaluasi) }}" target="_blank">Rekapitulasi</a></li>
                                        <li><a class="dropdown-item" href="{{ route('pdf.uraian', $evaluasi) }}" target="_blank">Uraian (BAB II)</a></li>
                                    </ul>
                                </div>
                                @else
                                <a href="{{ route('pdf.rhas-sementara', $evaluasi) }}" class="btn btn-sm btn-outline-danger" target="_blank">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>RHAS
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
            Tidak ada evaluasi yang ditugaskan untuk Anda.
        </div>
    </div>
    @endforelse
@endsection
