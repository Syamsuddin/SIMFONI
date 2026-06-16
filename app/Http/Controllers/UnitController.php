<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function store(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:UK,UP',
            'nama' => 'required|string|max:255',
            'nama_kepala' => 'nullable|string|max:255',
            'jabatan_kepala' => 'nullable|string|max:255',
        ]);

        if ($validated['jenis'] === 'UK' && $opd->units()->where('jenis', 'UK')->exists()) {
            return back()->with('error', 'OPD ini sudah memiliki Unit Kearsipan.');
        }

        $opd->units()->create($validated);

        return redirect()->route('opd.show', $opd)->with('success', 'Unit berhasil ditambahkan.');
    }

    public function update(Request $request, Opd $opd, Unit $unit)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_kepala' => 'nullable|string|max:255',
            'jabatan_kepala' => 'nullable|string|max:255',
        ]);

        $unit->update($validated);

        return redirect()->route('opd.show', $opd)->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Opd $opd, Unit $unit)
    {
        if ($unit->isUK()) {
            return back()->with('error', 'Unit Kearsipan tidak dapat dihapus.');
        }

        $unit->delete();

        return redirect()->route('opd.show', $opd)->with('success', 'Unit berhasil dihapus.');
    }
}
