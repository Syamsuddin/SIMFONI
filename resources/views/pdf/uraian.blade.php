<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uraian Hasil Pengawasan — {{ $evaluasi->unit->opd->nama }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 14pt; margin: 0; }
        .header h2 { font-size: 11pt; margin: 5px 0; font-weight: normal; }
        .header p { font-size: 9pt; color: #666; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { padding: 3px 8px; vertical-align: top; }
        .info-table .label { font-weight: bold; width: 150px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 9pt; }
        table.data th, table.data td { border: 1px solid #999; padding: 6px 8px; text-align: left; vertical-align: top; }
        table.data th { background-color: #2563EB; color: white; font-weight: bold; }
        .aspek-row { background-color: #E4ECFC; font-weight: bold; }
        .sa-row { background-color: #F1F5FD; font-style: italic; }
        .signature-block { width: 100%; margin-top: 40px; page-break-inside: avoid; }
        .signature-block td { width: 50%; text-align: center; vertical-align: top; padding: 10px 20px; }
        .signature-line { margin-top: 60px; border-top: 1px solid #333; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>URAIAN HASIL PENGAWASAN KEARSIPAN</h1>
        <h2>(BAB II)</h2>
        <p>Kabupaten Hulu Sungai Selatan — Tahun {{ $evaluasi->periode->tahun }}</p>
    </div>

    <table class="info-table">
        <tr><td class="label">OPD</td><td>: {{ $evaluasi->unit->opd->nama }}</td></tr>
        <tr><td class="label">{{ $unitLabel }}</td><td>: {{ $evaluasi->unit->nama }}</td></tr>
        <tr><td class="label">Instrumen</td><td>: {{ $evaluasi->instrumen->jenis }} v{{ $evaluasi->instrumen->versi }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Pernyataan</th>
                <th style="width: 150px;">Kondisi Faktual</th>
                <th style="width: 50px;">Level</th>
                <th style="width: 150px;">Catatan</th>
                <th style="width: 150px;">Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evaluasi->instrumen->aspeks as $aspek)
            <tr class="aspek-row">
                <td>{{ $aspek->nomor }}</td>
                <td colspan="5">{{ $aspek->nama }}</td>
            </tr>
            @foreach($aspek->subAspeks as $subAspek)
            <tr class="sa-row">
                <td>{{ $subAspek->nomor }}</td>
                <td colspan="5">{{ $subAspek->nama }}</td>
            </tr>
            @foreach($subAspek->pernyataans as $p)
            @php
                $j = $jawabans[$p->id] ?? null;
                $pId = $j?->pilihan_nilai_final_id ?? $j?->pilihan_mandiri_id;
                $pilihan = $pId ? $p->pilihans->firstWhere('id', $pId) : null;
            @endphp
            <tr>
                <td>{{ $p->nomor }}</td>
                <td>{{ $p->teks }}</td>
                <td>{{ $j?->kondisi_faktual ?? '-' }}</td>
                <td style="text-align: center;">
                    @if($j?->is_na)
                        N/A
                    @elseif($pilihan)
                        {{ $pilihan->level }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $j?->catatan_final ?? $j?->catatan_mandiri ?? '-' }}</td>
                <td>{{ $j?->rekomendasi ?? '-' }}</td>
            </tr>
            @endforeach
            @endforeach
            @endforeach
        </tbody>
    </table>

    <table class="signature-block">
        <tr>
            <td>
                <p>Mengetahui,</p>
                <p>Kepala {{ $unitLabel }}</p>
                <div class="signature-line">
                    {{ $evaluasi->unit->nama_kepala ?? '.............................' }}<br>
                    <small>{{ $evaluasi->unit->jabatan_kepala ?? '' }}</small>
                </div>
            </td>
            <td>
                <p>&nbsp;</p>
                <p>Auditor</p>
                <div class="signature-line">
                    .............................<br>
                    <small>NIP.</small>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
