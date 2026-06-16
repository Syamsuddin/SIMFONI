<?php

namespace App\Http\Controllers;

use App\Models\DataUmumOpd;
use App\Models\Opd;
use App\Models\PeriodeEvaluasi;
use Illuminate\Http\Request;

class DataUmumController extends Controller
{
    public function edit(PeriodeEvaluasi $periode, Opd $opd)
    {
        $this->authorizeAccess($opd);

        $dataUmum = DataUmumOpd::firstOrNew(
            ['periode_id' => $periode->id, 'opd_id' => $opd->id],
            ['payload' => []]
        );

        return view('data-umum.edit', compact('periode', 'opd', 'dataUmum'));
    }

    public function update(Request $request, PeriodeEvaluasi $periode, Opd $opd)
    {
        $this->authorizeAccess($opd);

        $validated = $request->validate([
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:50',
            'email_opd' => 'nullable|email|max:255',
            'nama_kepala_opd' => 'nullable|string|max:255',
            'nip_kepala_opd' => 'nullable|string|max:50',
            'jabatan_kepala_opd' => 'nullable|string|max:255',
            'jumlah_pegawai' => 'nullable|integer|min:0',
            'jumlah_arsiparis' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:1000',
        ]);

        DataUmumOpd::updateOrCreate(
            ['periode_id' => $periode->id, 'opd_id' => $opd->id],
            ['payload' => $validated]
        );

        return redirect()->route('periode.show', $periode)
            ->with('success', "Data umum {$opd->nama} berhasil disimpan.");
    }

    private function authorizeAccess(Opd $opd): void
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return;
        }

        if ($user->isOperatorOpd() && $user->opd_id === $opd->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke data OPD ini.');
    }
}
