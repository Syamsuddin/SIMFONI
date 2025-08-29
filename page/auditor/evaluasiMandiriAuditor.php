<?php
/**
 * SIMFONI - evaluasiMandiriAuditor.php
 * 
 * Interface untuk Auditor - Review dan edit hasil evaluasi mandiri Unit Kearsipan
 * Berdasarkan struktur evaluasiMandiri_backup.php dengan adaptasi untuk role auditor
 * 
 * @filename    evaluasiMandiriAuditor.php
 * @description Interface Auditor untuk review evaluasi mandiri UK dengan OPD selection
 * @author      Syams
 * @created     August 16, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Start output buffering to prevent headers already sent errors
ob_start();

// File ini di-include dari evaluasiMandiri.php yang sudah handle authentication
// Variabel yang tersedia: $pdo, $userContext, $userLevelId

// AJAX Handler untuk review auditor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Handler untuk AJAX requests yang membutuhkan JSON response
    if (in_array($action, ['save_review', 'get_opd_data', 'load_uk_answers'])) {
        // Suppress error output untuk mencegah korupsi JSON
        error_reporting(0);
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
        
        // Clear any previous output and buffers
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        // Start fresh output buffering
        ob_start();
        
        // Set JSON headers early
        header('Content-Type: application/json; charset=utf-8');
        
        // Pastikan koneksi database ada
        if (!$pdo) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Koneksi database tidak tersedia']);
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            exit;
        }
        
        if ($action === 'save_review') {
            try {
                $instrumen_id = intval($_POST['instrumen_id']);
                $unit_kearsipan_id = intval($_POST['opd_id']); // Frontend masih kirim opd_id
                $review_score = $_POST['review_score'] ? intval($_POST['review_score']) : null;
                $review_comment = trim($_POST['review_comment'] ?? '');
                $user_id = $userContext['user_id'];
                
                // Validasi input
                if (!$instrumen_id || !$unit_kearsipan_id) {
                    throw new Exception('Parameter instrumen_id atau unit_kearsipan_id tidak valid');
                }
                
                // Get current system context untuk tahun aktif
                $stmt = $pdo->prepare("
                    SELECT t.id as tahun_id, t.nama_tahun
                    FROM tahun t
                    WHERE t.aktif = 1
                    ORDER BY t.id DESC
                    LIMIT 1
                ");
                $stmt->execute();
                $systemContext = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$systemContext) {
                    throw new Exception('Tidak ada tahun aktif ditemukan');
                }
                
                $tahun_id = $systemContext['tahun_id'];
                
                // Cari jawaban UK yang akan direview
                $stmt = $pdo->prepare("
                    SELECT je.*, u.nama_lengkap as uk_nama, u.id as uk_user_id
                    FROM jawaban_evaluasi je
                    JOIN users u ON je.user_id = u.id
                    WHERE je.instrumen_id = ? AND je.tahun_id = ? AND u.unit_kearsipan_id = ?
                    LIMIT 1
                ");
                $stmt->execute([$instrumen_id, $tahun_id, $unit_kearsipan_id]);
                $jawabanUK = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$jawabanUK) {
                    // Jika belum ada jawaban UK, buat record baru dengan skor_mandiri NULL
                    // Cari user UK untuk OPD ini
                    $stmt = $pdo->prepare("
                        SELECT u.id, u.nama_lengkap 
                        FROM users u
                        WHERE u.unit_kearsipan_id = ? AND u.level_id = 3
                        LIMIT 1
                    ");
                    $stmt->execute([$unit_kearsipan_id]);
                    $ukUser = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$ukUser) {
                        throw new Exception('Tidak ditemukan user UK untuk OPD ini');
                    }
                    
                    $uk_user_id = $ukUser['id'];
                } else {
                    $uk_user_id = $jawabanUK['uk_user_id'];
                }
                
                // Update atau insert review auditor
                $stmt = $pdo->prepare("
                    INSERT INTO jawaban_evaluasi (
                        instrumen_id, tahun_id, user_id, unit_kearsipan_id,
                        skor_review, catatan_review_mandiri, 
                        updated_by, updated_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                    ON DUPLICATE KEY UPDATE
                        skor_review = VALUES(skor_review),
                        catatan_review_mandiri = VALUES(catatan_review_mandiri),
                        updated_by = VALUES(updated_by),
                        updated_at = NOW()
                ");
                
                $stmt->execute([
                    $instrumen_id, $tahun_id, $uk_user_id, $uk_user_id,
                    $review_score, $review_comment,
                    $user_id
                ]);
                
                // Ensure clean JSON output
                ob_clean();
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Review berhasil disimpan',
                    'data' => [
                        'instrumen_id' => $instrumen_id,
                        'unit_kearsipan_id' => $unit_kearsipan_id,
                        'review_score' => $review_score,
                        'review_comment' => $review_comment
                    ]
                ]);
                
            } catch (Exception $e) {
                ob_clean();
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
        }
        elseif ($action === 'get_opd_data') {
            try {
                $unit_kearsipan_id = intval($_POST['opd_id']); // Frontend masih kirim opd_id
                
                if (!$unit_kearsipan_id) {
                    throw new Exception('Parameter unit_kearsipan_id tidak valid');
                }
                
                // Get current tahun aktif
                $stmt = $pdo->prepare("SELECT id FROM tahun WHERE aktif = 1 ORDER BY id DESC LIMIT 1");
                $stmt->execute();
                $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
                $tahun_id = $tahun['id'];
                
                // Get statistik evaluasi untuk OPD ini
                $stmt = $pdo->prepare("
                    SELECT 
                        COUNT(DISTINCT je.instrumen_id) as total_answered,
                        COUNT(DISTINCT CASE WHEN je.skor_review IS NOT NULL THEN je.instrumen_id END) as total_reviewed,
                        COUNT(DISTINCT i.id) as total_instrumen
                    FROM instrumen i
                    LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id 
                        AND je.tahun_id = ? 
                        AND je.user_id IN (
                            SELECT u.id FROM users u WHERE u.unit_kearsipan_id = (
                                SELECT uk.id FROM unit_kearsipan uk WHERE uk.id = ?
                            )
                        )
                    WHERE i.aktif = 1
                ");
                $stmt->execute([$tahun_id, $unit_kearsipan_id]);
                $stats = $stmt->fetch(PDO::FETCH_ASSOC);
                
                ob_clean();
                
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'total_instrumen' => intval($stats['total_instrumen']),
                        'total_answered' => intval($stats['total_answered']),
                        'total_reviewed' => intval($stats['total_reviewed']),
                        'review_percentage' => $stats['total_instrumen'] > 0 
                            ? round(($stats['total_reviewed'] / $stats['total_instrumen']) * 100, 1) 
                            : 0
                    ]
                ]);
                
            } catch (Exception $e) {
                ob_clean();
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
        }
        elseif ($action === 'load_uk_answers') {
            try {
                $unit_kearsipan_id = intval($_POST['opd_id']); // Frontend masih kirim opd_id
                
                if (!$unit_kearsipan_id) {
                    throw new Exception('Parameter unit_kearsipan_id tidak valid');
                }
                
                // Get current tahun aktif
                $stmt = $pdo->prepare("SELECT id FROM tahun WHERE aktif = 1 ORDER BY id DESC LIMIT 1");
                $stmt->execute();
                $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
                $tahun_id = $tahun['id'];
                
                // Load UK answers and auditor reviews untuk OPD ini
                $stmt = $pdo->prepare("
                    SELECT 
                        je.instrumen_id,
                        je.skor_mandiri,
                        je.skor_review,
                        je.catatan_review_mandiri,
                        je.created_at,
                        je.updated_at,
                        je.updated_at as reviewed_at,
                        u.nama_lengkap as uk_nama,
                        auditor.nama_lengkap as auditor_nama,
                        i.kode as instrumen_kode,
                        pj.jawaban as pilihan_jawaban_text
                    FROM jawaban_evaluasi je
                    JOIN users u ON je.user_id = u.id
                    JOIN instrumen i ON je.instrumen_id = i.id
                    LEFT JOIN users auditor ON je.updated_by = auditor.id
                    LEFT JOIN pilihan_jawaban pj ON je.skor_mandiri = pj.skor AND je.instrumen_id = pj.instrumen_id
                    WHERE je.tahun_id = ? AND je.user_id IN (
                        SELECT u.id FROM users u WHERE u.unit_kearsipan_id = ?
                    )
                    ORDER BY i.urutan, i.id
                ");
                $stmt->execute([$tahun_id, $unit_kearsipan_id]);
                $answers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Organize by instrumen_id
                $result = [];
                foreach ($answers as $answer) {
                    $result[$answer['instrumen_id']] = [
                        'uk_score' => $answer['skor_mandiri'],
                        'uk_answer_text' => $answer['pilihan_jawaban_text'],
                        'review_score' => $answer['skor_review'],
                        'review_comment' => $answer['catatan_review_mandiri'],
                        'uk_nama' => $answer['uk_nama'],
                        'auditor_nama' => $answer['auditor_nama'],
                        'created_at' => $answer['created_at'],
                        'updated_at' => $answer['updated_at'],
                        'reviewed_at' => $answer['reviewed_at']
                    ];
                }
                
                ob_clean();
                
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ]);
                
            } catch (Exception $e) {
                ob_clean();
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
        }
        
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }
        exit;
    }
}

// Get current system context
$systemContext = null;
$tahun_id = 0;
$tahun_aktif = null;

try {
    $stmt = $pdo->prepare("
        SELECT t.id as tahun_id, t.nama_tahun,
               ta.id as tahapan_id, ta.nama_tahapan, ta.mulai, ta.selesai, ta.aktif
        FROM tahun t
        LEFT JOIN tahapan ta ON ta.aktif = 1
        WHERE t.aktif = 1
        ORDER BY t.id DESC
        LIMIT 1
    ");
    $stmt->execute();
    $systemContext = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($systemContext) {
        $tahun_id = $systemContext['tahun_id'];
        $tahun_aktif = [
            'id' => $systemContext['tahun_id'],
            'nama_tahun' => $systemContext['nama_tahun']
        ];
    }
} catch (Exception $e) {
    error_log("Error loading system context: " . $e->getMessage());
}

// Get available Unit Kearsipan list untuk dropdown
$opdList = [];
try {
    // Auditor bisa melihat semua Unit Kearsipan atau berdasarkan assignment
    if (isset($userContext['scoped_data']['assigned_opd_ids']) && !empty($userContext['scoped_data']['assigned_opd_ids'])) {
        // Auditor dengan Unit Kearsipan assignment terbatas
        $opdIds = $userContext['scoped_data']['assigned_opd_ids'];
        $placeholders = str_repeat('?,', count($opdIds) - 1) . '?';
        $stmt = $pdo->prepare("
            SELECT uk.id, uk.nama_unit, o.nama_opd, o.singkatan 
            FROM unit_kearsipan uk 
            JOIN opd o ON uk.opd_id = o.id 
            WHERE uk.opd_id IN ($placeholders) AND uk.aktif = 1
            ORDER BY o.nama_opd
        ");
        $stmt->execute($opdIds);
    } else {
        // Admin atau auditor dengan akses penuh
        $stmt = $pdo->prepare("
            SELECT uk.id, uk.nama_unit, o.nama_opd, o.singkatan 
            FROM unit_kearsipan uk 
            JOIN opd o ON uk.opd_id = o.id 
            WHERE uk.aktif = 1
            ORDER BY o.nama_opd
        ");
        $stmt->execute();
    }
    $opdList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error loading OPD list: " . $e->getMessage());
}

// Default selected OPD (first available OPD)
$selected_opd_id = !empty($opdList) ? $opdList[0]['id'] : 0;

// Get instrumen list
$instrumenList = [];
try {
    $stmt = $pdo->prepare("
        SELECT i.*, 
               COALESCE(i.aspek, 'Umum') as aspek,
               COALESCE(i.sub_aspek, '') as sub_aspek
        FROM instrumen i 
        WHERE i.aktif = 1 
        ORDER BY i.aspek, i.urutan, i.id
    ");
    $stmt->execute();
    $instrumenList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error loading instrumen: " . $e->getMessage());
}

// Group instrumen berdasarkan aspek
$grupInstrumen = [];
foreach ($instrumenList as $instrumen) {
    $aspek = $instrumen['aspek'] ?: 'Lainnya';
    $grupInstrumen[$aspek][] = $instrumen;
}

// Load pilihan jawaban untuk setiap instrumen
$pilihanJawabanMap = [];
try {
    $stmt = $pdo->prepare("
        SELECT instrumen_id, skor, jawaban 
        FROM pilihan_jawaban 
        ORDER BY instrumen_id, skor
    ");
    $stmt->execute();
    $pilihanJawaban = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($pilihanJawaban as $pilihan) {
        $pilihanJawabanMap[$pilihan['instrumen_id']][$pilihan['skor']] = $pilihan['jawaban'];
    }
} catch (Exception $e) {
    error_log("Error loading pilihan jawaban: " . $e->getMessage());
}
?>

<style>
/* Auditor specific styles - Enhanced from backup file */
.auditor-interface {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    min-height: calc(100vh - 200px);
}

