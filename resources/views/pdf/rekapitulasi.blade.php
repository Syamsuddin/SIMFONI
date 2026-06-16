<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Nilai — {{ $evaluasi->unit->opd->nama }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 14pt; margin: 0; }
        .header h2 { font-size: 12pt; margin: 5px 0; font-weight: normal; }
        .header p { font-size: 9pt; color: #666; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { padding: 3px 8px; vertical-align: top; }
        .info-table .label { font-weight: bold; width: 150px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 9pt; }
        table.data th, table.data td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        table.data th { background-color: #2563EB; color: white; font-weight: bold; }
        .aspek-row { background-color: #E4ECFC; font-weight: bold; }
        .total-row { background-color: #2563EB; color: white; font-weight: bold; font-size: 11pt; }
        .predikat-box { text-align: center; margin: 20px 0; padding: 15px; border: 2px solid #2563EB; }
        .predikat-box .kode { font-size: 36pt; font-weight: bold; color: #2563EB; }
        .predikat-box .label { font-size: 12pt; color: #666; }
        .signature-block { width: 100%; margin-top: 40px; page-break-inside: avoid; }
        .signature-block td { width: 50%; text-align: center; vertical-align: top; padding: 10px 20px; }
        .signature-line { margin-top: 60px; border-top: 1px solid #333; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAPITULASI NILAI</h1>
        <h2>Audit Sistem Kearsipan Internal</h2>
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
                <th>Aspek / Sub-Aspek</th>
                <th style="width: 70px;">Bobot</th>
                <th style="width: 100px;">Nilai</th>
                <th style="width: 100px;">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasil['rincian'] as $aspek)
            <tr class="aspek-row">
                <td>{{ $aspek['nomor'] }}</td>
                <td>{{ $aspek['nama'] }}</td>
                <td style="text-align: center;">{{ number_format($aspek['bobot_aspek'] * 100, 1) }}%</td>
                <td style="text-align: center;">{{ number_format($aspek['nilai_aspek'], 2) }}</td>
                <td style="text-align: center;">{{ number_format($aspek['nilai_akhir_aspek'], 2) }}</td>
            </tr>
            @foreach($aspek['sub_aspeks'] as $sa)
            <tr>
                <td style="padding-left: 20px;">{{ $sa['nomor'] }}</td>
                <td style="padding-left: 20px;">{{ $sa['nama'] }}</td>
                <td style="text-align: center;">{{ number_format($sa['bobot_sub_aspek'] * 100, 1) }}%</td>
                <td style="text-align: center;">{{ $sa['nilai_sub_aspek'] }}/{{ $sa['standar_sub_aspek'] }}</td>
                <td style="text-align: center;">{{ number_format($sa['nilai_tertimbang'], 2) }}</td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">NILAI TOTAL</td>
                <td style="text-align: center;">{{ number_format($hasil['nilai_total'], 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="predikat-box">
        <div class="kode">{{ $hasil['predikat_kode'] }}</div>
        <div class="label">{{ $hasil['predikat_label'] }}</div>
    </div>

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
