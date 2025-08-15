<?php
/**
 * SIMFONI - ajax_evaluasi_detail.php
 * 
 * AJAX endpoint for displaying detailed evaluation data in modal
 * 
 * @filename    ajax_evaluasi_detail.php
 * @description AJAX handler for evaluation detail modal
 * @author      Syams
 * @created     August 13, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

session_start();
require_once __DIR__ . '/../../lib/config.php';

// Use correct PDO variable from config.php
$pdo = $db;

// Check if user is admin
if (!isset($_SESSION['user_context']) || $_SESSION['user_context']['level_id'] !== 1) {
    http_response_code(403);
    echo '<div class="alert alert-danger">Akses ditolak. Hanya admin yang dapat mengakses halaman ini.</div>';
    exit;
}

$opdId = $_GET['opd_id'] ?? null;
$tahunId = $_GET['tahun_id'] ?? null;

if (!$opdId || !$tahunId) {
    echo '<div class="alert alert-warning">Parameter tidak lengkap.</div>';
    exit;
}

try {
    // Get OPD name
    $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opdId]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$opd) {
        echo '<div class="alert alert-warning">OPD tidak ditemukan.</div>';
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
        echo '<div class="alert alert-info">Belum ada data evaluasi untuk OPD ini.</div>';
        exit;
    }
    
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
                    $statusText = 'Belum diisi';
                    
                    if ($data['skor_mandiri'] !== null) {
                        $statusClass = 'table-success';
                        $statusText = 'Sudah diisi';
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
    
} catch (Exception $e) {
    echo '<div class="alert alert-danger">';
    echo '<i class="fas fa-exclamation-triangle me-2"></i>';
    echo 'Terjadi kesalahan: ' . htmlspecialchars($e->getMessage());
    echo '</div>';
}
?>
