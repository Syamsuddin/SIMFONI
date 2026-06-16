<?php

namespace App\Http\Controllers;

use App\Models\PeriodeEvaluasi;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = PeriodeEvaluasi::withCount('penugasanAuditor')
            ->orderByDesc('tahun')
            ->paginate(15);

        return view('periode.index', compact('periodes'));
    }

    public function create()
    {
        return view('periode.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|integer|min:2020|max:2099|unique:periode_evaluasi,tahun',
            'tanggal_buka' => 'nullable|date',
        ]);

        $validated['status'] = 'PERSIAPAN';

        PeriodeEvaluasi::create($validated);

        return redirect()->route('periode.index')->with('success', 'Periode evaluasi berhasil dibuat.');
    }

    public function show(PeriodeEvaluasi $periode)
    {
        $periode->load(['penugasanAuditor.opd', 'penugasanAuditor.auditor']);

        return view('periode.show', compact('periode'));
    }

    public function edit(PeriodeEvaluasi $periode)
    {
        if ($periode->isLocked()) {
            return back()->with('error', 'Periode yang sudah dikunci tidak dapat diedit.');
        }

        return view('periode.edit', compact('periode'));
    }

    public function update(Request $request, PeriodeEvaluasi $periode)
    {
        if ($periode->isLocked()) {
            return back()->with('error', 'Periode yang sudah dikunci tidak dapat diedit.');
        }

        $validated = $request->validate([
            'tanggal_buka' => 'nullable|date',
            'tanggal_exit_meeting' => 'nullable|date',
        ]);

        $periode->update($validated);

        return redirect()->route('periode.show', $periode)->with('success', 'Periode berhasil diperbarui.');
    }

    public function destroy(PeriodeEvaluasi $periode)
    {
        if ($periode->status !== 'PERSIAPAN') {
            return back()->with('error', 'Hanya periode dengan status PERSIAPAN yang dapat dihapus.');
        }

        $periode->delete();

        return redirect()->route('periode.index')->with('success', 'Periode berhasil dihapus.');
    }
}
