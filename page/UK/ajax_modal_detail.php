<?php
/**
 * SIMFONI - ajax_modal_detail.php
 * 
 * AJAX handler untuk modal detail evaluasi mandiri admin
 * 
 * @filename    ajax_modal_detail.php
 * @description AJAX handler untuk modal detail evaluasi mandiri
 * @author      Syams
 * @created     August 13, 2025
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header
header('Content-Type: application/json');

try {
    // Include required files
    require_once __DIR__ . '/../../lib/config.php';
    require_once __DIR__ . '/../../lib/role_auth.php';
    require_once __DIR__ . '/../../lib/system_context.php';
    
    // Check if user session exists
    if (!isset($_SESSION['user_context'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Session tidak ditemukan. Silakan login ulang.']);
        exit;
    }
    
    // Check if user is admin (level_id = 1)
    if (!isset($_SESSION['user_context']['level_id']) || $_SESSION['user_context']['level_id'] !== 1) {
        http_response_code(403);
        echo json_encode(['error' => 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.']);
        exit;
    }
    
    $opdId = $_GET['opd_id'] ?? null;
    $tahunId = $_GET['tahun_id'] ?? null;
    
    if (!$opdId || !$tahunId) {
        echo json_encode(['error' => 'Parameter tidak lengkap. OPD ID dan Tahun ID diperlukan.']);
        exit;
    }
    
    // Check database connection
    if (!isset($db) || !$db) {
        throw new Exception('Koneksi database tidak tersedia');
    }
    
    // Use correct PDO variable from config.php
    $pdo = $db;
    
    // Get OPD name
    $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opdId]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$opd) {
        echo json_encode(['error' => 'OPD dengan ID ' . $opdId . ' tidak ditemukan.']);
        exit;
    }
    
    // Get detailed evaluation data
    $sql = "
        SELECT 
            i.id,
            i.kode,
            i.pernyataan,
            pj.jawaban as pilihan_jawaban,
            je.skor_mandiri,
            CASE 
                WHEN je.bukti_file IS NOT NULL THEN JSON_LENGTH(je.bukti_file)
                ELSE 0
            END as jumlah_file
        FROM instrumen i
        LEFT JOIN jawaban_evaluasi je ON (
            je.instrumen_id = i.id 
            AND je.tahun_id = ?
            AND je.user_id IN (
                SELECT uoa.user_id 
                FROM user_opd_assignments uoa 
                WHERE uoa.opd_id = ? 
                AND uoa.role_in_opd = 'penanggungjawab_uk'
                AND uoa.tahun_id = ?
            )
        )
        LEFT JOIN pilihan_jawaban pj ON je.skor_mandiri = pj.skor AND pj.instrumen_id = i.id
        WHERE i.tipe = 'uk' AND i.tahun_id = ? AND i.aktif = 1
        ORDER BY i.urutan, i.kode
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tahunId, $opdId, $tahunId, $tahunId]);
    $evaluasiData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($evaluasiData)) {
        echo json_encode([
            'success' => true, 
            'html' => '<div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Belum ada data evaluasi untuk OPD ' . htmlspecialchars($opd['nama_opd']) . '</div>',
            'opd_name' => $opd['nama_opd']
        ]);
        exit;
    }
    
    // Generate HTML content
    ob_start();
    ?>
    <style>
    .table th, .table td {
        padding: 12px 15px !important;
        vertical-align: middle;
    }
    .table-responsive {
        padding: 10px;
        border-radius: 8px;
    }
    </style>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Kode</th>
                    <th width="40%">Instrumen</th>
                    <th width="25%">Pilihan Jawaban</th>
                    <th width="10%">Skor</th>
                    <th width="10%">File Upload</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($evaluasiData as $data): 
                    $statusClass = '';
                    if ($data['skor_mandiri'] !== null) {
                        $statusClass = 'table-success';
                    }
                ?>
                <tr class="<?= $statusClass ?>">
                    <td><?= $no++ ?></td>
                    <td>
                        <span class="badge bg-secondary"><?= htmlspecialchars($data['kode']) ?></span>
                    </td>
                    <td>
                        <small><?= htmlspecialchars($data['pernyataan']) ?></small>
                    </td>
                    <td>
                        <?php if ($data['pilihan_jawaban']): ?>
                            <span class="badge bg-primary"><?= htmlspecialchars($data['pilihan_jawaban']) ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($data['skor_mandiri'] !== null): ?>
                            <span class="badge bg-success"><?= $data['skor_mandiri'] ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($data['jumlah_file'] > 0): ?>
                            <span class="badge bg-info">
                                <i class="fas fa-file me-1"></i><?= $data['jumlah_file'] ?> file
                            </span>
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        <div class="row">
            <div class="col-md-6">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h5 class="text-success">
                            <?= count(array_filter($evaluasiData, function($d) { return $d['skor_mandiri'] !== null; })) ?>
                        </h5>
                        <small class="text-muted">Instrumen Terisi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h5 class="text-warning">
                            <?= count(array_filter($evaluasiData, function($d) { return $d['skor_mandiri'] === null; })) ?>
                        </h5>
                        <small class="text-muted">Belum Terisi</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    $htmlContent = ob_get_clean();
    
    // Return success response with HTML content
    echo json_encode([
        'success' => true,
        'html' => $htmlContent,
        'opd_name' => $opd['nama_opd'],
        'total_instrumen' => count($evaluasiData),
        'terisi' => count(array_filter($evaluasiData, function($d) { return $d['skor_mandiri'] !== null; }))
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>