.opd-selector {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,123,255,0.3);
}

.stats-card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.review-card {
    border-left: 4px solid #17a2b8;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.review-card.reviewed {
    border-left-color: #28a745;
    background: linear-gradient(135deg, #d4edda, #f8f9fa);
}

.review-card.has-uk-answer {
    border-left-color: #ffc107;
}

.uk-answer {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
}

.uk-answer.answered {
    background: linear-gradient(135deg, #e8f5e9, #f4f4f4);
    border-color: #28a745;
}

.auditor-review {
    background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
    border: 1px solid #2196f3;
    border-radius: 8px;
    padding: 15px;
}

.review-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
}

.review-status.pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.review-status.reviewed {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.review-status.uk-answered {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #b8daff;
}

/* Aspek section styling */
.aspek-section {
    margin-bottom: 30px;
}

.aspek-header {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Form controls enhancement */
.form-control, .form-select {
    border: 2px solid #d1d5db;
    border-radius: 6px;
    padding: 10px 12px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

.radio-score {
    display: flex;
    gap: 15px;
    margin: 10px 0;
}

.radio-score .form-check {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 10px 15px;
    margin: 0;
    cursor: pointer;
    transition: all 0.2s ease;
}

.radio-score .form-check:hover {
    border-color: #007bff;
    background: #e7f3ff;
}

.radio-score .form-check-input:checked + .form-check-label {
    color: #007bff;
    font-weight: bold;
}

/* Loading and animation */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #007bff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Progress bars enhancement */
.progress-enhanced {
    height: 8px;
    border-radius: 4px;
    overflow: hidden;
    background: #e9ecef;
}

.progress-enhanced .progress-bar {
    transition: width 0.6s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stats-card {
        margin-bottom: 15px;
    }
    
    .radio-score {
        flex-direction: column;
        gap: 10px;
    }
    
    .opd-selector {
        padding: 15px;
    }
}
</style>

<main class="auditor-interface py-3 px-4">
    <section class="w-100" style="max-width: 1200px; margin: 0 auto;">
        
        <!-- Header Section -->
        <div class="opd-selector fade-in">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-1">
                        <i class="material-icons align-middle me-2">assignment_turned_in</i>
                        Review Evaluasi Mandiri Unit Kearsipan
                    </h3>
                    <p class="mb-0 opacity-75">
                        <i class="material-icons align-middle me-1" style="font-size: 16px;">event</i>
                        Tahun: <?= htmlspecialchars($tahun_aktif['nama_tahun'] ?? 'Tidak ada tahun aktif') ?> |
                        <i class="material-icons align-middle me-1 ms-3" style="font-size: 16px;">person</i>
                        Reviewer: <?= htmlspecialchars($userContext['nama_lengkap']) ?>
                    </p>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white mb-2">
                        <i class="material-icons align-middle me-1" style="font-size: 16px;">business</i>
                        Pilih OPD untuk Review:
                    </label>
                    <select class="form-select" id="opdSelector" onchange="loadOPDData()">
                        <option value="">-- Pilih Unit Kearsipan --</option>
                        <?php foreach ($opdList as $opd): ?>
                        <option value="<?= $opd['id'] ?>" <?= $opd['id'] == $selected_opd_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($opd['nama_opd']) ?> - <?= htmlspecialchars($opd['nama_unit']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <?php if (empty($opdList)): ?>
        <div class="alert alert-warning fade-in">
            <i class="material-icons align-middle me-2">warning</i>
            <strong>Tidak Ada OPD</strong><br>
            Tidak ada OPD yang dapat diakses. Silakan hubungi administrator untuk mengatur assignment OPD.
        </div>
        <?php elseif (empty($instrumenList)): ?>
        <div class="alert alert-info fade-in">
            <i class="material-icons align-middle me-2">info</i>
            <strong>Belum Ada Instrumen</strong><br>
            Belum ada instrumen evaluasi yang tersedia untuk tahun ini.
        </div>
        <?php else: ?>

        <!-- Statistics Dashboard -->
        <div class="row mb-4 fade-in" id="statisticsSection">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body text-center">
                        <i class="material-icons mb-2" style="font-size: 32px;">quiz</i>
                        <h4 id="totalInstrumen"><?= count($instrumenList) ?></h4>
                        <small>Total Instrumen</small>
                        <div class="progress-enhanced mt-2">
                            <div class="progress-bar bg-white" style="width: 100%; opacity: 0.3;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body text-center">
                        <i class="material-icons mb-2" style="font-size: 32px;">assignment</i>
                        <h4 id="totalAnswered">0</h4>
                        <small>UK Sudah Jawab</small>
                        <div class="progress-enhanced mt-2">
                            <div class="progress-bar bg-white" id="answeredProgress" style="width: 0%; opacity: 0.7;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body text-center">
                        <i class="material-icons mb-2" style="font-size: 32px;">rate_review</i>
                        <h4 id="totalReviewed">0</h4>
                        <small>Sudah Direview</small>
                        <div class="progress-enhanced mt-2">
                            <div class="progress-bar bg-white" id="reviewedProgress" style="width: 0%; opacity: 0.7;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body text-center">
                        <i class="material-icons mb-2" style="font-size: 32px;">trending_up</i>
                        <h4 id="reviewPercentage">0%</h4>
                        <small>Progress Review</small>
                        <div class="progress-enhanced mt-2">
                            <div class="progress-bar bg-white" id="overallProgress" style="width: 0%; opacity: 0.7;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Auto-save Status Indicator -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <small class="text-muted">
                    <i class="material-icons align-middle" style="font-size: 16px;">save</i>
                    <span id="autoSaveStatus">Pilih OPD untuk mulai review</span>
                </small>
            </div>
            <div>
                <small class="text-muted" id="lastUpdateInfo">
                    <i class="material-icons align-middle" style="font-size: 16px;">schedule</i>
                    Belum ada aktivitas
                </small>
            </div>
        </div>

        <!-- Review Interface -->
        <div id="reviewInterface" style="display: none;">
            <?php foreach ($grupInstrumen as $namaAspek => $instrumenAspek): ?>
            <div class="aspek-section fade-in">
                <div class="aspek-header">
                    <i class="material-icons align-middle me-2">folder_open</i>
                    <?= htmlspecialchars($namaAspek) ?>
                    <span class="badge bg-light text-dark ms-2"><?= count($instrumenAspek) ?> item</span>
                </div>
                
                <?php foreach ($instrumenAspek as $instrumen): ?>
                <div class="card review-card" data-instrumen="<?= $instrumen['id'] ?>">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <strong><?= htmlspecialchars($instrumen['kode']) ?></strong>
                            <?php if ($instrumen['sub_aspek']): ?>
                                <span class="ms-2 text-muted"><?= htmlspecialchars($instrumen['sub_aspek']) ?></span>
                            <?php endif; ?>
                            <span class="review-status pending ms-2" id="status-<?= $instrumen['id'] ?>">
                                Belum Direview
                            </span>
                        </div>
                        <?php if (!empty($instrumen['definisi'])): ?>
                        <button type="button" class="btn btn-outline-info btn-sm" 
                                onclick="toggleDefinisi(<?= $instrumen['id'] ?>)"
                                title="Lihat definisi instrumen">
                            <i class="material-icons" style="font-size: 16px;">help_outline</i>
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body">
                        <div class="row">
                            <!-- UK Answer Section -->
                            <div class="col-md-6">
                                <h6>
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">assignment</i>
                                    Jawaban Unit Kearsipan:
                                </h6>
                                <div class="uk-answer" id="ukAnswer-<?= $instrumen['id'] ?>">
                                    <div class="text-muted text-center py-3">
                                        <div class="loading-spinner"></div><br>
                                        <small>Memuat jawaban UK...</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Auditor Review Section -->
                            <div class="col-md-6">
                                <h6>
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">rate_review</i>
                                    Review Auditor:
                                </h6>
                                <div class="auditor-review">
                                    <!-- Skor Review -->
                                    <div class="mb-3">
                                        <label class="form-label">Skor Review:</label>
                                        <div class="radio-score">
                                            <?php 
                                            $skorLabels = [1 => 'Tidak Sesuai', 2 => 'Kurang Sesuai', 3 => 'Sesuai', 4 => 'Sangat Sesuai'];
                                            foreach ($skorLabels as $skor => $label): 
                                            ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" 
                                                       name="review_score_<?= $instrumen['id'] ?>" 
                                                       id="review_<?= $instrumen['id'] ?>_<?= $skor ?>"
                                                       value="<?= $skor ?>"
                                                       onchange="saveReview(<?= $instrumen['id'] ?>)">
                                                <label class="form-check-label" for="review_<?= $instrumen['id'] ?>_<?= $skor ?>">
                                                    <strong><?= $skor ?></strong><br>
                                                    <small><?= $label ?></small>
                                                </label>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Catatan Review -->
                                    <div class="mb-2">
                                        <label class="form-label">
                                            Catatan Review:
                                            <small class="text-muted">(Opsional)</small>
                                        </label>
                                        <textarea class="form-control" rows="3"
                                                  id="reviewComment-<?= $instrumen['id'] ?>"
                                                  placeholder="Berikan catatan, saran, atau komentar untuk jawaban UK..."
                                                  onchange="saveReview(<?= $instrumen['id'] ?>)"
                                                  oninput="handleTextareaInput(<?= $instrumen['id'] ?>)"></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted" id="saveStatus-<?= $instrumen['id'] ?>">
                                            Siap untuk disimpan
                                        </small>
                                        <small class="text-muted" id="reviewInfo-<?= $instrumen['id'] ?>">
                                            <!-- Info review akan dimuat di sini -->
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!empty($instrumen['definisi'])): ?>
                        <div class="collapse mt-3" id="definisi-<?= $instrumen['id'] ?>">
                            <div class="alert alert-light">
                                <h6><i class="material-icons align-middle me-1" style="font-size: 18px;">info</i> Definisi Instrumen:</h6>
                                <div><?= nl2br(htmlspecialchars($instrumen['definisi'])) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
            
            <!-- Summary Section -->
            <div class="card mt-4 fade-in">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="material-icons align-middle me-2">summary</i>
                        Ringkasan Review
                    </h5>
                </div>
                <div class="card-body" id="reviewSummary">
                    <div class="text-center text-muted py-4">
                        <i class="material-icons" style="font-size: 48px;">summarize</i><br>
                        Pilih OPD untuk melihat ringkasan review
                    </div>
                </div>
            </div>
        </div>

        <?php endif; ?>
    </section>
</main>

<script>
// Global variables
let currentOpdId = <?= $selected_opd_id ?>;
const tahunId = <?= $tahun_id ?>;
const userId = <?= $userContext['user_id'] ?>;
let ukAnswersData = {};
let autoSaveTimeouts = {};

// Pilihan jawaban mapping
const pilihanJawabanMap = <?= json_encode($pilihanJawabanMap) ?>;

// Load OPD data when OPD changes
function loadOPDData() {
    const selector = document.getElementById('opdSelector');
    currentOpdId = parseInt(selector.value);
    
    if (!currentOpdId) {
        document.getElementById('reviewInterface').style.display = 'none';
        document.getElementById('autoSaveStatus').textContent = 'Pilih OPD untuk mulai review';
        return;
    }
    
    document.getElementById('reviewInterface').style.display = 'block';
    document.getElementById('autoSaveStatus').innerHTML = '<span class="loading-spinner"></span> Memuat data OPD...';
    
    // Update statistics
    updateStatistics();
    
    // Load UK answers and reviews for this OPD
    loadUKAnswers();
}

// Update statistics dashboard
function updateStatistics() {
    const formData = new FormData();
    formData.append('action', 'get_opd_data');
    formData.append('opd_id', currentOpdId);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const stats = data.data;
            const totalInstrumen = stats.total_instrumen;
            
            document.getElementById('totalAnswered').textContent = stats.total_answered;
            document.getElementById('totalReviewed').textContent = stats.total_reviewed;
            document.getElementById('reviewPercentage').textContent = stats.review_percentage + '%';
            
            // Update progress bars
            const answeredPercent = totalInstrumen > 0 ? (stats.total_answered / totalInstrumen * 100) : 0;
            const reviewedPercent = totalInstrumen > 0 ? (stats.total_reviewed / totalInstrumen * 100) : 0;
            
            document.getElementById('answeredProgress').style.width = answeredPercent + '%';
            document.getElementById('reviewedProgress').style.width = reviewedPercent + '%';
            document.getElementById('overallProgress').style.width = stats.review_percentage + '%';
        }
    })
    .catch(error => {
        console.error('Error updating statistics:', error);
        document.getElementById('autoSaveStatus').innerHTML = '<span class="text-danger">Error memuat statistik</span>';
    });
}

// Load UK answers for current OPD
function loadUKAnswers() {
    const formData = new FormData();
    formData.append('action', 'load_uk_answers');
    formData.append('opd_id', currentOpdId);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            ukAnswersData = data.data;
            populateUKAnswers();
            populateAuditorReviews();
            updateAutoSaveStatus('Data berhasil dimuat', 'success');
            updateLastActivityInfo();
        } else {
            console.error('Error loading UK answers:', data.message);
            updateAutoSaveStatus('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error loading UK answers:', error);
        updateAutoSaveStatus('Error memuat data', 'danger');
    });
}

