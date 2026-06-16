@php
    $pilihanField = $pilihanField ?? 'pilihan_mandiri_id';
    $isFinal = $isFinal ?? false;
    $jawaban = $jawabans[$p->id] ?? null;
    $selectedPilihan = $jawaban?->{$pilihanField};
    $isNa = $jawaban?->is_na ?? false;
@endphp

<div class="border rounded p-3 mb-3 ms-3">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <div class="flex-grow-1">
            <strong><span class="text-muted">{{ $p->nomor }}.</span> {{ $p->teks }}</strong>
        </div>
        @if($canEdit)
        <div class="form-check ms-3 flex-shrink-0">
            <input class="form-check-input" type="checkbox"
                   id="na_{{ $p->id }}" name="jawaban[{{ $p->id }}][is_na]" value="1"
                   {{ $isNa ? 'checked' : '' }}
                   onchange="toggleNA({{ $p->id }})">
            <label class="form-check-label text-muted" for="na_{{ $p->id }}">N/A</label>
        </div>
        @elseif($isNa)
        <span class="badge bg-secondary badge-status">N/A</span>
        @endif
    </div>

    <div id="pilihan_group_{{ $p->id }}" class="{{ $isNa ? 'd-none' : '' }}">
        {{-- Show catatan auditor during EVALUASI_FINAL --}}
        @if($isFinal && $jawaban?->catatan_mandiri)
        <div class="alert alert-warning py-2 mb-2">
            <small><i class="bi bi-chat-left-text me-1"></i><strong>Catatan Auditor:</strong> {{ $jawaban->catatan_mandiri }}</small>
        </div>
        @endif

        @if($canEdit)
            <div class="row g-2 mb-2">
                @foreach($p->pilihans as $pilihan)
                <div class="col">
                    <input type="radio" class="btn-check" name="jawaban[{{ $p->id }}][{{ $pilihanField }}]"
                           id="pil_{{ $p->id }}_{{ $pilihan->id }}" value="{{ $pilihan->id }}"
                           {{ $selectedPilihan == $pilihan->id ? 'checked' : '' }}>
                    <label class="btn btn-outline-primary w-100 py-2" for="pil_{{ $p->id }}_{{ $pilihan->id }}"
                           title="{{ $pilihan->keterangan }}">
                        <div class="fw-bold">Level {{ $pilihan->level }}</div>
                        <small class="text-muted">Skor: {{ $pilihan->skor }}</small>
                    </label>
                </div>
                @endforeach
            </div>

            <div class="form-floating mb-2">
                <textarea class="form-control" name="jawaban[{{ $p->id }}][kondisi_faktual]"
                          style="height: 60px" placeholder="Kondisi faktual">{{ $jawaban?->kondisi_faktual }}</textarea>
                <label>Kondisi Faktual</label>
            </div>
        @else
            @if($jawaban && $jawaban->pilihanMandiri)
                <div class="mb-2">
                    <span class="badge bg-primary badge-status">Level {{ $jawaban->pilihanMandiri->level }} — Skor {{ $jawaban->pilihanMandiri->skor }}</span>
                </div>
            @endif
            @if($jawaban?->kondisi_faktual)
                <p class="text-muted mb-2"><small><strong>Kondisi faktual:</strong> {{ $jawaban->kondisi_faktual }}</small></p>
            @endif
        @endif
    </div>

    {{-- Bukti Dukung --}}
    <div class="mt-2 pt-2 border-top">
        <small class="text-muted fw-semibold"><i class="bi bi-paperclip me-1"></i>Bukti Dukung</small>

        @if($jawaban)
            @foreach($jawaban->buktiDukungs as $bukti)
            <div class="d-flex align-items-center gap-2 mt-1">
                <a href="{{ route('bukti.download', $bukti) }}" class="text-primary text-decoration-none" title="{{ $bukti->original_name }}">
                    <i class="bi bi-file-earmark me-1"></i>{{ Str::limit($bukti->original_name, 30) }}
                </a>
                <small class="text-muted">({{ number_format($bukti->size_bytes / 1024, 0) }} KB)</small>
                @if($canEdit)
                <form action="{{ route('bukti.destroy', $bukti) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus file ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-x-circle"></i></button>
                </form>
                @endif
            </div>
            @endforeach
        @endif

        @if($canEdit && $jawaban)
        <div class="mt-2">
            <form action="{{ route('bukti.store', $jawaban) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                @csrf
                <input type="file" name="file" class="form-control form-control-sm" style="max-width: 300px;"
                       accept=".pdf,.jpg,.jpeg,.png">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-upload"></i>
                </button>
            </form>
        </div>
        @elseif($canEdit && !$jawaban)
        <small class="text-muted d-block mt-1">Simpan jawaban terlebih dahulu untuk mengupload bukti.</small>
        @endif
    </div>
</div>

@if($canEdit)
@once
@push('scripts')
<script>
function toggleNA(id) {
    const checked = document.getElementById('na_' + id).checked;
    const group = document.getElementById('pilihan_group_' + id);
    group.classList.toggle('d-none', checked);
    if (checked) {
        group.querySelectorAll('input[type=radio]').forEach(r => r.checked = false);
    }
}
</script>
@endpush
@endonce
@endif
