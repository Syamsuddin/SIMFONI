@extends('layouts.app')

@section('title', 'Buat Periode')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('periode.index') }}">Periode Evaluasi</a></li>
    <li class="breadcrumb-item active">Buat Baru</li>
@endsection

@section('content')
    <h2 class="mb-4">Buat Periode Evaluasi Baru</h2>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('periode.store') }}">
                        @csrf

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                   id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}"
                                   min="2020" max="2099" required>
                            <label for="tahun"><i class="bi bi-calendar me-2"></i>Tahun</label>
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('tanggal_buka') is-invalid @enderror"
                                   id="tanggal_buka" name="tanggal_buka" value="{{ old('tanggal_buka') }}">
                            <label for="tanggal_buka"><i class="bi bi-calendar-event me-2"></i>Tanggal Buka</label>
                            @error('tanggal_buka')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Opsional. Bisa diisi nanti.</small>
                        </div>

                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <div>Periode baru akan dibuat dengan status <strong>PERSIAPAN</strong>.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Buat Periode
                            </button>
                            <a href="{{ route('periode.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