// Populate UK answers in interface
function populateUKAnswers() {
    const ukAnswerDivs = document.querySelectorAll('[id^="ukAnswer-"]');
    
    ukAnswerDivs.forEach(div => {
        const instrumenId = div.id.replace('ukAnswer-', '');
        const answerData = ukAnswersData[instrumenId];
        
        if (answerData && answerData.uk_score) {
            const skorText = answerData.uk_answer_text || 'Skor: ' + answerData.uk_score;
            const ukNama = answerData.uk_nama || 'Tidak diketahui';
            const tanggal = answerData.updated_at ? new Date(answerData.updated_at).toLocaleString('id-ID') : '';
            
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <strong class="text-success">Skor UK: ${answerData.uk_score}</strong>
                    <small class="text-muted">${tanggal}</small>
                </div>
                <div class="mb-2">${skorText}</div>
                <small class="text-muted">
                    <i class="material-icons align-middle" style="font-size: 14px;">person</i>
                    ${ukNama}
                </small>
            `;
            div.classList.add('answered');
            
            // Update card status
            const card = document.querySelector(`[data-instrumen="${instrumenId}"]`);
            card.classList.add('has-uk-answer');
            
            // Update status badge
            const statusBadge = document.getElementById(`status-${instrumenId}`);
            if (!answerData.review_score) {
                statusBadge.textContent = 'UK Sudah Jawab';
                statusBadge.className = 'review-status uk-answered ms-2';
            }
        } else {
            div.innerHTML = `
                <div class="text-muted text-center py-3">
                    <i class="material-icons mb-2" style="font-size: 24px;">help_outline</i><br>
                    Belum ada jawaban dari UK untuk instrumen ini
                </div>
            `;
        }
    });
}

// Populate auditor reviews
function populateAuditorReviews() {
    Object.keys(ukAnswersData).forEach(instrumenId => {
        const answerData = ukAnswersData[instrumenId];
        
        if (answerData.review_score) {
            // Set radio button
            const radioInput = document.querySelector(`input[name="review_score_${instrumenId}"][value="${answerData.review_score}"]`);
            if (radioInput) {
                radioInput.checked = true;
            }
            
            // Set comment
            const commentTextarea = document.getElementById(`reviewComment-${instrumenId}`);
            if (commentTextarea && answerData.review_comment) {
                commentTextarea.value = answerData.review_comment;
            }
            
            // Update status
            const statusBadge = document.getElementById(`status-${instrumenId}`);
            statusBadge.textContent = 'Sudah Direview';
            statusBadge.className = 'review-status reviewed ms-2';
            
            // Update card styling
            const card = document.querySelector(`[data-instrumen="${instrumenId}"]`);
            card.classList.add('reviewed');
            
            // Update review info
            const reviewInfo = document.getElementById(`reviewInfo-${instrumenId}`);
            const reviewDate = answerData.reviewed_at ? new Date(answerData.reviewed_at).toLocaleString('id-ID') : '';
            const auditorName = answerData.auditor_nama || 'Tidak diketahui';
            
            reviewInfo.innerHTML = `
                <i class="material-icons align-middle" style="font-size: 12px;">schedule</i>
                ${reviewDate}<br>
                <i class="material-icons align-middle" style="font-size: 12px;">person</i>
                ${auditorName}
            `;
        }
    });
}

// Save review function with enhanced UX
function saveReview(instrumenId) {
    const reviewScore = document.querySelector(`input[name="review_score_${instrumenId}"]:checked`)?.value;
    const reviewComment = document.getElementById(`reviewComment-${instrumenId}`).value;
    const statusSpan = document.getElementById(`saveStatus-${instrumenId}`);
    
    // Clear any existing timeout
    if (autoSaveTimeouts[instrumenId]) {
        clearTimeout(autoSaveTimeouts[instrumenId]);
    }
    
    statusSpan.innerHTML = '<span class="loading-spinner"></span> Menyimpan...';
    statusSpan.className = 'text-info';
    
    const formData = new FormData();
    formData.append('action', 'save_review');
    formData.append('instrumen_id', instrumenId);
    formData.append('opd_id', currentOpdId);
    formData.append('review_score', reviewScore || '');
    formData.append('review_comment', reviewComment);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusSpan.innerHTML = '<i class="material-icons align-middle" style="font-size: 14px;">check_circle</i> Tersimpan';
            statusSpan.className = 'text-success';
            
            // Update review status
            const statusBadge = document.getElementById(`status-${instrumenId}`);
            statusBadge.textContent = 'Sudah Direview';
            statusBadge.className = 'review-status reviewed ms-2';
            
            // Update card styling
            const card = document.querySelector(`[data-instrumen="${instrumenId}"]`);
            card.classList.add('reviewed');
            
            // Update review info
            const reviewInfo = document.getElementById(`reviewInfo-${instrumenId}`);
            const now = new Date().toLocaleString('id-ID');
            reviewInfo.innerHTML = `
                <i class="material-icons align-middle" style="font-size: 12px;">schedule</i>
                ${now}<br>
                <i class="material-icons align-middle" style="font-size: 12px;">person</i>
                <?= htmlspecialchars($userContext['nama_lengkap']) ?>
            `;
            
            // Update statistics
            updateStatistics();
            updateAutoSaveStatus('Review berhasil disimpan', 'success');
            updateLastActivityInfo();
            
        } else {
            statusSpan.innerHTML = '<i class="material-icons align-middle" style="font-size: 14px;">error</i> Gagal menyimpan';
            statusSpan.className = 'text-danger';
            updateAutoSaveStatus('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error saving review:', error);
        statusSpan.innerHTML = '<i class="material-icons align-middle" style="font-size: 14px;">error</i> Error';
        statusSpan.className = 'text-danger';
        updateAutoSaveStatus('Error menyimpan review', 'danger');
    });
}

// Handle textarea input with auto-save delay
function handleTextareaInput(instrumenId) {
    const statusSpan = document.getElementById(`saveStatus-${instrumenId}`);
    statusSpan.textContent = 'Mengetik...';
    statusSpan.className = 'text-warning';
    
    // Clear existing timeout
    if (autoSaveTimeouts[instrumenId]) {
        clearTimeout(autoSaveTimeouts[instrumenId]);
    }
    
    // Set new timeout
    autoSaveTimeouts[instrumenId] = setTimeout(() => {
        saveReview(instrumenId);
    }, 2000); // Auto-save after 2 seconds of inactivity
}

// Toggle definition visibility
function toggleDefinisi(instrumenId) {
    const element = document.getElementById('definisi-' + instrumenId);
    const bootstrap = window.bootstrap;
    if (bootstrap && bootstrap.Collapse) {
        const collapse = new bootstrap.Collapse(element, {
            toggle: true
        });
    } else {
        // Fallback
        element.classList.toggle('show');
    }
}

// Update auto-save status
function updateAutoSaveStatus(message, type = 'muted') {
    const statusElement = document.getElementById('autoSaveStatus');
    const iconMap = {
        'success': 'check_circle',
        'danger': 'error',
        'warning': 'warning',
        'info': 'info',
        'muted': 'save'
    };
    
    statusElement.innerHTML = `
        <i class="material-icons align-middle" style="font-size: 16px;">${iconMap[type]}</i>
        ${message}
    `;
    statusElement.className = `text-${type}`;
}

// Update last activity info
function updateLastActivityInfo() {
    const infoElement = document.getElementById('lastUpdateInfo');
    const now = new Date().toLocaleString('id-ID');
    infoElement.innerHTML = `
        <i class="material-icons align-middle" style="font-size: 16px;">schedule</i>
        Terakhir diperbarui: ${now}
    `;
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Load initial data if OPD is selected
    if (currentOpdId > 0) {
        loadOPDData();
    }
    
    // Auto-scroll to first unanswered question after loading
    setTimeout(() => {
        const firstPending = document.querySelector('.review-status.pending');
        if (firstPending) {
            firstPending.closest('.review-card').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }
    }, 1000);
});

// Prevent accidental page refresh/leave when there are unsaved changes
window.addEventListener('beforeunload', function(e) {
    const hasUnsavedChanges = Object.keys(autoSaveTimeouts).some(id => autoSaveTimeouts[id]);
    
    if (hasUnsavedChanges) {
        const message = 'Ada perubahan yang belum tersimpan. Yakin ingin meninggalkan halaman?';
        e.preventDefault();
        e.returnValue = message;
        return message;
    }
});
</script>

<?php
// Flush output buffer at the end
if (ob_get_level()) {
    ob_end_flush();
}
?>
