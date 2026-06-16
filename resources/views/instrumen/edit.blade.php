@extends('layouts.app')

@section('title', 'Edit Instrumen')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('instrumen.index') }}">Instrumen ASKI</a></li>
    <li class="breadcrumb-item"><a href="{{ route('instrumen.show', $instrumen) }}">{{ $instrumen->jenis }} {{ $instrumen->tahun }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <h2 class="mb-4">Edit {{ $instrumen->jenis }} — {{ $instrumen->tahun }}</h2>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('instrumen.update', $instrumen) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" disabled value="{{ $instrumen->jenis }}">
                            <label>Jenis</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" disabled value="{{ $instrumen->tahun }}">
                            <label>Tahun</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('versi') is-invalid @enderror"
                                   id="versi" name="versi" value="{{ old('versi', $instrumen->versi) }}" required>
                            <label for="versi">Versi</label>
                            @error('versi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $instrumen->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Instrumen aktif</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Simpan
                            </button>
                            <a href="{{ route('instrumen.show', $instrumen) }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
