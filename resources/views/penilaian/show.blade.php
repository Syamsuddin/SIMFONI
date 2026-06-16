@extends('layouts.app')

@section('title', 'Penilaian ' . $evaluasi->unit->nama)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('penilaian.index', $evaluasi->periode_id) }}">Penilaian {{ $evaluasi->periode->tahun }}</a></li>
    <li class="breadcrumb-item active">{{ $evaluasi->unit->opd->nama }} — {{ $evaluasi->unit->nama }}</li>
@endsection

@php
    $isFinal = $isFinal ?? false;
    $canEdit = (auth()->user()->isAuditor() || auth()->user()->isSuperAdmin())
        && ($evaluasi->periode->status === 'PENILAIAN_MANDIRI' || $evaluasi->periode->status === 'PENILAIAN_FINAL');
    $pilihanField = $isFinal ? 'pilihan_nilai_final_id' : 'pilihan_nilai_mandiri_id';
    $catatanField = $isFinal ? 'catatan_final' : 'catatan_mandiri';
    $stageLabel = $isFinal ? 'Final' : 'Mandiri';
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Penilaian {{ $stageLabel }}: {{ $evaluasi->unit->opd->nama }}</h2>
            <p class="text-muted mb-0">
                <span class="badge {{ $evaluasi->unit->isUK() ? 'bg-primary' : 'bg-success' }} badge-status me-1">{{ $evaluasi->unit->jenis }}</span>
                {{ $evaluasi->unit->nama }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('score.show', $evaluasi) }}" class="btn btn-outline-success">
                <i class="bi bi-calculator me-2"></i>Lihat Skor
            </a>
            @if($isFinal)
            <a href="{{ route('pdf.rhas-final', $evaluasi) }}" class="btn btn-outline-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf me-2"></i>RHAS Final
            </a>
            @else
            <a href="{{ route('pdf.rhas-sementara', $evaluasi) }}" class="btn btn-outline-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf me-2"></i>RHAS Sementara
            </a>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('penilaian.save-nilai', $evaluasi) }}">
        @csrf

        @foreach($evaluasi->instrumen->aspeks as $aspek)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">
                    <span class="text-muted me-2">{{ $aspek->nomor }}.</span>{{ $aspek->nama }}
                </h5>
            </div>
            <div class="card-body">
                @foreach($aspek->subAspeks as $subAspek)
                <div class="mb-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <span class="text-muted me-1">{{ $subAspek->nomor }}.</span>{{ $subAspek->nama }}
                    </h6>

                    @foreach($subAspek->pernyataans as $p)
                    @php $j = $jawabans[$p->id] ?? null; @endphp
                    <div class="border rounded p-3 mb-3 ms-3">
                        <div class="mb-2">
                            <strong><span class="text-muted">{{ $p->nomor }}.</span> {{ $p->teks }}</strong>
                            @if($j?->is_na)
                                <span class="badge bg-secondary badge-status ms-2">N/A</span>
                            @endif
                        </div>

                        @if(!$j?->is_na)
                        <div class="row g-3">
                            {{-- Jawaban Operator --}}
                            <div class="col-md-6">
                                <div class="p-2 rounded" style="background: var(--bg-muted);">
                                    <small class="text-muted d-block mb-1">
                                        <strong>Jawaban Operator{{ $isFinal ? ' (Final)' : '' }}:</strong>
                                    </small>
                                    @php
                                        $opPilihan = $isFinal
                                            ? ($j?->pilihan_final_id ? $p->pilihans->firstWhere('id', $j->pilihan_final_id) : null)
                                            : $j?->pilihanMandiri;
                                    @endphp
                                    @if($opPilihan)
                                        <span class="badge bg-success badge-status">Level {{ $opPilihan->level }} — Skor {{ $opPilihan->skor }}</span>
                                    @else
                                        <span class="text-muted">Belum dijawab</span>
                                    @endif
                                    @if($j?->kondisi_faktual)
                                        <br><small class="text-muted mt-1 d-block">{{ $j->kondisi_faktual }}</small>
                                    @endif
                                </div>
                            </div>

                            {{-- Penilaian Auditor --}}
                            <div class="col-md-6">
                                @if($canEdit)
                                    <small class="text-muted d-block mb-1"><strong>Penilaian Auditor:</strong></small>
                                    <select class="form-select form-select-sm mb-2"
                                            name="jawaban[{{ $p->id }}][{{ $pilihanField }}]">
                                        <option value="">Pilih level...</option>
                                        @foreach($p->pilihans as $pilihan)
                                            <option value="{{ $pilihan->id }}"
                                                {{ ($j?->{$pilihanField} == $pilihan->id) ? 'selected' : '' }}>
                                                Level {{ $pilihan->level }} — Skor {{ $pilihan->skor }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <textarea class="form-control form-control-sm mb-2" rows="2"
                                              name="jawaban[{{ $p->id }}][{{ $catatanField }}]"
                                              placeholder="Catatan auditor...">{{ $j?->{$catatanField} }}</textarea>
                                    @if($isFinal)
                                    <textarea class="form-control form-control-sm" rows="2"
                                              name="jawaban[{{ $p->id }}][rekomendasi]"
                                              placeholder="Rekomendasi tahun berikutnya...">{{ $j?->rekomendasi }}</textarea>
                                    @endif
                                @else
                                    <div class="p-2 rounded" style="background: #EFF6FF;">
                                        <small class="text-muted d-block mb-1"><strong>Penilaian Auditor:</strong></small>
                                        @if($j?->{$pilihanField})
                                            @php $pn = $p->pilihans->firstWhere('id', $j->{$pilihanField}); @endphp
                                            @if($pn)
                                            <span class="badge bg-primary badge-status">Level {{ $pn->level }} — Skor {{ $pn->skor }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Belum dinilai</span>
                                        @endif
                                        @if($j?->{$catatanField})
                                            <br><small class="text-muted mt-1 d-block">{{ $j->{$catatanField} }}</small>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($j && $j->buktiDukungs->isNotEmpty())
                        <div class="mt-2 pt-2 border-top">
                            <small class="text-muted fw-semibold"><i class="bi bi-paperclip me-1"></i>Bukti Dukung:</small>
                            @foreach($j->buktiDukungs as $bukti)
                            <a href="{{ route('bukti.download', $bukti) }}" class="d-block text-primary text-decoration-none mt-1">
                                <i class="bi bi-file-earmark me-1"></i>{{ $bukti->original_name }}
                                <small class="text-muted">({{ number_format($bukti->size_bytes / 1024, 0) }} KB)</small>
                            </a>
                            @endforeach
                        </div>
                        @endif
                        @endif
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        @if($canEdit)
        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i>Simpan Penilaian
            </button>
            <a href="{{ route('penilaian.index', $evaluasi->periode_id) }}" class="btn btn-outline-secondary btn-lg">Kembali</a>
        </div>
        @endif
    </form>
@endsection
