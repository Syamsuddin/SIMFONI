@extends('layouts.app')

@section('title', 'Periode Evaluasi')

@section('breadcrumb')
    <li class="breadcrumb-item active">Periode Evaluasi</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Periode Evaluasi</h2>
            <p class="text-muted mb-0">Kelola siklus evaluasi kearsipan tahunan</p>
        </div>
        <a href="{{ route('periode.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Buat Periode Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th>Tanggal Buka</th>
                            <th>Auditor Ditugaskan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periodes as $periode)
                        <tr>
                            <td class="fw-bold fs-5">{{ $periode->tahun }}</td>
                            <td>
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
                                <span class="badge {{ $statusColors[$periode->status] ?? 'bg-secondary' }} badge-status">
                                    {{ str_replace('_', ' ', $periode->status) }}
                                </span>
                                @if($periode->isLocked())
                                    <i class="bi bi-lock-fill text-muted ms-1" title="Dikunci"></i>
                                @endif
                            </td>
                            <td>{{ $periode->tanggal_buka?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $periode->penugasan_auditor_count }} OPD</td>
                            <td>
                                <a href="{{ route('periode.show', $periode) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                @if(!$periode->isLocked())
                                <a href="{{ route('periode.edit', $periode) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                @if($periode->status === 'PERSIAPAN')
                                <form action="{{ route('periode.destroy', $periode) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus periode {{ $periode->tahun }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                Belum ada periode evaluasi.
                                <br><a href="{{ route('periode.create') }}">Buat periode pertama</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($periodes->hasPages())
        <div class="card-footer bg-white">{{ $periodes->links() }}</div>
        @endif
    </div>
@endsection
