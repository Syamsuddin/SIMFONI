@extends('layouts.app')

@section('title', $instrumen->jenis . ' ' . $instrumen->tahun)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('instrumen.index') }}">Instrumen ASKI</a></li>
    <li class="breadcrumb-item active">{{ $instrumen->jenis }} {{ $instrumen->tahun }}</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <span class="badge {{ $instrumen->isUK() ? 'bg-primary' : 'bg-success' }} me-2">{{ $instrumen->jenis }}</span>
                Tahun {{ $instrumen->tahun }} v{{ $instrumen->versi }}
            </h2>
            <p class="text-muted mb-0">
                {{ $instrumen->aspeks->count() }} aspek ·
                {{ $instrumen->totalPernyataan() }} pernyataan ·
                @if($instrumen->is_active)
                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                @else
                    <span class="text-danger"><i class="bi bi-x-circle-fill"></i> Nonaktif</span>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('instrumen.edit', $instrumen) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
        </div>
    </div>

    {{-- Bobot Summary --}}
    @php
        $totalBobotAspek = $instrumen->aspeks->sum('bobot_aspek');
    @endphp
    <div class="alert {{ abs($totalBobotAspek - 1.0) < 0.001 ? 'alert-success' : 'alert-warning' }} d-flex align-items-center mb-4">
        <i class="bi bi-{{ abs($totalBobotAspek - 1.0) < 0.001 ? 'check-circle-fill' : 'exclamation-triangle-fill' }} me-2"></i>
        <div>
            Total bobot aspek: <strong>{{ number_format($totalBobotAspek, 4) }}</strong>
            @if(abs($totalBobotAspek - 1.0) >= 0.001)
                — harus sama dengan 1.0000
            @else
                — valid
            @endif
        </div>
    </div>

    {{-- Hierarchy: Aspek → SubAspek → Pernyataan --}}
    @foreach($instrumen->aspeks as $aspek)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <span class="text-muted me-2">{{ $aspek->nomor }}.</span>
                        {{ $aspek->nama }}
                    </h5>
                    <small class="text-muted">Bobot: {{ number_format($aspek->bobot_aspek, 4) }}</small>
                </div>
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-outline-warning"
                            data-bs-toggle="modal" data-bs-target="#editAspekModal{{ $aspek->id }}">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form action="{{ route('aspek.destroy', [$instrumen, $aspek]) }}" method="POST"
                          onsubmit="return confirm('Hapus aspek {{ $aspek->nama }}? Semua sub-aspek dan pernyataan ikut terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            @php
                $totalBobotSa = $aspek->subAspeks->sum('bobot_sub_aspek');
            @endphp
            @if($aspek->subAspeks->count() > 0 && abs($totalBobotSa - 1.0) >= 0.001)
            <div class="alert alert-warning py-2 mb-3">
                <small><i class="bi bi-exclamation-triangle me-1"></i>Total bobot sub-aspek: {{ number_format($totalBobotSa, 4) }} (harus 1.0000)</small>
            </div>
            @endif

            @foreach($aspek->subAspeks as $subAspek)
            <div class="border rounded p-3 mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="mb-0">
                            <span class="text-muted me-1">{{ $subAspek->nomor }}.</span>
                            {{ $subAspek->nama }}
                        </h6>
                        <small class="text-muted">Bobot: {{ number_format($subAspek->bobot_sub_aspek, 4) }}</small>
                    </div>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-outline-warning"
                                data-bs-toggle="modal" data-bs-target="#editSubAspekModal{{ $subAspek->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('sub-aspek.destroy', $subAspek) }}" method="POST"
                              onsubmit="return confirm('Hapus sub-aspek ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>

                {{-- Pernyataan list --}}
                @php
                    $allPernyataans = $subAspek->pernyataans->whereNull('bagian_id');
                    $hasBagian = $subAspek->bagians->isNotEmpty();
                @endphp

                @if($hasBagian)
                    @foreach($subAspek->bagians as $bagian)
                    <div class="ms-3 mb-2">
                        <strong class="text-muted"><i class="bi bi-folder me-1"></i>{{ $bagian->nama }} ({{ $bagian->kode }})</strong>
                        <div class="ms-3 mt-1">
                            @foreach($bagian->pernyataans as $p)
                            <div class="d-flex justify-content-between align-items-start py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div>
                                    <span class="text-muted me-1">{{ $p->nomor }}.</span>
                                    {{ $p->teks }}
                                    <br><small class="text-muted">5 level ({{ $p->pilihans->pluck('skor')->implode('/') }})</small>
                                </div>
                                <div class="d-flex gap-1 ms-2 flex-shrink-0">
                                    <button type="button" class="btn btn-sm btn-outline-warning"
                                            data-bs-toggle="modal" data-bs-target="#editPernyataanModal{{ $p->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('pernyataan.destroy', $p) }}" method="POST"
                                          onsubmit="return confirm('Hapus pernyataan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @endif

                @foreach($allPernyataans as $p)
                <div class="d-flex justify-content-between align-items-start py-2 ms-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <span class="text-muted me-1">{{ $p->nomor }}.</span>
                        {{ $p->teks }}
                        <br><small class="text-muted">5 level ({{ $p->pilihans->pluck('skor')->implode('/') }})</small>
                    </div>
                    <div class="d-flex gap-1 ms-2 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-outline-warning"
                                data-bs-toggle="modal" data-bs-target="#editPernyataanModal{{ $p->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('pernyataan.destroy', $p) }}" method="POST"
                              onsubmit="return confirm('Hapus pernyataan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach

                {{-- Add pernyataan button --}}
                <div class="mt-2 ms-3">
                    <button type="button" class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal" data-bs-target="#addPernyataanModal{{ $subAspek->id }}">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Pernyataan
                    </button>
                </div>
            </div>
            @endforeach

            {{-- Add sub-aspek button --}}
            <button type="button" class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal" data-bs-target="#addSubAspekModal{{ $aspek->id }}">
                <i class="bi bi-plus-circle me-1"></i>Tambah Sub-Aspek
            </button>
        </div>
    </div>
    @endforeach

    {{-- Add Aspek --}}
    <div class="card border-0 shadow-sm border-dashed">
        <div class="card-body text-center py-4">
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addAspekModal">
                <i class="bi bi-plus-circle me-2"></i>Tambah Aspek
            </button>
        </div>
    </div>

    {{-- ========== MODALS ========== --}}

    {{-- Add Aspek Modal --}}
    <div class="modal fade" id="addAspekModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('aspek.store', $instrumen) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Aspek</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nomor" required placeholder="Nomor">
                            <label>Nomor (mis. III)</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nama" required placeholder="Nama">
                            <label>Nama Aspek</label>
                        </div>
                        <div class="form-floating">
                            <input type="number" class="form-control" name="bobot_aspek" step="0.0001" min="0" max="1" required placeholder="Bobot">
                            <label>Bobot Aspek (0-1)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Aspek Modals --}}
    @foreach($instrumen->aspeks as $aspek)
    <div class="modal fade" id="editAspekModal{{ $aspek->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('aspek.update', [$instrumen, $aspek]) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Aspek {{ $aspek->nomor }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nomor" value="{{ $aspek->nomor }}" required>
                            <label>Nomor</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nama" value="{{ $aspek->nama }}" required>
                            <label>Nama</label>
                        </div>
                        <div class="form-floating">
                            <input type="number" class="form-control" name="bobot_aspek" value="{{ $aspek->bobot_aspek }}" step="0.0001" min="0" max="1" required>
                            <label>Bobot (0-1)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Add SubAspek Modal for this Aspek --}}
    <div class="modal fade" id="addSubAspekModal{{ $aspek->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('sub-aspek.store', $aspek) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Sub-Aspek ke {{ $aspek->nomor }}. {{ $aspek->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nomor" required placeholder="Nomor">
                            <label>Nomor (mis. I.5)</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nama" required placeholder="Nama">
                            <label>Nama Sub-Aspek</label>
                        </div>
                        <div class="form-floating">
                            <input type="number" class="form-control" name="bobot_sub_aspek" step="0.0001" min="0" max="1" required placeholder="Bobot">
                            <label>Bobot Sub-Aspek (0-1)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit SubAspek Modals --}}
    @foreach($aspek->subAspeks as $subAspek)
    <div class="modal fade" id="editSubAspekModal{{ $subAspek->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('sub-aspek.update', $subAspek) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Sub-Aspek {{ $subAspek->nomor }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nomor" value="{{ $subAspek->nomor }}" required>
                            <label>Nomor</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nama" value="{{ $subAspek->nama }}" required>
                            <label>Nama</label>
                        </div>
                        <div class="form-floating">
                            <input type="number" class="form-control" name="bobot_sub_aspek" value="{{ $subAspek->bobot_sub_aspek }}" step="0.0001" min="0" max="1" required>
                            <label>Bobot (0-1)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Add Pernyataan Modal --}}
    <div class="modal fade" id="addPernyataanModal{{ $subAspek->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('pernyataan.store', $subAspek) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pernyataan ke {{ $subAspek->nomor }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nomor" required placeholder="Nomor">
                            <label>Nomor</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="teks" required style="height: 100px" placeholder="Teks"></textarea>
                            <label>Teks Pernyataan</label>
                        </div>
                        @if($subAspek->bagians->isNotEmpty())
                        <div class="form-floating">
                            <select class="form-select" name="bagian_id">
                                <option value="">Tanpa bagian</option>
                                @foreach($subAspek->bagians as $bagian)
                                <option value="{{ $bagian->id }}">{{ $bagian->nama }} ({{ $bagian->kode }})</option>
                                @endforeach
                            </select>
                            <label>Bagian</label>
                        </div>
                        @endif
                        <div class="alert alert-info mt-3 py-2">
                            <small><i class="bi bi-info-circle me-1"></i>5 level pilihan (skor 20/40/60/80/100) otomatis dibuat.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Edit Pernyataan Modals --}}
    @foreach($aspek->subAspeks as $subAspek)
    @foreach($subAspek->pernyataans as $p)
    <div class="modal fade" id="editPernyataanModal{{ $p->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('pernyataan.update', $p) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pernyataan {{ $p->nomor }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nomor" value="{{ $p->nomor }}" required>
                            <label>Nomor</label>
                        </div>
                        <div class="form-floating">
                            <textarea class="form-control" name="teks" required style="height: 100px">{{ $p->teks }}</textarea>
                            <label>Teks Pernyataan</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    @endforeach
    @endforeach
@endsection
