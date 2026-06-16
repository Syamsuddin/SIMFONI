@extends('layouts.app')

@section('title', 'Data OPD')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Data OPD</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Data OPD</h2>
            <p class="text-muted mb-0">Daftar Organisasi Perangkat Daerah</p>
        </div>
        @if(auth()->user()->isSuperAdmin())
        <a href="{{ route('opd.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Tambah OPD
        </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama OPD</th>
                            <th>Jumlah Unit</th>
                            <th>User Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($opds as $opd)
                        <tr>
                            <td><span class="badge bg-primary badge-status">{{ $opd->kode }}</span></td>
                            <td class="fw-semibold">{{ $opd->nama }}</td>
                            <td>{{ $opd->units_count }}</td>
                            <td>{{ $opd->users_count }}</td>
                            <td>
                                <a href="{{ route('opd.show', $opd) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('opd.edit', $opd) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('opd.destroy', $opd) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus OPD {{ $opd->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada data OPD.
                                @if(auth()->user()->isSuperAdmin())
                                <br><a href="{{ route('opd.create') }}">Tambah OPD pertama</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($opds->hasPages())
        <div class="card-footer bg-white">
            {{ $opds->links() }}
        </div>
        @endif
    </div>
@endsection
