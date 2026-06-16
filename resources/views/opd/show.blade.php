@extends('layouts.app')

@section('title', $opd->nama)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('opd.index') }}">Data OPD</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $opd->nama }}</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $opd->nama }}</h2>
            <p class="text-muted mb-0">Kode: <span class="badge bg-primary badge-status">{{ $opd->kode }}</span></p>
        </div>
        @if(auth()->user()->isSuperAdmin())
        <a href="{{ route('opd.edit', $opd) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-2"></i>Edit OPD
        </a>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-layers me-2"></i>Daftar Unit</h5>
                    @if(auth()->user()->isSuperAdmin())
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addUnitModal">
                        <i class="bi bi-plus-circle me-1"></i>Tambah UP
                    </button>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>Nama Unit</th>
                                    <th>Kepala</th>
                                    <th>Jabatan</th>
                                    @if(auth()->user()->isSuperAdmin())
                                    <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($opd->units as $unit)
                                <tr>
                                    <td>
                                        <span class="badge {{ $unit->isUK() ? 'bg-primary' : 'bg-success' }} badge-status">
                                            {{ $unit->jenis }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold">{{ $unit->nama }}</td>
                                    <td>{{ $unit->nama_kepala ?? '-' }}</td>
                                    <td>{{ $unit->jabatan_kepala ?? '-' }}</td>
                                    @if(auth()->user()->isSuperAdmin())
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal" data-bs-target="#editUnitModal{{ $unit->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        @if($unit->isUP())
                                        <form action="{{ route('unit.destroy', [$opd, $unit]) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus unit {{ $unit->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i>User Terdaftar</h5>
                </div>
                <div class="card-body">
                    @forelse($opd->users as $user)
                        <div class="d-flex align-items-center gap-2 {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                            <div class="user-avatar" style="background-color: var(--primary); color: white;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <small class="text-muted">{{ str_replace('_', ' ', ucfirst($user->role)) }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center mb-0">Belum ada user terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Add Unit Modal --}}
    @if(auth()->user()->isSuperAdmin())
    <div class="modal fade" id="addUnitModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('unit.store', $opd) }}">
                    @csrf
                    <input type="hidden" name="jenis" value="UP">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Unit Pengolah</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="add_nama" name="nama" required>
                            <label for="add_nama">Nama Unit Pengolah</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="add_nama_kepala" name="nama_kepala">
                            <label for="add_nama_kepala">Nama Kepala</label>
                        </div>
                        <div class="form-floating">
                            <input type="text" class="form-control" id="add_jabatan_kepala" name="jabatan_kepala">
                            <label for="add_jabatan_kepala">Jabatan</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Unit Modals --}}
    @foreach($opd->units as $unit)
    <div class="modal fade" id="editUnitModal{{ $unit->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('unit.update', [$opd, $unit]) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit {{ $unit->jenis }}: {{ $unit->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nama" value="{{ $unit->nama }}" required>
                            <label>Nama Unit</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nama_kepala" value="{{ $unit->nama_kepala }}">
                            <label>Nama Kepala</label>
                        </div>
                        <div class="form-floating">
                            <input type="text" class="form-control" name="jabatan_kepala" value="{{ $unit->jabatan_kepala }}">
                            <label>Jabatan</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    @endif
@endsection
