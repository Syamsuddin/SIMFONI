<?php
/**
 * Filename   : evaluasiMandiri.php
 * Deskripsi  : Halaman Evaluasi Mandiri Unit Kearsipan
 * Dibuat oleh: Diskominfo HSS
 * Dibuat pada: 2025-07-31
 * Versi      : 1.0.0
 * Path       : /page/UK/evaluasiMandiri.php
 */

require_once __DIR__ . '/../../lib/config.php';

// Ambil user_id dari session atau parameter (implementasi sementara)
$tahun_id = 2;
$user_id = 6; // Default ke user yang ada, nanti bisa diambil dari session

// Validasi user_id apakah benar-benar ada di database
try {
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND status = 'aktif'");
    $stmt->execute([$user_id]);
    $userExists = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$userExists) {
        // Jika user tidak ada, ambil user pertama yang aktif
        $stmt = $conn->prepare("SELECT id FROM users WHERE status = 'aktif' LIMIT 1");
        $stmt->execute();
        $firstUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($firstUser) {
            $user_id = $firstUser['id'];
        } else {
            throw new Exception('Tidak ada user aktif yang tersedia');
        }
    }
} catch (Exception $e) {
    $errorMsg = 'Error validasi user: ' . $e->getMessage();
}

$isSuccess = false;
$errorMsg = '';

// Cek apakah ada parameter success dari redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $isSuccess = true;
}

// Handler POST untuk simpan jawaban evaluasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'save') {
        try {
            $jawaban = $_POST['jawaban'] ?? [];
            
            if (empty($jawaban)) {
                throw new Exception('Belum ada jawaban yang dipilih!');
            }
            
            $conn->beginTransaction();
            
            foreach ($jawaban as $instrumen_id => $pilihan_id) {
                if (empty($pilihan_id)) continue;
                
                $pilihan_id = intval($pilihan_id);
                $instrumen_id = intval($instrumen_id);
                
                // Ambil nilai skor dari pilihan jawaban
                $stmt = $conn->prepare("SELECT nilai FROM pilihan_jawaban WHERE id = ?");
                $stmt->execute([$pilihan_id]);
                $skor = $stmt->fetchColumn();
                
                if (!$skor) continue;
                
                // Cek apakah sudah ada jawaban sebelumnya
                $stmt = $conn->prepare("SELECT id FROM jawaban_evaluasi WHERE tahun_id = ? AND user_id = ? AND instrumen_id = ?");
                $stmt->execute([$tahun_id, $user_id, $instrumen_id]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($existing) {
                    // Update jawaban yang sudah ada
                    $stmt = $conn->prepare("
                        UPDATE jawaban_evaluasi SET 
                            skor_mandiri = ?
                        WHERE tahun_id = ? AND user_id = ? AND instrumen_id = ?
                    ");
                    $stmt->execute([$skor, $tahun_id, $user_id, $instrumen_id]);
                } else {
                    // Insert jawaban baru
                    $stmt = $conn->prepare("
                        INSERT INTO jawaban_evaluasi (tahun_id, user_id, instrumen_id, skor_mandiri) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$tahun_id, $user_id, $instrumen_id, $skor]);
                }
            }
            
            $conn->commit();
            
            // Redirect setelah berhasil simpan untuk menghindari resubmission
            header('Location: ' . $_SERVER['PHP_SELF'] . '?success=1');
            exit;
            
        } catch (Exception $e) {
            if ($conn->inTransaction()) {
                $conn->rollback();
            }
            $errorMsg = 'Error: ' . $e->getMessage();
        }
    }
}

