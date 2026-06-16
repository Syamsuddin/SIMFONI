<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\PenugasanAuditor;
use App\Models\PeriodeEvaluasi;
use App\Models\User;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    public function create(PeriodeEvaluasi $periode)
    {
        if ($periode->status !== 'PERSIAPAN') {
            return back()->with('error', 'Penugasan hanya bisa dilakukan saat PERSIAPAN.');
        }

        $assignedOpdIds = $periode->penugasanAuditor()->pluck('opd_id');
        $opds = Opd::whereNotIn('id', $assignedOpdIds)->orderBy('nama')->get();
        $auditors = User::where('role', 'auditor')->where('is_active', true)->orderBy('name')->get();

        return view('penugasan.create', compact('periode', 'opds', 'auditors'));
    }

    public function store(Request $request, PeriodeEvaluasi $periode)
    {
        if ($periode->status !== 'PERSIAPAN') {
            return back()->with('error', 'Penugasan hanya bisa dilakukan saat PERSIAPAN.');
        }

        $validated = $request->validate([
            'opd_id' => 'required|exists:opd,id',
            'auditor_id' => 'required|exists:users,id',
        ]);

        $auditor = User::findOrFail($validated['auditor_id']);
        if ($auditor->role !== 'auditor') {
            return back()->with('error', 'User yang dipilih bukan auditor.')->withInput();
        }

        $exists = PenugasanAuditor::where('periode_id', $periode->id)
            ->where('opd_id', $validated['opd_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'OPD ini sudah ditugaskan auditor pada periode ini.')->withInput();
        }

        PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $validated['opd_id'],
            'auditor_id' => $validated['auditor_id'],
        ]);

        return redirect()->route('periode.show', $periode)
            ->with('success', 'Auditor berhasil ditugaskan.');
    }

    public function destroy(PeriodeEvaluasi $periode, PenugasanAuditor $penugasan)
    {
        if ($periode->status !== 'PERSIAPAN') {
            return back()->with('error', 'Penugasan hanya bisa dihapus saat PERSIAPAN.');
        }

        $penugasan->delete();

        return redirect()->route('periode.show', $periode)
            ->with('success', 'Penugasan auditor berhasil dihapus.');
    }
}
