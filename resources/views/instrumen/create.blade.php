@extends('layouts.app')

@section('title', 'Buat Instrumen')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('instrumen.index') }}">Instrumen ASKI</a></li>
    <li class="breadcrumb-item active">Buat Baru</li>
@endsection

@section('content')
    <h2 class="mb-4">Buat Instrumen ASKI Baru</h2>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('instrumen.store') }}">
                        @csrf

                        <div class="form-floating mb-3">
                            <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                                <option value="" disabled {{ old('jenis') ? '' : 'selected' }}>Pilih jenis...</option>
                                <option value="ASKI-UK" {{ old('jenis') === 'ASKI-UK' ? 'selected' : '' }}>ASKI-UK (Unit Kearsipan)</option>
                                <option value="ASKI-UP" {{ old('jenis') === 'ASKI-UP' ? 'selected' : '' }}>ASKI-UP (Unit Pengolah)</option>
                            </select>
                            <label for="jenis">Jenis Instrumen</label>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                   id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}"
                                   min="2020" max="2099" required>
                            <label for="tahun">Tahun</label>
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('versi') is-invalid @enderror"
                                   id="versi" name="versi" value="{{ old('versi', '1.0') }}" required>
                            <label for="versi">Versi</label>
                            @error('versi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Buat Instrumen
                            </button>
                            <a href="{{ route('instrumen.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
