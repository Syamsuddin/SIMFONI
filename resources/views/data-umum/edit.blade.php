@extends('layouts.app')

@section('title', 'Data Umum ' . $opd->nama)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('periode.index') }}">Periode Evaluasi</a></li>
    <li class="breadcrumb-item"><a href="{{ route('periode.show', $periode) }}">{{ $periode->tahun }}</a></li>
    <li class="breadcrumb-item active">Data Umum {{ $opd->nama }}</li>
@endsection

@section('content')
    <h2 class="mb-1">Data Umum OPD</h2>
    <p class="text-muted mb-4">{{ $opd->nama }} — Periode {{ $periode->tahun }}</p>

    <form method="POST" action="{{ route('data-umum.update', [$periode, $opd]) }}">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-building me-2"></i>Informasi OPD</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                   id="alamat" name="alamat"
                                   value="{{ old('alamat', $dataUmum->payload['alamat'] ?? '') }}">
                            <label for="alamat">Alamat</label>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror"
                                   id="telepon" name="telepon"
                                   value="{{ old('telepon', $dataUmum->payload['telepon'] ?? '') }}">
                            <label for="telepon">Telepon</label>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" class="form-control @error('email_opd') is-invalid @enderror"
                                   id="email_opd" name="email_opd"
                                   value="{{ old('email_opd', $dataUmum->payload['email_opd'] ?? '') }}">
                            <label for="email_opd">Email OPD</label>
                            @error('email_opd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-person-vcard me-2"></i>Pimpinan OPD</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('nama_kepala_opd') is-invalid @enderror"
                                   id="nama_kepala_opd" name="nama_kepala_opd"
                                   value="{{ old('nama_kepala_opd', $dataUmum->payload['nama_kepala_opd'] ?? '') }}">
                            <label for="nama_kepala_opd">Nama Kepala OPD</label>
                            @error('nama_kepala_opd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('nip_kepala_opd') is-invalid @enderror"
                                   id="nip_kepala_opd" name="nip_kepala_opd"
                                   value="{{ old('nip_kepala_opd', $dataUmum->payload['nip_kepala_opd'] ?? '') }}">
                            <label for="nip_kepala_opd">NIP</label>
                            @error('nip_kepala_opd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('jabatan_kepala_opd') is-invalid @enderror"
                                   id="jabatan_kepala_opd" name="jabatan_kepala_opd"
                                   value="{{ old('jabatan_kepala_opd', $dataUmum->payload['jabatan_kepala_opd'] ?? '') }}">
                            <label for="jabatan_kepala_opd">Jabatan</label>
                            @error('jabatan_kepala_opd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>SDM Kearsipan</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control @error('jumlah_pegawai') is-invalid @enderror"
                                   id="jumlah_pegawai" name="jumlah_pegawai" min="0"
                                   value="{{ old('jumlah_pegawai', $dataUmum->payload['jumlah_pegawai'] ?? '') }}">
                            <label for="jumlah_pegawai">Jumlah Pegawai</label>
                            @error('jumlah_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control @error('jumlah_arsiparis') is-invalid @enderror"
                                   id="jumlah_arsiparis" name="jumlah_arsiparis" min="0"
                                   value="{{ old('jumlah_arsiparis', $dataUmum->payload['jumlah_arsiparis'] ?? '') }}">
                            <label for="jumlah_arsiparis">Jumlah Arsiparis</label>
                            @error('jumlah_arsiparis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control @error('catatan') is-invalid @enderror"
                                      id="catatan" name="catatan" style="height: 100px">{{ old('catatan', $dataUmum->payload['catatan'] ?? '') }}</textarea>
                            <label for="catatan">Catatan</label>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-2"></i>Simpan Data Umum
            </button>
            <a href="{{ route('periode.show', $periode) }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
@endsection
