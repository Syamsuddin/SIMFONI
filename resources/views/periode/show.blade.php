@extends('layouts.app')

@section('title', 'Periode ' . $periode->tahun)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('periode.index') }}">Periode Evaluasi</a></li>
    <li class="breadcrumb-item active">{{ $periode->tahun }}</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Periode Evaluasi {{ $periode->tahun }}</h2>
            <p class="text-muted mb-0">
                @php
                    $statusColors = [
                        'PERSIAPAN' => 'bg-secondary',
                        'EVALUASI_MANDIRI' => 'bg-success',
                        'PENILAIAN_MANDIRI' => 'bg-primary',
                        'EVALUASI_FINAL' => 'bg-warning',
                        'PENILAIAN_FINAL' => 'bg-info',
                        'SELESAI' => 'bg-dark',
                    ];
                @endphp
                Status: <span class="badge {{ $statusColors[$periode->status] ?? 'bg-secondary' }} badge-status">
                    {{ str_replace('_', ' ', $periode->status) }}
                </span>
                @if($periode->isLocked())
                    <i class="bi bi-lock-fill text-muted ms-1"></i>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            @if(!$periode->isLocked())
            <a href="{{ route('periode.edit', $periode) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            @endif
            @if($periode->status !== 'SELESAI')
            @php
                $nextLabels = [
                    'PERSIAPAN' => 'Mulai Evaluasi Mandiri',
                    'EVALUASI_MANDIRI' => 'Mulai Penilaian Mandiri',
                    'PENILAIAN_MANDIRI' => 'Mulai Evaluasi Final',
                    'EVALUASI_FINAL' => 'Mulai Penilaian Final',
                    'PENILAIAN_FINAL' => 'Finalisasi & Kunci Periode',
                ];
                $confirmMsg = $periode->status === 'PENILAIAN_FINAL'
                    ? 'FINALISASI PERIODE? Setelah ini periode akan DIKUNCI dan semua data menjadi read-only. Tindakan ini TIDAK DAPAT DIBATALKAN.'
                    : 'Majukan ke tahap berikutnya?';
                $btnClass = $periode->status === 'PENILAIAN_FINAL' ? 'btn btn-danger' : 'btn btn-success';
            @endphp
            <form method="POST" action="{{ route('periode.advance', $periode) }}"
                  onsubmit="return confirm('{{ $confirmMsg }}')">
                @csrf
                <button type="submit" class="{{ $btnClass }}">
                    <i class="bi bi-arrow-right-circle me-2"></i>{{ $nextLabels[$periode->status] ?? 'Majukan' }}
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="kpi-label">Tanggal Buka</div>
                    <div class="fw-bold fs-5">{{ $periode->tanggal_buka?->format('d/m/Y') ?? 'Belum ditentukan' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="kpi-label">Exit Meeting</div>
                    <div class="fw-bold fs-5">{{ $periode->tanggal_exit_meeting?->format('d/m/Y') ?? 'Belum ditentukan' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="kpi-label">OPD Ditugaskan</div>
                    <div class="fw-bold fs-5">{{ $periode->penugasanAuditor->count() }} OPD</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Penugasan Auditor --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-person-check me-2"></i>Penugasan Auditor</h5>
            @if($periode->status === 'PERSIAPAN')
            <a href="{{ route('penugasan.create', $periode) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Penugasan
            </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>OPD</th>
                            <th>Auditor</th>
                            <th>Ditugaskan</th>
                            @if($periode->status === 'PERSIAPAN')
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periode->penugasanAuditor as $penugasan)
                        <tr>
                            <td class="fw-semibold">{{ $penugasan->opd->nama }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar" style="background-color: var(--primary); color: white; width: 32px; height: 32px; font-size: 0.75rem;">
                                        {{ strtoupper(substr($penugasan->auditor->name, 0, 2)) }}
                                    </div>
                                    {{ $penugasan->auditor->name }}
                                </div>
                            </td>
                            <td class="text-muted">{{ $penugasan->created_at->format('d/m/Y') }}</td>
                            @if($periode->status === 'PERSIAPAN')
                            <td>
                                <form action="{{ route('penugasan.destroy', [$periode, $penugasan]) }}" method="POST"
                                      onsubmit="return confirm('Hapus penugasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $periode->status === 'PERSIAPAN' ? 4 : 3 }}" class="text-center text-muted py-4">
                                <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                Belum ada auditor ditugaskan.
                                @if($periode->status === 'PERSIAPAN')
                                <br><a href="{{ route('penugasan.create', $periode) }}">Tambah penugasan</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Data Umum OPD --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Data Umum OPD</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>OPD</th>
                            <th>Status Isian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periode->penugasanAuditor as $penugasan)
                        @php
                            $dataUmum = $penugasan->opd->dataUmum()->where('periode_id', $periode->id)->first();
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $penugasan->opd->nama }}</td>
                            <td>
                                @if($dataUmum && !empty($dataUmum->payload))
                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Sudah diisi</span>
                                @else
                                    <span class="text-warning"><i class="bi bi-exclamation-circle-fill"></i> Belum diisi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('data-umum.edit', [$periode, $penugasan->opd]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>Isi/Edit
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @if($periode->penugasanAuditor->isEmpty())
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">Tugaskan auditor terlebih dahulu.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
