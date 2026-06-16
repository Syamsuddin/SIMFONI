@extends('layouts.app')

@section('title', 'Tambah Penugasan Auditor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('periode.index') }}">Periode Evaluasi</a></li>
    <li class="breadcrumb-item"><a href="{{ route('periode.show', $periode) }}">{{ $periode->tahun }}</a></li>
    <li class="breadcrumb-item active">Tambah Penugasan</li>
@endsection

@section('content')
    <h2 class="mb-4">Tambah Penugasan Auditor — Periode {{ $periode->tahun }}</h2>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @if($opds->isEmpty())
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Semua OPD sudah ditugaskan auditor pada periode ini.
                        </div>
                        <a href="{{ route('periode.show', $periode) }}" class="btn btn-outline-secondary">Kembali</a>
                    @elseif($auditors->isEmpty())
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Belum ada user dengan role Auditor. <a href="{{ route('users.create') }}">Buat auditor</a> terlebih dahulu.
                        </div>
                        <a href="{{ route('periode.show', $periode) }}" class="btn btn-outline-secondary">Kembali</a>
                    @else
                        <form method="POST" action="{{ route('penugasan.store', $periode) }}">
                            @csrf

                            <div class="form-floating mb-3">
                                <select class="form-select @error('opd_id') is-invalid @enderror"
                                        id="opd_id" name="opd_id" required>
                                    <option value="" disabled selected>Pilih OPD...</option>
                                    @foreach($opds as $opd)
                                        <option value="{{ $opd->id }}" {{ old('opd_id') == $opd->id ? 'selected' : '' }}>
                                            {{ $opd->kode }} — {{ $opd->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="opd_id"><i class="bi bi-building me-2"></i>OPD</label>
                                @error('opd_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select @error('auditor_id') is-invalid @enderror"
                                        id="auditor_id" name="auditor_id" required>
                                    <option value="" disabled selected>Pilih Auditor...</option>
                                    @foreach($auditors as $auditor)
                                        <option value="{{ $auditor->id }}" {{ old('auditor_id') == $auditor->id ? 'selected' : '' }}>
                                            {{ $auditor->name }} ({{ $auditor->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="auditor_id"><i class="bi bi-person-check me-2"></i>Auditor</label>
                                @error('auditor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>Simpan Penugasan
                                </button>
                                <a href="{{ route('periode.show', $periode) }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
