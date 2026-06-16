<?php

namespace App\Http\Controllers;

use App\Models\BuktiDukung;
use App\Models\JawabanPernyataan;
use App\Services\BuktiDukungStorage;
use Illuminate\Http\Request;

class BuktiDukungController extends Controller
{
    public function store(Request $request, JawabanPernyataan $jawaban, BuktiDukungStorage $storage)
    {
        $this->authorizeAccess($jawaban);

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $storage->store($request->file('file'), $jawaban, auth()->id());

        return back()->with('success', 'Bukti dukung berhasil diunggah.');
    }

    public function download(BuktiDukung $bukti, BuktiDukungStorage $storage)
    {
        $this->authorizeAccess($bukti->jawabanPernyataan);

        return response()->download($storage->path($bukti), $bukti->original_name);
    }

    public function destroy(BuktiDukung $bukti, BuktiDukungStorage $storage)
    {
        $this->authorizeAccess($bukti->jawabanPernyataan);

        $storage->delete($bukti);

        return back()->with('success', 'Bukti dukung berhasil dihapus.');
    }

    private function authorizeAccess(JawabanPernyataan $jawaban): void
    {
        $user = auth()->user();
        $evaluasi = $jawaban->evaluasiUnit;

        if ($user->isSuperAdmin()) {
            return;
        }

        if ($user->isOperatorOpd() && $user->opd_id === $evaluasi->unit->opd_id) {
            return;
        }

        if ($user->isAuditor()) {
            $assigned = $evaluasi->periode->penugasanAuditor()
                ->where('opd_id', $evaluasi->unit->opd_id)
                ->where('auditor_id', $user->id)
                ->exists();
            if ($assigned) {
                return;
            }
        }

        abort(403, 'Anda tidak memiliki akses ke bukti dukung ini.');
    }
}
