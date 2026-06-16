<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RHAS {{ $jenis }} — {{ $evaluasi->unit->opd->nama }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            color: #333;
            line-height: 1.5;
        }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 14pt; margin: 0; }
        .header h2 { font-size: 12pt; margin: 5px 0; font-weight: normal; }
        .header p { font-size: 9pt; color: #666; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { padding: 3px 8px; vertical-align: top; }
        .info-table .label { font-weight: bold; width: 150px; }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9pt;
        }
        table.data th, table.data td {
            border: 1px solid #999;
            padding: 6px 8px;
            text-align: left;
        }
        table.data th {
            background-color: #2563EB;
            color: white;
            font-weight: bold;
        }
        table.data tr:nth-child(even) { background-color: #f8f9fa; }
        .aspek-header {
            background-color: #E4ECFC !important;
            font-weight: bold;
        }
        .sub-aspek-header {
            background-color: #F1F5FD !important;
            font-style: italic;
        }
        .level-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9pt;
        }
        .na-badge { color: #666; font-style: italic; }
        .signature-block {
            width: 100%;
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .signature-block td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 10px 20px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RISALAH HASIL AUDIT SISTEM KEARSIPAN INTERNAL</h1>
        <h2>(RHAS {{ $jenis }})</h2>
        <p>Kabupaten Hulu Sungai Selatan — Tahun {{ $evaluasi->periode->tahun }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">OPD</td>
            <td>: {{ $evaluasi->unit->opd->nama }}</td>
        </tr>
        <tr>
            <td class="label">{{ $unitLabel }}</td>
            <td>: {{ $evaluasi->unit->nama }}</td>
        </tr>
        <tr>
            <td class="label">Instrumen</td>
            <td>: {{ $evaluasi->instrumen->jenis }} v{{ $evaluasi->instrumen->versi }}</td>
        </tr>
        <tr>
            <td class="label">Periode</td>
            <td>: {{ $evaluasi->periode->tahun }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Aspek / Pernyataan</th>
                <th style="width: 200px;">Kondisi Faktual</th>
                <th style="width: 50px;">Level</th>
                <th style="width: 200px;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evaluasi->instrumen->aspeks as $aspek)
                <tr class="aspek-header">
                    <td>{{ $aspek->nomor }}</td>
                    <td colspan="4">{{ $aspek->nama }}</td>
                </tr>

                @foreach($aspek->subAspeks as $subAspek)
                    <tr class="sub-aspek-header">
                        <td>{{ $subAspek->nomor }}</td>
                        <td colspan="4">{{ $subAspek->nama }}</td>
                    </tr>

                    @php
                        $pernyataanList = $subAspek->pernyataans;
                    @endphp

                    @foreach($pernyataanList as $p)
                        @php
                            $j = $jawabans[$p->id] ?? null;
                            $pCol = $pilihanCol ?? 'pilihan_mandiri_id';
                            $cCol = $catatanCol ?? 'catatan_mandiri';
                            $pId = $j?->{$pCol};
                            $pilihan = $pId ? $p->pilihans->firstWhere('id', $pId) : null;
                        @endphp
                        <tr>
                            <td>{{ $p->nomor }}</td>
                            <td>{{ $p->teks }}</td>
                            <td>{{ $j?->kondisi_faktual ?? '-' }}</td>
                            <td style="text-align: center;">
                                @if($j?->is_na)
                                    <span class="na-badge">N/A</span>
                                @elseif($pilihan)
                                    {{ $pilihan->level }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $j?->{$cCol} ?? '-' }}</td>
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
