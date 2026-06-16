@extends('layouts.app')

@section('title', 'Tambah OPD')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('opd.index') }}">Data OPD</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
    <h2 class="mb-4">Tambah OPD Baru</h2>

    <form method="POST" action="{{ route('opd.store') }}">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-building me-2"></i>Data OPD</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('kode') is-invalid @enderror"
                                   id="kode" name="kode" value="{{ old('kode') }}" required>
                            <label for="kode">Kode OPD</label>
                            @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama') }}" required>
                            <label for="nama">Nama OPD</label>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-layers me-2"></i>Unit Kearsipan (UK)</h5>
            </div>
            <div class="card-body">
                <div class="form-floating">
                    <input type="text" class="form-control @error('nama_uk') is-invalid @enderror"
                           id="nama_uk" name="nama_uk" value="{{ old('nama_uk', 'Sekretariat') }}" required>
                    <label for="nama_uk">Nama Unit Kearsipan</label>
                    @error('nama_uk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <small class="form-text text-muted">Setiap OPD memiliki tepat 1 Unit Kearsipan.</small>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Unit Pengolah (UP)</h5>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addUp">
                    <i class="bi bi-plus-circle me-1"></i>Tambah UP
                </button>
            </div>
            <div class="card-body" id="upContainer">
                <div class="up-row mb-3 d-flex gap-2 align-items-start">
                    <div class="form-floating flex-grow-1">
                        <input type="text" class="form-control" name="units_up[0][nama]" placeholder="Nama UP">
                        <label>Nama Unit Pengolah</label>
                    </div>
                    <button type="button" class="btn btn-outline-danger mt-1" onclick="this.closest('.up-row').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-2"></i>Simpan OPD
            </button>
            <a href="{{ route('opd.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
let upIndex = 1;
document.getElementById('addUp').addEventListener('click', function() {
    const container = document.getElementById('upContainer');
    const row = document.createElement('div');
    row.className = 'up-row mb-3 d-flex gap-2 align-items-start';
    row.innerHTML = `
        <div class="form-floating flex-grow-1">
            <input type="text" class="form-control" name="units_up[${upIndex}][nama]" placeholder="Nama UP">
            <label>Nama Unit Pengolah</label>
        </div>
        <button type="button" class="btn btn-outline-danger mt-1" onclick="this.closest('.up-row').remove()">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(row);
    upIndex++;
});
</script>
@endpush
