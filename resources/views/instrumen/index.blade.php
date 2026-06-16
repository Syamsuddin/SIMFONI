@extends('layouts.app')

@section('title', 'Instrumen ASKI')

@section('breadcrumb')
    <li class="breadcrumb-item active">Instrumen ASKI</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Instrumen ASKI</h2>
            <p class="text-muted mb-0">Kelola instrumen Audit Sistem Kearsipan Internal</p>
        </div>
        <a href="{{ route('instrumen.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Buat Instrumen
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Tahun</th>
                            <th>Versi</th>
                            <th>Jumlah Aspek</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instrumens as $instrumen)
                        <tr>
                            <td>
                                <span class="badge {{ $instrumen->isUK() ? 'bg-primary' : 'bg-success' }} badge-status">
                                    {{ $instrumen->jenis }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ $instrumen->tahun }}</td>
                            <td>{{ $instrumen->versi }}</td>
                            <td>{{ $instrumen->aspeks_count }}</td>
                            <td>
                                @if($instrumen->is_active)
                                    <i class="bi bi-check-circle-fill text-success"></i> Aktif
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> Nonaktif
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('instrumen.show', $instrumen) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                <a href="{{ route('instrumen.edit', $instrumen) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('instrumen.destroy', $instrumen) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus instrumen {{ $instrumen->jenis }} {{ $instrumen->tahun }}? Semua aspek dan pernyataan ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
                                Belum ada instrumen. <a href="{{ route('instrumen.create') }}">Buat instrumen pertama</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($instrumens->hasPages())
        <div class="card-footer bg-white">{{ $instrumens->links() }}</div>
        @endif
    </div>
@endsection
