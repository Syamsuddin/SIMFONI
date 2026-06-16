<?php

use App\Http\Controllers\BuktiDukungController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataUmumController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\InstrumenController;
use App\Http\Controllers\OpdController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PeriodeTransitionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('opd', OpdController::class);

    Route::post('opd/{opd}/unit', [UnitController::class, 'store'])->name('unit.store');
    Route::put('opd/{opd}/unit/{unit}', [UnitController::class, 'update'])->name('unit.update');
    Route::delete('opd/{opd}/unit/{unit}', [UnitController::class, 'destroy'])->name('unit.destroy');

    Route::get('periode/{periode}/data-umum/{opd}', [DataUmumController::class, 'edit'])->name('data-umum.edit');
    Route::put('periode/{periode}/data-umum/{opd}', [DataUmumController::class, 'update'])->name('data-umum.update');

    // Evaluasi (otorisasi di controller)
    Route::get('evaluasi/periode/{periode}', [EvaluasiController::class, 'index'])->name('evaluasi.index');
    Route::get('evaluasi/{evaluasi}', [EvaluasiController::class, 'show'])->name('evaluasi.show');
    Route::post('evaluasi/{evaluasi}/jawaban', [EvaluasiController::class, 'saveJawaban'])->name('evaluasi.save-jawaban');
    Route::post('evaluasi/{evaluasi}/selesai', [EvaluasiController::class, 'selesai'])->name('evaluasi.selesai');

    // Penilaian (otorisasi di controller)
    Route::get('penilaian/periode/{periode}', [App\Http\Controllers\PenilaianController::class, 'index'])->name('penilaian.index');
    Route::get('penilaian/{evaluasi}', [App\Http\Controllers\PenilaianController::class, 'show'])->name('penilaian.show');
    Route::post('penilaian/{evaluasi}/nilai', [App\Http\Controllers\PenilaianController::class, 'saveNilai'])->name('penilaian.save-nilai');
    Route::post('penilaian/{evaluasi}/selesai', [App\Http\Controllers\PenilaianController::class, 'selesai'])->name('penilaian.selesai');

    // Nilai / Skor
    Route::get('score/{evaluasi}', [App\Http\Controllers\ScoreController::class, 'show'])->name('score.show');

    // PDF
    Route::get('pdf/rhas-sementara/{evaluasi}', [App\Http\Controllers\PdfController::class, 'rhasSementara'])->name('pdf.rhas-sementara');
    Route::get('pdf/rhas-final/{evaluasi}', [App\Http\Controllers\PdfController::class, 'rhasFinal'])->name('pdf.rhas-final');
    Route::get('pdf/rekapitulasi/{evaluasi}', [App\Http\Controllers\PdfController::class, 'rekapitulasi'])->name('pdf.rekapitulasi');
    Route::get('pdf/uraian/{evaluasi}', [App\Http\Controllers\PdfController::class, 'uraian'])->name('pdf.uraian');

    // Bukti Dukung
    Route::post('jawaban/{jawaban}/bukti', [BuktiDukungController::class, 'store'])->name('bukti.store');
    Route::get('bukti/{bukti}/download', [BuktiDukungController::class, 'download'])->name('bukti.download');
    Route::delete('bukti/{bukti}', [BuktiDukungController::class, 'destroy'])->name('bukti.destroy');

    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('periode', PeriodeController::class);

        Route::post('periode/{periode}/advance', [PeriodeTransitionController::class, 'advance'])->name('periode.advance');

        Route::get('periode/{periode}/penugasan/create', [PenugasanController::class, 'create'])->name('penugasan.create');
        Route::post('periode/{periode}/penugasan', [PenugasanController::class, 'store'])->name('penugasan.store');
        Route::delete('periode/{periode}/penugasan/{penugasan}', [PenugasanController::class, 'destroy'])->name('penugasan.destroy');

        Route::resource('instrumen', InstrumenController::class)->parameters(['instrumen' => 'instrumen']);
        Route::post('instrumen/{instrumen}/aspek', [InstrumenController::class, 'storeAspek'])->name('aspek.store');
        Route::put('instrumen/{instrumen}/aspek/{aspek}', [InstrumenController::class, 'updateAspek'])->name('aspek.update');
        Route::delete('instrumen/{instrumen}/aspek/{aspek}', [InstrumenController::class, 'destroyAspek'])->name('aspek.destroy');
        Route::post('aspek/{aspek}/sub-aspek', [InstrumenController::class, 'storeSubAspek'])->name('sub-aspek.store');
        Route::put('sub-aspek/{subAspek}', [InstrumenController::class, 'updateSubAspek'])->name('sub-aspek.update');
        Route::delete('sub-aspek/{subAspek}', [InstrumenController::class, 'destroySubAspek'])->name('sub-aspek.destroy');
        Route::post('sub-aspek/{subAspek}/pernyataan', [InstrumenController::class, 'storePernyataan'])->name('pernyataan.store');
        Route::put('pernyataan/{pernyataan}', [InstrumenController::class, 'updatePernyataan'])->name('pernyataan.update');
        Route::delete('pernyataan/{pernyataan}', [InstrumenController::class, 'destroyPernyataan'])->name('pernyataan.destroy');
    });
});

require __DIR__ . '/auth.php';
