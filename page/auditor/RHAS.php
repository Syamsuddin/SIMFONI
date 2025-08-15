<?php
/**
 * SIMFONI - RHAS.php
 * 
 * Auditor module - RHAS.
 * 
 * @filename    RHAS.php
 * @description Auditor module - RHAS
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

// Cek akses auditor
$user_level = $_SESSION['level_id'] ?? 0;
if ($user_level != 5) { // 5 = auditor
    header('Location: /simfoni/page/404.php');
    exit;
}

$auditor_id = $_SESSION['user_id'] ?? 0;
$tahun_id = $_GET['tahun_id'] ?? 2;

$isSuccess = false;
$errorMsg = '';
$successMsg = '';

// Handler untuk review RHAS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'review_rhas') {
        try {
            $rhas_id = intval($_POST['rhas_id']);
            $status_review = $_POST['status_review']; // approved/rejected
            $catatan_auditor = $_POST['catatan_auditor'] ?? '';
            
            // Update status RHAS
            $stmt = $conn->prepare("
                UPDATE rhas_status SET 
                    status = 'reviewed',
                    tanggal_review = NOW(),
                    auditor_id = ?,
                    catatan_auditor = ?
                WHERE id = ?
            ");
            $stmt->execute([$auditor_id, $catatan_auditor, $rhas_id]);
            
            // Update review scores jika diperlukan
            if (isset($_POST['instrumen_reviews'])) {
                foreach ($_POST['instrumen_reviews'] as $instrumen_id => $review_data) {
                    $skor_review = intval($review_data['skor_review']);
                    $catatan_review = $review_data['catatan_review'] ?? '';
                    
                    $stmt = $conn->prepare("
                        UPDATE jawaban_evaluasi SET 
                            skor_review_mandiri = ?,
                            catatan_review_mandiri = ?
                        WHERE instrumen_id = ? AND tahun_id = ?
                    ");
                    $stmt->execute([$skor_review, $catatan_review, $instrumen_id, $tahun_id]);
                }
            }
            
            $isSuccess = true;
            $successMsg = 'Review RHAS berhasil disimpan';
            
        } catch (Exception $e) {
            $errorMsg = 'Error review RHAS: ' . $e->getMessage();
        }
    }
}

// Ambil daftar RHAS yang perlu direview
$daftarRHAS = [];
try {
    $sql = "
        SELECT 
            rs.*,
            o.nama_opd,
            u.nama_lengkap as nama_user,
            t.nama_tahun,
            COUNT(je.id) as total_jawaban,
            SUM(CASE WHEN je.skor_mandiri IS NOT NULL THEN 1 ELSE 0 END) as sudah_dijawab,
            SUM(je.skor_mandiri) as total_skor
        FROM rhas_status rs
        JOIN opd o ON rs.opd_id = o.id
        JOIN users u ON rs.user_id = u.id
        JOIN tahun t ON rs.tahun_id = t.id
        LEFT JOIN jawaban_evaluasi je ON rs.tahun_id = je.tahun_id AND rs.user_id = je.user_id
        WHERE rs.tahun_id = ? AND rs.status IN ('submitted', 'reviewed')
        GROUP BY rs.id
        ORDER BY rs.tanggal_submit DESC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tahun_id]);
    $daftarRHAS = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data RHAS: ' . $e->getMessage();
}

// Jika ada parameter rhas_id, ambil detail untuk review
$detailRHAS = null;
$hasilEvaluasi = [];
if (isset($_GET['rhas_id'])) {
    $rhas_id = intval($_GET['rhas_id']);
    
    try {
        // Ambil detail RHAS
        $stmt = $conn->prepare("
            SELECT rs.*, o.nama_opd, u.nama_lengkap, t.nama_tahun
            FROM rhas_status rs
            JOIN opd o ON rs.opd_id = o.id
            JOIN users u ON rs.user_id = u.id
            JOIN tahun t ON rs.tahun_id = t.id
            WHERE rs.id = ?
        ");
        $stmt->execute([$rhas_id]);
        $detailRHAS = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($detailRHAS) {
            // Ambil hasil evaluasi
            $sql = "
                SELECT 
                    i.id,
                    i.kode,
                    i.aspek,
                    i.sub_aspek,
                    i.pernyataan,
                    je.skor_mandiri,
                    je.skor_review_mandiri,
                    je.catatan_review_mandiri,
                    pj.label,
                    pj.deskripsi,
                    pj.nilai
                FROM instrumen i 
                LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id 
                    AND je.tahun_id = ? AND je.user_id = ?
                LEFT JOIN pilihan_jawaban pj ON je.skor_mandiri = pj.nilai 
                    AND pj.instrumen_id = i.id
                WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
                ORDER BY i.urutan ASC, i.kode ASC
            ";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([$detailRHAS['tahun_id'], $detailRHAS['user_id'], $detailRHAS['tahun_id']]);
            $hasilEvaluasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
    } catch (Exception $e) {
        $errorMsg = 'Error mengambil detail RHAS: ' . $e->getMessage();
    }
}
?>

<style>
.rhas-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.rhas-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.rhas-header {
    background: #f8fafc;
    padding: 15px 20px;
    border-bottom: 1px solid #e5e7eb;
    border-radius: 8px 8px 0 0;
}

.rhas-body {
    padding: 20px;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status-submitted { background: #dbeafe; color: #2563eb; }
.status-reviewed { background: #dcfce7; color: #16a34a; }
.status-approved { background: #d1fae5; color: #059669; }
.status-rejected { background: #fee2e2; color: #dc2626; }

.review-form {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 20px;
    margin-top: 20px;
}

.instrumen-review {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 15px;
}

.skor-original {
    background: #e0f2fe;
    color: #0277bd;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.skor-review {
    background: #f3e8ff;
    color: #7c3aed;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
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
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">
                    <i class="material-icons align-middle text-primary">fact_check</i> 
                    Review RHAS - Auditor
                </h3>
                <p class="text-muted mb-0">Review Risalah Hasil Audit Kearsipan Internal Sementara Unit Kearsipan</p>
            </div>
            
            <?php if ($detailRHAS): ?>
            <div>
                <a href="?tahun_id=<?= $tahun_id ?>" class="btn btn-outline-secondary">
                    <i class="material-icons align-middle">arrow_back</i> Kembali
                </a>
            </div>
            <?php endif; ?>
        </div>

        <?php if (!$detailRHAS): ?>
        <!-- Daftar RHAS untuk Review -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar RHAS yang Perlu Direview</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($daftarRHAS)): ?>
                        <div class="text-center py-4">
                            <i class="material-icons text-muted" style="font-size: 48px;">inbox</i>
                            <p class="text-muted mt-2">Belum ada RHAS yang perlu direview</p>
                        </div>
                        <?php else: ?>
                        
                        <?php foreach ($daftarRHAS as $rhas): ?>
                        <div class="rhas-card">
                            <div class="rhas-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($rhas['nama_opd']) ?></h6>
                                        <small class="text-muted">
                                            Evaluator: <?= htmlspecialchars($rhas['nama_user']) ?> |
                                            Tahun: <?= htmlspecialchars($rhas['nama_tahun']) ?>
                                        </small>
                                    </div>
                                    <span class="status-badge status-<?= $rhas['status'] ?>">
                                        <?= strtoupper($rhas['status']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="rhas-body">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <small class="text-muted">Total Instrumen</small>
                                        <div class="h6"><?= $rhas['total_jawaban'] ?></div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Sudah Dijawab</small>
                                        <div class="h6"><?= $rhas['sudah_dijawab'] ?></div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Total Skor</small>
                                        <div class="h6"><?= $rhas['total_skor'] ?? 0 ?></div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Tanggal Submit</small>
                                        <div class="h6"><?= date('d/m/Y', strtotime($rhas['tanggal_submit'])) ?></div>
                                    </div>
                                </div>
                                
                                <?php if ($rhas['catatan_rhas']): ?>
                                <div class="alert alert-light mb-3">
                                    <small class="text-muted">Catatan RHAS:</small><br>
                                    <?= htmlspecialchars($rhas['catatan_rhas']) ?>
                                </div>
                                <?php endif; ?>
                                
                                <div class="text-end">
                                    <a href="?rhas_id=<?= $rhas['id'] ?>&tahun_id=<?= $tahun_id ?>" 
                                       class="btn btn-primary">
                                        <i class="material-icons align-middle">visibility</i> Review RHAS
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- Detail Review RHAS -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Review RHAS - <?= htmlspecialchars($detailRHAS['nama_opd']) ?></h5>
                        <small class="text-muted">
                            Evaluator: <?= htmlspecialchars($detailRHAS['nama_lengkap']) ?> |
                            Submit: <?= date('d/m/Y H:i', strtotime($detailRHAS['tanggal_submit'])) ?>
                        </small>
                    </div>
                    <div class="card-body">
                        
                        <!-- Form Review -->
                        <form method="post" id="formReview">
                            <input type="hidden" name="action" value="review_rhas">
                            <input type="hidden" name="rhas_id" value="<?= $detailRHAS['id'] ?>">
                            
                            <!-- Catatan RHAS dari Unit -->
                            <?php if ($detailRHAS['catatan_rhas']): ?>
                            <div class="alert alert-info mb-4">
                                <h6>Catatan dari Unit Kearsipan:</h6>
                                <?= htmlspecialchars($detailRHAS['catatan_rhas']) ?>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Review per Instrumen -->
                            <h6 class="mb-3">Review Hasil Evaluasi Mandiri:</h6>
                            
                            <?php foreach ($hasilEvaluasi as $hasil): ?>
                            <div class="instrumen-review">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <?= htmlspecialchars($hasil['kode']) ?> - 
                                            <?= htmlspecialchars($hasil['aspek']) ?>
                                        </h6>
                                        <p class="mb-2"><?= htmlspecialchars($hasil['pernyataan']) ?></p>
                                        
                                        <?php if ($hasil['skor_mandiri'] !== null): ?>
                                        <div class="mb-2">
                                            <span class="skor-original">Skor Mandiri: <?= $hasil['skor_mandiri'] ?></span>
                                            <?php if ($hasil['deskripsi']): ?>
                                                <small class="text-muted ms-2"><?= htmlspecialchars($hasil['deskripsi']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label">Skor Review:</label>
                                        <select name="instrumen_reviews[<?= $hasil['id'] ?>][skor_review]" 
                                                class="form-select form-select-sm">
                                            <option value="">-</option>
                                            <?php for ($i = 0; $i <= 4; $i++): ?>
                                            <option value="<?= $i ?>" 
                                                    <?= ($hasil['skor_review_mandiri'] == $i) ? 'selected' : '' ?>>
                                                Level <?= $i ?>
                                            </option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label">Catatan Review:</label>
                                        <textarea name="instrumen_reviews[<?= $hasil['id'] ?>][catatan_review]" 
                                                  class="form-control form-control-sm" 
                                                  rows="2" 
                                                  placeholder="Berikan catatan review untuk instrumen ini..."><?= htmlspecialchars($hasil['catatan_review_mandiri'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <!-- Catatan Auditor -->
                            <div class="review-form">
                                <h6 class="mb-3">Catatan Auditor:</h6>
                                <textarea name="catatan_auditor" class="form-control mb-3" rows="4" 
                                          placeholder="Berikan catatan keseluruhan untuk RHAS ini..."><?= htmlspecialchars($detailRHAS['catatan_auditor'] ?? '') ?></textarea>
                                
                                <div class="text-center">
                                    <button type="submit" name="status_review" value="reviewed" 
                                            class="btn btn-success btn-lg px-5">
                                        <i class="material-icons align-middle me-2">check_circle</i>
                                        Selesai Review RHAS
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </section>
</main>

<script>
// Validation sebelum submit
document.getElementById('formReview')?.addEventListener('submit', function(e) {
    const catatanAuditor = document.querySelector('textarea[name="catatan_auditor"]').value.trim();
    
    if (!catatanAuditor) {
        e.preventDefault();
        alert('Catatan auditor wajib diisi sebelum menyelesaikan review!');
        return false;
    }
    
    // Konfirmasi sebelum submit
    if (!confirm('Apakah Anda yakin ingin menyelesaikan review RHAS ini?')) {
        e.preventDefault();
        return false;
    }
});

// Auto-expand textarea
document.querySelectorAll('textarea').forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
});
</script>
