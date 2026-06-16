@extends('layouts.app')

@section('title', 'Edit Periode ' . $periode->tahun)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('periode.index') }}">Periode Evaluasi</a></li>
    <li class="breadcrumb-item"><a href="{{ route('periode.show', $periode) }}">{{ $periode->tahun }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <h2 class="mb-4">Edit Periode {{ $periode->tahun }}</h2>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('periode.update', $periode) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" disabled value="{{ $periode->tahun }}">
                            <label>Tahun</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" disabled
                                   value="{{ str_replace('_', ' ', $periode->status) }}">
                            <label>Status</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('tanggal_buka') is-invalid @enderror"
                                   id="tanggal_buka" name="tanggal_buka"
                                   value="{{ old('tanggal_buka', $periode->tanggal_buka?->format('Y-m-d')) }}">
                            <label for="tanggal_buka">Tanggal Buka</label>
                            @error('tanggal_buka')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('tanggal_exit_meeting') is-invalid @enderror"
                                   id="tanggal_exit_meeting" name="tanggal_exit_meeting"
                                   value="{{ old('tanggal_exit_meeting', $periode->tanggal_exit_meeting?->format('Y-m-d')) }}">
                            <label for="tanggal_exit_meeting">Tanggal Exit Meeting</label>
                            @error('tanggal_exit_meeting')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Simpan
                            </button>
                            <a href="{{ route('periode.show', $periode) }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