// Ambil data instrumen untuk UK dengan tahun aktif
$instrumenList = [];
try {
    $stmt = $conn->prepare("
        SELECT i.*, 
               GROUP_CONCAT(
                   CONCAT(pj.id, '|', pj.label, '|', pj.deskripsi, '|', pj.nilai) 
                   ORDER BY pj.nilai ASC SEPARATOR '~'
               ) as pilihan_jawaban
        FROM instrumen i 
        LEFT JOIN pilihan_jawaban pj ON i.id = pj.instrumen_id
        WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
        GROUP BY i.id
        ORDER BY i.urutan ASC, i.kode ASC
    ");
    $stmt->execute([$tahun_id]);
    $instrumenList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data instrumen: ' . $e->getMessage();
}

// Ambil jawaban yang sudah ada
$jawabanTersimpan = [];
try {
    $stmt = $conn->prepare("SELECT instrumen_id, skor_mandiri FROM jawaban_evaluasi WHERE tahun_id = ? AND user_id = ?");
    $stmt->execute([$tahun_id, $user_id]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $jawabanTersimpan[$row['instrumen_id']] = $row['skor_mandiri'];
    }
} catch (Exception $e) {
    // Error tidak fatal
}

// Ambil nama tahun dan user untuk display
$namaTahun = '';
$namaUser = '';
try {
    $stmt = $conn->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahun ? $tahun['nama_tahun'] : 'Tahun Tidak Ditemukan';
    
    $stmt = $conn->prepare("SELECT nama_lengkap FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaUser = $user ? $user['nama_lengkap'] : 'User Tidak Ditemukan';
} catch (Exception $e) {
    $namaTahun = 'Error';
    $namaUser = 'Error';
}

// Group instrumen berdasarkan aspek
$grupInstrumen = [];
foreach ($instrumenList as $instrumen) {
    $aspek = $instrumen['aspek'] ?: 'Lainnya';
    $grupInstrumen[$aspek][] = $instrumen;
}
?>

<style>
/* Form styling untuk evaluasi */
.form-control, .form-select {
    border: 2px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
}

.form-control:focus, .form-select:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    outline: none !important;
}

/* Instrumen card styling */
.instrumen-card {
    border-left: 4px solid #3b82f6;
    margin-bottom: 20px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
}

.instrumen-header {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
    font-weight: 600;
    padding: 15px 20px !important;
}

.instrumen-card .card-body {
    padding: 20px !important;
}

/* Radio button styling yang lebih menarik */
.form-check-input[type=radio] {
    width: 20px;
    height: 20px;
    margin-top: 0.25em;
    border: 2px solid #d1d5db !important;
    background-color: #fff !important;
}

.form-check-input[type=radio]:checked {
    background-color: #3b82f6 !important;
    border-color: #3b82f6 !important;
}

.form-check-input[type=radio]:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

.form-check-label {
    margin-left: 8px;
    font-size: 14px;
    line-height: 1.4;
}

.form-check {
    margin-bottom: 12px;
    padding: 12px 16px;
    border-radius: 6px;
    transition: background-color 0.2s ease;
    border: 1px solid transparent;
}

.form-check:hover {
    background-color: #f1f5f9;
    border-color: #e2e8f0;
}

.form-check-input:checked + .form-check-label {
    font-weight: 500;
    color: #1e40af;
}

/* Progress indicator */
.progress-info {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
}

/* Definisi toggle */
.definisi-content {
    display: none;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 20px;
    margin: 15px 0;
    max-height: 300px;
    overflow-y: auto;
}

.definisi-content.show {
    display: block;
}

.btn-definisi {
    font-size: 12px;
    padding: 6px 12px;
}

/* Aspek section */
.aspek-section {
    margin-bottom: 40px;
}

.aspek-header {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 600;
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<main class="py-2 px-4">
    <section class="w-100" style="max-width: 1050px; margin: 0 auto;">
        <div class="bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1"><i class="material-icons align-middle text-primary">assignment</i> Evaluasi Mandiri Unit Kearsipan</h3>
                    <p class="text-muted mb-0">Tahun Evaluasi: <?= htmlspecialchars($namaTahun) ?> | Evaluator: <?= htmlspecialchars($namaUser) ?></p>
                </div>
                <div class="progress-info text-center">
                    <div class="h5 mb-1" id="progressText">0 / <?= count($instrumenList) ?> Pertanyaan</div>
                    <small>Jawaban Tersimpan</small>
                </div>
            </div>

            <?php if (empty($instrumenList)): ?>
                <div class="alert alert-warning">
                    <i class="material-icons align-middle">warning</i>
                    Belum ada instrumen evaluasi yang tersedia untuk tahun ini.
                </div>
            <?php else: ?>

            <form method="post" id="formEvaluasi">
                <input type="hidden" name="action" value="save">
                
                <?php foreach ($grupInstrumen as $namaAspek => $instrumenAspek): ?>
                <div class="aspek-section">
                    <div class="aspek-header">
                        <i class="material-icons align-middle me-2">folder</i>
                        <?= htmlspecialchars($namaAspek) ?>
                    </div>
                    
                    <?php foreach ($instrumenAspek as $instrumen): ?>
                    <div class="card instrumen-card">
                        <div class="card-header instrumen-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($instrumen['kode']) ?></strong>
                                    <?php if ($instrumen['sub_aspek']): ?>
                                        <span class="ms-2 opacity-75"><?= htmlspecialchars($instrumen['sub_aspek']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($instrumen['definisi'])): ?>
                                <button type="button" class="btn btn-light btn-definisi" onclick="toggleDefinisi(<?= $instrumen['id'] ?>)">
                                    <i class="material-icons" style="font-size: 16px;">info</i> Definisi
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3"><?= htmlspecialchars($instrumen['pernyataan']) ?></h6>
                            
                            <div class="row py-1">
                                <div class="col-12 py-0">
                                    <?php 
                                    $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
                                    $jawabanTerpilih = null;
                                    
                                    // Cari jawaban yang sudah tersimpan berdasarkan skor
                                    if (isset($jawabanTersimpan[$instrumen['id']])) {
                                        $skorTersimpan = $jawabanTersimpan[$instrumen['id']];
                                        foreach ($pilihanList as $pilihan) {
                                            $parts = explode('|', $pilihan);
                                            if (count($parts) >= 4 && intval($parts[3]) == $skorTersimpan) {
                                                $jawabanTerpilih = intval($parts[0]);
                                                break;
                                            }
                                        }
                                    }
                                    
                                    foreach ($pilihanList as $pilihan): 
                                        $parts = explode('|', $pilihan);
                                        if (count($parts) >= 4):
                                            $pilihanId = $parts[0];
                                            $label = $parts[1];
                                            $deskripsi = $parts[2];
                                            $nilai = $parts[3];
                                            $checked = ($jawabanTerpilih == $pilihanId) ? 'checked' : '';
                                    ?>
                                    <div class="form-check py-0">
                                        <input class="form-check-input jawaban-radio" type="radio" 
                                               name="jawaban[<?= $instrumen['id'] ?>]" 
                                               value="<?= $pilihanId ?>" 
                                               id="pilihan_<?= $instrumen['id'] ?>_<?= $pilihanId ?>"
                                               <?= $checked ?>
                                               data-instrumen="<?= $instrumen['id'] ?>">
                                        <label class="form-check-label" for="pilihan_<?= $instrumen['id'] ?>_<?= $pilihanId ?>">
                                            <strong><?= $label ?>.</strong> <?= htmlspecialchars($deskripsi) ?>
                                            <span class="badge bg-primary ms-2">Skor: <?= $nilai ?></span>
                                        </label>
                                    </div>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($instrumen['definisi'])): ?>
                            <div id="definisi-<?= $instrumen['id'] ?>" class="definisi-content">
                                <?= $instrumen['definisi'] ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg px-5" id="btnSimpan">
                        <i class="material-icons align-middle me-2">save</i> Simpan Evaluasi Mandiri
                    </button>
                </div>
            </form>

            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Modal Sukses -->
<div class="modal fade" id="modalSukses" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-3">
            <div class="my-3">
                <div style="display:inline-block; background:#e8f5e9; border-radius:50%; width:64px; height:64px;">
                    <span style="color:#43a047;font-size:40px;line-height:64px;display:inline-block;">&#10003;</span>
                </div>
            </div>
            <h4 class="fw-bold mt-3 mb-2">Berhasil!</h4>
            <div class="mb-3 text-muted">Evaluasi mandiri telah disimpan dengan sukses.</div>
            <div class="d-flex justify-content-center gap-2 mb-2">
                <button type="button" class="btn btn-success px-4" id="btnOkeSukses">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle definisi
function toggleDefinisi(instrumenId) {
    const definisiDiv = document.getElementById('definisi-' + instrumenId);
    definisiDiv.classList.toggle('show');
}

// Update progress counter
function updateProgress() {
    const totalPertanyaan = <?= count($instrumenList) ?>;
    const jawabanTerpilih = document.querySelectorAll('input[type="radio"]:checked').length;
    document.getElementById('progressText').textContent = jawabanTerpilih + ' / ' + totalPertanyaan + ' Pertanyaan';
}

document.addEventListener('DOMContentLoaded', function() {
    // Initial progress update
    updateProgress();
    
    // Update progress saat radio button berubah
    document.querySelectorAll('.jawaban-radio').forEach(function(radio) {
        radio.addEventListener('change', updateProgress);
    });
    
    // Form submit handler
    document.getElementById('formEvaluasi').addEventListener('submit', function(e) {
        let btnSimpan = document.getElementById('btnSimpan');
        let originalText = btnSimpan.innerHTML;
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        
        // Form akan submit secara normal
    });
    
    // Modal sukses jika berhasil
    <?php if ($isSuccess): ?>
        var modalSukses = new bootstrap.Modal(document.getElementById('modalSukses'));
        modalSukses.show();

        document.getElementById('btnOkeSukses').onclick = function() {
            modalSukses.hide();
            // Redirect ke halaman yang sama tanpa parameter success
            window.location.href = window.location.pathname;
        }
    <?php endif; ?>
    
    // Auto scroll to first unanswered question
    const firstUnanswered = document.querySelector('.instrumen-card:not(:has(.form-check-input:checked))');
    if (firstUnanswered) {
        setTimeout(() => {
            firstUnanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 500);
    }
});
</script>
