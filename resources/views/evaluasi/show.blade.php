@extends('layouts.app')

@section('title', 'Evaluasi ' . $evaluasi->unit->nama)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('evaluasi.index', $evaluasi->periode_id) }}">Evaluasi {{ $evaluasi->periode->tahun }}</a></li>
    <li class="breadcrumb-item active">{{ $evaluasi->unit->opd->nama }} — {{ $evaluasi->unit->nama }}</li>
@endsection

@php
    $isFinal = $isFinal ?? false;
    $canEdit = auth()->user()->isOperatorOpd() && (
        ($evaluasi->periode->status === 'EVALUASI_MANDIRI' && $evaluasi->status_pengisian === 'belum')
        || ($evaluasi->periode->status === 'EVALUASI_FINAL' && $evaluasi->status_pengisian !== 'final_selesai')
    );
    $pilihanField = $isFinal ? 'pilihan_final_id' : 'pilihan_mandiri_id';
    $stageLabel = $isFinal ? 'Final' : 'Mandiri';
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $evaluasi->unit->opd->nama }}</h2>
            <p class="text-muted mb-0">
                <span class="badge {{ $evaluasi->unit->isUK() ? 'bg-primary' : 'bg-success' }} badge-status me-1">{{ $evaluasi->unit->jenis }}</span>
                {{ $evaluasi->unit->nama }} · {{ $evaluasi->instrumen->jenis }} v{{ $evaluasi->instrumen->versi }}
                · Tahap: <strong>{{ $stageLabel }}</strong>
            </p>
        </div>
        @if($canEdit)
        <form method="POST" action="{{ route('evaluasi.selesai', $evaluasi) }}"
              onsubmit="return confirm('Selesaikan evaluasi {{ strtolower($stageLabel) }}? Setelah ini jawaban tidak bisa diubah lagi pada tahap ini.')">
            @csrf
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle me-2"></i>Selesaikan Evaluasi {{ $stageLabel }}
            </button>
        </form>
        @endif
    </div>

    @if($isFinal && $canEdit)
    <div class="alert alert-info d-flex align-items-center mb-4">
        <i class="bi bi-info-circle-fill me-2"></i>
        <div>Tahap <strong>Evaluasi Final</strong> — Anda dapat mengubah pilihan berdasarkan catatan auditor dari penilaian mandiri.</div>
    </div>
    @endif

    <form method="POST" action="{{ route('evaluasi.save-jawaban', $evaluasi) }}">
        @csrf

        @foreach($evaluasi->instrumen->aspeks as $aspek)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">
                    <span class="text-muted me-2">{{ $aspek->nomor }}.</span>{{ $aspek->nama }}
                    <small class="text-muted ms-2">(Bobot: {{ number_format($aspek->bobot_aspek * 100, 1) }}%)</small>
                </h5>
            </div>
            <div class="card-body">
                @foreach($aspek->subAspeks as $subAspek)
                <div class="mb-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <span class="text-muted me-1">{{ $subAspek->nomor }}.</span>{{ $subAspek->nama }}
                        <small class="text-muted">(Bobot: {{ number_format($subAspek->bobot_sub_aspek * 100, 1) }}%)</small>
                    </h6>

                    @php
                        $pernyataanList = $subAspek->pernyataans->whereNull('bagian_id');
                        $hasBagian = $subAspek->bagians->isNotEmpty();
                    @endphp

                    @if($hasBagian)
                        @foreach($subAspek->bagians as $bagian)
                        <div class="ms-3 mb-3">
                            <strong class="text-muted d-block mb-2">
                                <i class="bi bi-folder me-1"></i>{{ $bagian->nama }} ({{ $bagian->kode }})
                            </strong>
                            @foreach($bagian->pernyataans as $p)
                                @include('evaluasi._pernyataan_row', ['p' => $p, 'jawabans' => $jawabans, 'canEdit' => $canEdit, 'pilihanField' => $pilihanField, 'isFinal' => $isFinal])
                            @endforeach
                        </div>
                        @endforeach
                    @endif

                    @foreach($pernyataanList as $p)
                        @include('evaluasi._pernyataan_row', ['p' => $p, 'jawabans' => $jawabans, 'canEdit' => $canEdit, 'pilihanField' => $pilihanField, 'isFinal' => $isFinal])
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        @if($canEdit)
        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i>Simpan Jawaban
            </button>
            <a href="{{ route('evaluasi.index', $evaluasi->periode_id) }}" class="btn btn-outline-secondary btn-lg">Kembali</a>
        </div>
        @endif
    </form>
@endsection
