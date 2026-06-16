<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\Unit;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $opds = Opd::withCount('units', 'users')->latest()->paginate(15);

        return view('opd.index', compact('opds'));
    }

    public function create()
    {
        $this->authorizeSuperAdmin();

        return view('opd.create');
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:opd,kode',
            'nama' => 'required|string|max:255',
            'nama_uk' => 'required|string|max:255',
            'units_up' => 'nullable|array',
            'units_up.*.nama' => 'required_with:units_up|string|max:255',
        ]);

        $opd = Opd::create([
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
        ]);

        $opd->units()->create([
            'jenis' => 'UK',
            'nama' => $validated['nama_uk'],
        ]);

        if (! empty($validated['units_up'])) {
            foreach ($validated['units_up'] as $up) {
                if (! empty($up['nama'])) {
                    $opd->units()->create([
                        'jenis' => 'UP',
                        'nama' => $up['nama'],
                    ]);
                }
            }
        }

        return redirect()->route('opd.index')->with('success', 'OPD berhasil ditambahkan.');
    }

    public function show(Opd $opd)
    {
        $opd->load(['units', 'users']);

        return view('opd.show', compact('opd'));
    }

    public function edit(Opd $opd)
    {
        $this->authorizeSuperAdmin();
        $opd->load('units');

        return view('opd.edit', compact('opd'));
    }

    public function update(Request $request, Opd $opd)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:opd,kode,' . $opd->id,
            'nama' => 'required|string|max:255',
        ]);

        $opd->update($validated);

        return redirect()->route('opd.show', $opd)->with('success', 'OPD berhasil diperbarui.');
    }

    public function destroy(Opd $opd)
    {
        $this->authorizeSuperAdmin();

        $opd->delete();

        return redirect()->route('opd.index')->with('success', 'OPD berhasil dihapus.');
    }

    private function authorizeSuperAdmin(): void
    {
        if (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengakses fitur ini.');
        }
    }
}
