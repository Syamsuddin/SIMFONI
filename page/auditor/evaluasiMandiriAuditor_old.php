<?php
/**
 * SIMFONI - evaluasiMandiriAuditor.php
 * 
 * Auditor module - Form review hasil evaluasi mandiri Unit Kearsipan
 * 
 * @filename    evaluasiMandiriAuditor.php
 * @description Auditor module - evaluasiMandiri form (Auditor Implementation)
 * @author      Syams
 * @created     August 16, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari evaluasiMandiri.php
// Variables yang tersedia: $pdo, $auth, $userContext

require_once __DIR__ . '/../../lib/system_context.php';

// Gunakan $pdo yang sudah tersedia dari router
$conn = $pdo;

// Initialize variables to prevent undefined variable warnings
$tahun_id = $_GET['tahun_id'] ?? $_SESSION['tahun_id'] ?? 2;
$opd_id = $_GET['opd_id'] ?? null;
$isSuccess = false;
$errorMsg = '';
$successMsg = '';
$user_id = $_SESSION['user_id'];

// AJAX Handler untuk review auditor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Handler untuk save review auditor
    if ($action === 'save_review') {
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            $instrumen_id = intval($_POST['instrumen_id'] ?? 0);
            $opd_id = intval($_POST['opd_id'] ?? 0);
            $skor_review = $_POST['skor_review'] ?? null;
            $catatan_review = $_POST['catatan_review'] ?? '';
            
            if (!$instrumen_id || !$opd_id) {
                throw new Exception('Parameter instrumen_id atau opd_id tidak valid');
            }
            
            // Cari jawaban evaluasi mandiri yang akan direview
            $stmt = $conn->prepare("
                SELECT je.*, u.nama_lengkap as evaluator_name
                FROM jawaban_evaluasi je
                JOIN users u ON je.user_id = u.id
                JOIN user_opd_assignments uoa ON u.id = uoa.user_id
                WHERE je.instrumen_id = ? 
                AND je.tahun_id = ?
                AND uoa.opd_id = ?
                AND uoa.role_in_opd = 'penanggungjawab_uk'
                LIMIT 1
            ");
            $stmt->execute([$instrumen_id, $tahun_id, $opd_id]);
            $jawaban = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$jawaban) {
                throw new Exception('Jawaban evaluasi mandiri tidak ditemukan');
            }
            
            // Update jawaban dengan review auditor
            $stmt = $conn->prepare("
                UPDATE jawaban_evaluasi 
                SET skor_review_mandiri = ?, 
                    catatan_review_mandiri = ?,
                    reviewed_by = ?,
                    reviewed_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$skor_review, $catatan_review, $user_id, $jawaban['id']]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Review berhasil disimpan',
                'data' => [
                    'instrumen_id' => $instrumen_id,
                    'skor_review' => $skor_review,
                    'catatan_review' => $catatan_review
                ]
            ]);
            exit;
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
            exit;
        }
    }
}

// Get available OPDs untuk auditor
$opdList = [];
try {
    $stmt = $conn->prepare("
        SELECT DISTINCT o.id, o.nama_opd, o.singkatan 
        FROM opd o
        JOIN user_opd_assignments uoa ON o.id = uoa.opd_id
        WHERE uoa.tahun_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'
        ORDER BY o.nama_opd
    ");
    $stmt->execute([$tahun_id]);
    $opdList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $errorMsg = 'Error mengambil daftar OPD: ' . $e->getMessage();
}

// Jika belum ada OPD yang dipilih, ambil OPD pertama
if (!$opd_id && !empty($opdList)) {
    $opd_id = $opdList[0]['id'];
}

// Get OPD information
$namaOPD = '';
if ($opd_id) {
    try {
        $stmt = $conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
        $stmt->execute([$opd_id]);
        $opdData = $stmt->fetch(PDO::FETCH_ASSOC);
        $namaOPD = $opdData ? $opdData['nama_opd'] : 'OPD Tidak Ditemukan';
    } catch (Exception $e) {
        $namaOPD = 'Error';
    }
}

// Get tahun information
$namaTahun = '';
try {
    $stmt = $conn->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahunData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahunData ? $tahunData['nama_tahun'] : 'Tahun Tidak Ditemukan';
} catch (Exception $e) {
    $namaTahun = 'Error';
}

// Get instrumen list
$instrumenList = [];
try {
    $stmt = $conn->prepare("
        SELECT i.*, 
               je.skor_mandiri,
               je.skor_review_mandiri,
               je.catatan_review_mandiri,
               je.reviewed_by,
               je.reviewed_at,
               u_evaluator.nama_lengkap as evaluator_name,
               u_reviewer.nama_lengkap as reviewer_name,
               pj_mandiri.label as label_mandiri,
               pj_mandiri.deskripsi as deskripsi_mandiri,
               pj_review.label as label_review,
               pj_review.deskripsi as deskripsi_review
        FROM instrumen i
        LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id 
            AND je.tahun_id = ?
            AND je.user_id IN (
                SELECT uoa.user_id 
                FROM user_opd_assignments uoa 
                WHERE uoa.opd_id = ? 
                AND uoa.tahun_id = ?
                AND uoa.role_in_opd = 'penanggungjawab_uk'
            )
        LEFT JOIN users u_evaluator ON je.user_id = u_evaluator.id
        LEFT JOIN users u_reviewer ON je.reviewed_by = u_reviewer.id
        LEFT JOIN pilihan_jawaban pj_mandiri ON pj_mandiri.instrumen_id = i.id 
            AND pj_mandiri.nilai = je.skor_mandiri
        LEFT JOIN pilihan_jawaban pj_review ON pj_review.instrumen_id = i.id 
            AND pj_review.nilai = je.skor_review_mandiri
        WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
        ORDER BY i.urutan ASC, i.kode ASC
    ");
    $stmt->execute([$tahun_id, $opd_id, $tahun_id, $tahun_id]);
    $instrumenList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data instrumen: ' . $e->getMessage();
}

// Group instrumen berdasarkan aspek
$grupInstrumen = [];
foreach ($instrumenList as $instrumen) {
    $aspek = $instrumen['aspek'] ?: 'Lainnya';
    $grupInstrumen[$aspek][] = $instrumen;
}

// Hitung statistik
$totalInstrumen = count($instrumenList);
$sudahDijawab = 0;
$sudahDireview = 0;
$totalSkorMandiri = 0;
$totalSkorReview = 0;

foreach ($instrumenList as $instrumen) {
    if ($instrumen['skor_mandiri'] !== null) {
        $sudahDijawab++;
        $totalSkorMandiri += intval($instrumen['skor_mandiri']);
    }
    if ($instrumen['skor_review_mandiri'] !== null) {
        $sudahDireview++;
        $totalSkorReview += intval($instrumen['skor_review_mandiri']);
    }
}

$persentaseKelengkapan = $totalInstrumen > 0 ? ($sudahDijawab / $totalInstrumen) * 100 : 0;
$persentaseReview = $totalInstrumen > 0 ? ($sudahDireview / $totalInstrumen) * 100 : 0;
?>

<style>
/* Auditor specific styling */
.auditor-header {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.review-panel {
    background: #fef3c7;
    border: 2px solid #f59e0b;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
}

.review-actions {
    background: #f0f9ff;
    border: 2px solid #0ea5e9;
    border-radius: 8px;
    padding: 15px;
    margin-top: 10px;
}

.original-answer {
    background: #f1f5f9;
    border-left: 4px solid #64748b;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 0 6px 6px 0;
}

.review-status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.review-status.pending {
    background: #fef3c7;
    color: #92400e;
}

.review-status.reviewed {
    background: #dcfce7;
    color: #166534;
}

.instrumen-card {
    border-left: 4px solid #8b5cf6;
    margin-bottom: 25px;
    background: #f8fafc;
}

.instrumen-header {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    font-weight: 600;
    padding: 15px 20px !important;
}

.form-control, .form-select {
    border: 2px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
}

.form-control:focus, .form-select:focus {
    border-color: #8b5cf6 !important;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1) !important;
    outline: none !important;
}

.form-check-input[type=radio] {
    width: 20px;
    height: 20px;
    margin-top: 0.25em;
    border: 2px solid #d1d5db !important;
    background-color: #fff !important;
}

.form-check-input[type=radio]:checked {
    background-color: #8b5cf6 !important;
    border-color: #8b5cf6 !important;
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

.btn-review {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    border: none;
    color: white;
    font-weight: 600;
}

.btn-review:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
    color: white;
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
    margin-left: auto;
    flex-shrink: 0;
}

.aspek-section {
    margin-bottom: 40px;
}

.aspek-header {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($isSuccess): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($successMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<main class="py-4 px-4">
    <section class="w-100" style="max-width: 1200px; margin: 0 auto;">
        
        <!-- Header Auditor -->
        <div class="auditor-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-2">
                        <i class="material-icons align-middle me-2">gavel</i>
                        Review Evaluasi Mandiri Unit Kearsipan
                    </h3>
                    <p class="mb-0">
                        <strong>Auditor:</strong> <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Unknown User') ?><br>
                        <strong>Tahun:</strong> <?= htmlspecialchars($namaTahun) ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group">
                        <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="material-icons align-middle me-1">business</i>
                            <?= $namaOPD ? htmlspecialchars($namaOPD) : 'Pilih OPD' ?>
                        </button>
                        <ul class="dropdown-menu">
                            <?php foreach ($opdList as $opd): ?>
                            <li>
                                <a class="dropdown-item <?= $opd['id'] == $opd_id ? 'active' : '' ?>" 
                                   href="?tahun_id=<?= $tahun_id ?>&opd_id=<?= $opd['id'] ?>">
                                    <?= htmlspecialchars($opd['nama_opd']) ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Review -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h4 class="mb-1"><?= $totalInstrumen ?></h4>
                        <small>Total Instrumen</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h4 class="mb-1"><?= $sudahDijawab ?></h4>
                        <small>Sudah Dijawab UK</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h4 class="mb-1"><?= $sudahDireview ?></h4>
                        <small>Sudah Direview</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h4 class="mb-1"><?= number_format($persentaseReview, 1) ?>%</h4>
                        <small>Progress Review</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Bars -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Progress Evaluasi Mandiri UK</h6>
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: <?= number_format($persentaseKelengkapan, 1) ?>%"></div>
                        </div>
                        <small class="text-muted"><?= number_format($persentaseKelengkapan, 1) ?>% (<?= $sudahDijawab ?>/<?= $totalInstrumen ?>)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Progress Review Auditor</h6>
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: <?= number_format($persentaseReview, 1) ?>%"></div>
                        </div>
                        <small class="text-muted"><?= number_format($persentaseReview, 1) ?>% (<?= $sudahDireview ?>/<?= $totalInstrumen ?>)</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Review -->
        <?php if ($opd_id && !empty($instrumenList)): ?>
        <div class="review-container">
            <?php 
            $nomorInstrumen = 1;
            foreach ($grupInstrumen as $namaAspek => $instrumenAspek): 
            ?>
            <div class="aspek-section">
                <div class="aspek-header">
                    <i class="material-icons align-middle me-2">folder</i>
                    <?= htmlspecialchars($namaAspek) ?>
                </div>
                
                <?php foreach ($instrumenAspek as $instrumen): ?>
                <div class="card instrumen-card">
                    <div class="card-header instrumen-header">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="flex-grow-1">
                                <span class="badge bg-warning me-2"><?= $nomorInstrumen ?></span>
                                <strong><?= htmlspecialchars($instrumen['kode']) ?></strong>
                                <?php if ($instrumen['sub_aspek']): ?>
                                    <span class="ms-2 opacity-75"><?= htmlspecialchars($instrumen['sub_aspek']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex align-items-center">
                                <?php if ($instrumen['skor_review_mandiri'] !== null): ?>
                                    <span class="review-status reviewed me-2">Sudah Direview</span>
                                <?php elseif ($instrumen['skor_mandiri'] !== null): ?>
                                    <span class="review-status pending me-2">Menunggu Review</span>
                                <?php endif; ?>
                                
                                <?php if (!empty($instrumen['definisi'])): ?>
                                <button type="button" class="btn btn-light btn-definisi" onclick="toggleDefinisi(<?= $instrumen['id'] ?>)">
                                    <i class="material-icons" style="font-size: 16px;">info</i> Definisi
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h6 class="mb-3"><?= htmlspecialchars($instrumen['pernyataan']) ?></h6>
                        
                        <?php if (!empty($instrumen['definisi'])): ?>
                        <div id="definisi-<?= $instrumen['id'] ?>" class="definisi-content">
                            <?= $instrumen['definisi'] ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($instrumen['skor_mandiri'] !== null): ?>
                        <!-- Jawaban Original dari UK -->
                        <div class="original-answer">
                            <h6 class="text-muted mb-2">
                                <i class="material-icons align-middle me-1" style="font-size: 18px;">assignment</i>
                                Jawaban Unit Kearsipan:
                            </h6>
                            <div class="d-flex align-items-start">
                                <span class="badge bg-primary me-2">Skor: <?= $instrumen['skor_mandiri'] ?></span>
                                <div>
                                    <strong><?= htmlspecialchars($instrumen['label_mandiri'] ?? '') ?>.</strong>
                                    <?= htmlspecialchars($instrumen['deskripsi_mandiri'] ?? '') ?>
                                </div>
                            </div>
                            <?php if ($instrumen['evaluator_name']): ?>
                            <small class="text-muted d-block mt-2">
                                Dijawab oleh: <?= htmlspecialchars($instrumen['evaluator_name']) ?>
                            </small>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Panel Review Auditor -->
                        <div class="review-actions">
                            <h6 class="text-primary mb-3">
                                <i class="material-icons align-middle me-1" style="font-size: 18px;">rate_review</i>
                                Review Auditor:
                            </h6>
                            
                            <form class="review-form" data-instrumen="<?= $instrumen['id'] ?>" data-opd="<?= $opd_id ?>">
                                <!-- Pilihan Review -->
                                <div class="mb-3">
                                    <label class="form-label">Pilihan Review:</label>
                                    <?php 
                                    // Ambil pilihan jawaban untuk instrumen ini
                                    $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
                                    foreach ($pilihanList as $pilihan): 
                                        $parts = explode('|', $pilihan);
                                        if (count($parts) >= 4):
                                            $pilihanId = $parts[0];
                                            $label = $parts[1];
                                            $deskripsi = $parts[2];
                                            $nilai = $parts[3];
                                            $checked = ($instrumen['skor_review_mandiri'] == $nilai) ? 'checked' : '';
                                    ?>
                                    <div class="form-check">
                                        <input class="form-check-input review-radio" type="radio" 
                                               name="review_<?= $instrumen['id'] ?>" 
                                               value="<?= $nilai ?>" 
                                               id="review_<?= $instrumen['id'] ?>_<?= $pilihanId ?>"
                                               <?= $checked ?>>
                                        <label class="form-check-label" for="review_<?= $instrumen['id'] ?>_<?= $pilihanId ?>">
                                            <strong><?= $label ?>.</strong> <?= htmlspecialchars($deskripsi) ?>
                                            <span class="badge bg-<?= ($nilai == $instrumen['skor_mandiri']) ? 'success' : 'secondary' ?> ms-2">
                                                Skor: <?= $nilai ?>
                                            </span>
                                            <?php if ($nilai == $instrumen['skor_mandiri']): ?>
                                                <span class="badge bg-info ms-1">Sama dengan UK</span>
                                            <?php endif; ?>
                                        </label>
                                    </div>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                                
                                <!-- Catatan Review -->
                                <div class="mb-3">
                                    <label class="form-label">Catatan Review:</label>
                                    <textarea class="form-control review-catatan" 
                                              rows="3" 
                                              placeholder="Berikan catatan atau komentar untuk jawaban ini..."><?= htmlspecialchars($instrumen['catatan_review_mandiri'] ?? '') ?></textarea>
                                </div>
                                
                                <!-- Tombol Simpan -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <button type="button" class="btn btn-review save-review-btn">
                                        <i class="material-icons align-middle me-1" style="font-size: 18px;">save</i>
                                        Simpan Review
                                    </button>
                                    <?php if ($instrumen['reviewed_at']): ?>
                                    <small class="text-muted">
                                        Direview: <?= date('d/m/Y H:i', strtotime($instrumen['reviewed_at'])) ?>
                                        <?php if ($instrumen['reviewer_name']): ?>
                                            oleh <?= htmlspecialchars($instrumen['reviewer_name']) ?>
                                        <?php endif; ?>
                                    </small>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                        
                        <?php else: ?>
                        <!-- Belum Ada Jawaban dari UK -->
                        <div class="alert alert-warning">
                            <i class="material-icons align-middle me-2">warning</i>
                            Unit Kearsipan belum memberikan jawaban untuk instrumen ini.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php 
                $nomorInstrumen++;
                endforeach; 
                ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php elseif (!$opd_id): ?>
        <!-- Belum Pilih OPD -->
        <div class="alert alert-info text-center">
            <h5><i class="material-icons align-middle me-2">info</i>Pilih OPD untuk Mulai Review</h5>
            <p class="mb-0">Pilih OPD dari dropdown di atas untuk melihat dan mereview hasil evaluasi mandiri Unit Kearsipan.</p>
        </div>
        
        <?php else: ?>
        <!-- Tidak Ada Data -->
        <div class="alert alert-warning text-center">
            <h5><i class="material-icons align-middle me-2">warning</i>Tidak Ada Data Evaluasi</h5>
            <p class="mb-0">Belum ada data evaluasi mandiri untuk OPD yang dipilih pada tahun <?= htmlspecialchars($namaTahun) ?>.</p>
        </div>
        <?php endif; ?>

        <!-- Tombol Aksi -->
        <?php if ($opd_id && !empty($instrumenList) && $sudahDijawab > 0): ?>
        <div class="mt-4 pt-4 border-top text-center">
            <div class="btn-group">
                <a href="/simfoni/page/laporan/RHAS.php?tahun_id=<?= $tahun_id ?>&opd_id=<?= $opd_id ?>" class="btn btn-primary">
                    <i class="material-icons align-middle me-1">description</i>
                    Lihat RHAS
                </a>
                <button type="button" class="btn btn-success" onclick="exportProgress()">
                    <i class="material-icons align-middle me-1">download</i>
                    Export Progress
                </button>
            </div>
        </div>
        <?php endif; ?>
        
    </section>
</main>

<script>
// Toggle definisi
function toggleDefinisi(instrumenId) {
    const definisiElement = document.getElementById('definisi-' + instrumenId);
    if (definisiElement) {
        definisiElement.classList.toggle('show');
    }
}

// Auto-save review
let reviewSaveTimer = {};

document.addEventListener('DOMContentLoaded', function() {
    // Event listener untuk save review
    document.querySelectorAll('.save-review-btn').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.review-form');
            const instrumenId = form.dataset.instrumen;
            const opdId = form.dataset.opd;
            
            const skorReview = form.querySelector('input[name="review_' + instrumenId + '"]:checked')?.value;
            const catatanReview = form.querySelector('.review-catatan').value;
            
            if (!skorReview) {
                alert('Pilih skor review terlebih dahulu');
                return;
            }
            
            // Disable button
            this.disabled = true;
            this.innerHTML = '<i class="material-icons align-middle me-1" style="font-size: 18px;">hourglass_empty</i>Menyimpan...';
            
            // Send AJAX request
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'save_review',
                    instrumen_id: instrumenId,
                    opd_id: opdId,
                    skor_review: skorReview,
                    catatan_review: catatanReview
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update status
                    const statusElement = form.closest('.instrumen-card').querySelector('.review-status');
                    if (statusElement) {
                        statusElement.textContent = 'Sudah Direview';
                        statusElement.className = 'review-status reviewed me-2';
                    }
                    
                    // Show success message
                    showToast('Review berhasil disimpan', 'success');
                    
                    // Update progress
                    updateProgressStats();
                } else {
                    throw new Error(data.message || 'Gagal menyimpan review');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error: ' + error.message, 'error');
            })
            .finally(() => {
                // Re-enable button
                this.disabled = false;
                this.innerHTML = '<i class="material-icons align-middle me-1" style="font-size: 18px;">save</i>Simpan Review';
            });
        });
    });
    
    // Auto-save on input change with debounce
    document.querySelectorAll('.review-catatan').forEach(textarea => {
        textarea.addEventListener('input', function() {
            const form = this.closest('.review-form');
            const instrumenId = form.dataset.instrumen;
            
            clearTimeout(reviewSaveTimer[instrumenId]);
            reviewSaveTimer[instrumenId] = setTimeout(() => {
                const saveBtn = form.querySelector('.save-review-btn');
                if (saveBtn && !saveBtn.disabled) {
                    // Auto-save hanya jika ada skor yang dipilih
                    const skorReview = form.querySelector('input[name="review_' + instrumenId + '"]:checked')?.value;
                    if (skorReview) {
                        saveBtn.click();
                    }
                }
            }, 2000);
        });
    });
});

// Toast notification function
function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, 5000);
}

// Update progress statistics
function updateProgressStats() {
    // Reload page to update stats
    setTimeout(() => {
        window.location.reload();
    }, 1000);
}

// Export progress function
function exportProgress() {
    const currentUrl = new URL(window.location.href);
    const exportUrl = '/simfoni/page/laporan/export_review_progress.php?' + 
                     'tahun_id=' + <?= $tahun_id ?> + 
                     '&opd_id=' + <?= $opd_id ?>;
    
    window.open(exportUrl, '_blank');
}
</script>
