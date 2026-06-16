<?php

namespace App\Http\Controllers;

use App\Models\Aspek;
use App\Models\Instrumen;
use App\Models\Pernyataan;
use App\Models\SubAspek;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrumenController extends Controller
{
    public function index()
    {
        $instrumens = Instrumen::withCount('aspeks')
            ->orderByDesc('tahun')
            ->orderBy('jenis')
            ->paginate(15);

        return view('instrumen.index', compact('instrumens'));
    }

    public function create()
    {
        return view('instrumen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => ['required', Rule::in(['ASKI-UK', 'ASKI-UP'])],
            'tahun' => 'required|integer|min:2020|max:2099',
            'versi' => 'required|string|max:10',
        ]);

        $exists = Instrumen::where('jenis', $validated['jenis'])
            ->where('tahun', $validated['tahun'])
            ->where('versi', $validated['versi'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Instrumen dengan jenis, tahun, dan versi yang sama sudah ada.')->withInput();
        }

        $instrumen = Instrumen::create($validated);

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Instrumen berhasil dibuat. Tambahkan aspek dan pernyataan.');
    }

    public function show(Instrumen $instrumen)
    {
        $instrumen->load([
            'aspeks.subAspeks.pernyataans.pilihans',
            'aspeks.subAspeks.bagians.pernyataans',
        ]);

        return view('instrumen.show', compact('instrumen'));
    }

    public function edit(Instrumen $instrumen)
    {
        return view('instrumen.edit', compact('instrumen'));
    }

    public function update(Request $request, Instrumen $instrumen)
    {
        $validated = $request->validate([
            'versi' => 'required|string|max:10',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $instrumen->update($validated);

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Instrumen berhasil diperbarui.');
    }

    public function destroy(Instrumen $instrumen)
    {
        $instrumen->delete();

        return redirect()->route('instrumen.index')
            ->with('success', 'Instrumen berhasil dihapus.');
    }

    // --- Aspek CRUD ---

    public function storeAspek(Request $request, Instrumen $instrumen)
    {
        $validated = $request->validate([
            'nomor' => 'required|string|max:10',
            'nama' => 'required|string|max:255',
            'bobot_aspek' => 'required|numeric|min:0|max:1',
        ]);

        $validated['urutan'] = $instrumen->aspeks()->max('urutan') + 1;

        $instrumen->aspeks()->create($validated);

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Aspek berhasil ditambahkan.');
    }

    public function updateAspek(Request $request, Instrumen $instrumen, Aspek $aspek)
    {
        $validated = $request->validate([
            'nomor' => 'required|string|max:10',
            'nama' => 'required|string|max:255',
            'bobot_aspek' => 'required|numeric|min:0|max:1',
        ]);

        $aspek->update($validated);

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Aspek berhasil diperbarui.');
    }

    public function destroyAspek(Instrumen $instrumen, Aspek $aspek)
    {
        $aspek->delete();

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Aspek berhasil dihapus.');
    }

    // --- SubAspek CRUD ---

    public function storeSubAspek(Request $request, Aspek $aspek)
    {
        $validated = $request->validate([
            'nomor' => 'required|string|max:10',
            'nama' => 'required|string|max:255',
            'bobot_sub_aspek' => 'required|numeric|min:0|max:1',
        ]);

        $validated['urutan'] = $aspek->subAspeks()->max('urutan') + 1;

        $aspek->subAspeks()->create($validated);

        return redirect()->route('instrumen.show', $aspek->instrumen)
            ->with('success', 'Sub-aspek berhasil ditambahkan.');
    }

    public function updateSubAspek(Request $request, SubAspek $subAspek)
    {
        $validated = $request->validate([
            'nomor' => 'required|string|max:10',
            'nama' => 'required|string|max:255',
            'bobot_sub_aspek' => 'required|numeric|min:0|max:1',
        ]);

        $subAspek->update($validated);

        return redirect()->route('instrumen.show', $subAspek->aspek->instrumen)
            ->with('success', 'Sub-aspek berhasil diperbarui.');
    }

    public function destroySubAspek(SubAspek $subAspek)
    {
        $instrumen = $subAspek->aspek->instrumen;
        $subAspek->delete();

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Sub-aspek berhasil dihapus.');
    }

    // --- Pernyataan CRUD ---

    public function storePernyataan(Request $request, SubAspek $subAspek)
    {
        $validated = $request->validate([
            'nomor' => 'required|string|max:10',
            'teks' => 'required|string',
            'bagian_id' => 'nullable|exists:bagian,id',
        ]);

        $validated['urutan'] = $subAspek->pernyataans()->max('urutan') + 1;

        $pernyataan = $subAspek->pernyataans()->create($validated);

        $levelSkor = [1 => 20, 2 => 40, 3 => 60, 4 => 80, 5 => 100];
        foreach ($levelSkor as $level => $skor) {
            $pernyataan->pilihans()->create([
                'level' => $level,
                'skor' => $skor,
                'keterangan' => "Level {$level}",
                'kriteria' => "Kriteria untuk level {$level}",
                'urutan' => $level,
            ]);
        }

        return redirect()->route('instrumen.show', $subAspek->aspek->instrumen)
            ->with('success', 'Pernyataan berhasil ditambahkan dengan 5 level pilihan.');
    }

    public function updatePernyataan(Request $request, Pernyataan $pernyataan)
    {
        $validated = $request->validate([
            'nomor' => 'required|string|max:10',
            'teks' => 'required|string',
        ]);

        $pernyataan->update($validated);

        return redirect()->route('instrumen.show', $pernyataan->subAspek->aspek->instrumen)
            ->with('success', 'Pernyataan berhasil diperbarui.');
    }

    public function destroyPernyataan(Pernyataan $pernyataan)
    {
        $instrumen = $pernyataan->subAspek->aspek->instrumen;
        $pernyataan->delete();

        return redirect()->route('instrumen.show', $instrumen)
            ->with('success', 'Pernyataan berhasil dihapus.');
    }
}
