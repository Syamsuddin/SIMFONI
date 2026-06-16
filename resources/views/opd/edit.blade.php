@extends('layouts.app')

@section('title', 'Edit OPD')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('opd.index') }}">Data OPD</a></li>
    <li class="breadcrumb-item"><a href="{{ route('opd.show', $opd) }}">{{ $opd->nama }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
    <h2 class="mb-4">Edit OPD</h2>

    <form method="POST" action="{{ route('opd.update', $opd) }}">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-building me-2"></i>Data OPD</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('kode') is-invalid @enderror"
                                   id="kode" name="kode" value="{{ old('kode', $opd->kode) }}" required>
                            <label for="kode">Kode OPD</label>
                            @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama', $opd->nama) }}" required>
                            <label for="nama">Nama OPD</label>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
            </button>
            <a href="{{ route('opd.show', $opd) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
