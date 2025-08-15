<?php
/**
 * SIMFONI - RHAS.php
 * 
 * Laporan dan reporting module - RHAS.
 * 
 * @filename    RHAS.php
 * @description Laporan dan reporting module - RHAS
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

// Parameter
$tahun_id = $_GET['tahun_id'] ?? 2;
$filter_status = $_GET['status'] ?? 'all';
$filter_opd = $_GET['opd_id'] ?? 'all';

// Ambil data tahun
$daftarTahun = [];
try {
    $stmt = $conn->query("SELECT id, nama_tahun FROM tahun ORDER BY nama_tahun DESC");
    $daftarTahun = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $daftarTahun = [];
}

// Ambil data OPD
$daftarOPD = [];
try {
    $stmt = $conn->query("SELECT id, nama_opd FROM opd ORDER BY nama_opd ASC");
    $daftarOPD = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $daftarOPD = [];
}

// Query dasar untuk laporan LHAS
$whereConditions = ["ls.tahun_id = ?"];
$params = [$tahun_id];

if ($filter_status !== 'all') {
    $whereConditions[] = "ls.status = ?";
    $params[] = $filter_status;
}

if ($filter_opd !== 'all') {
    $whereConditions[] = "ls.opd_id = ?";
    $params[] = intval($filter_opd);
}

$whereClause = implode(' AND ', $whereConditions);

// Ambil data LHAS dengan statistik
$laporanLHAS = [];
$statistikUmum = [
    'total_lhas' => 0,
    'submitted' => 0,
    'reviewed' => 0,
    'draft' => 0,
    'avg_skor' => 0,
    'total_instrumen' => 0
];

try {
    $sql = "
        SELECT 
            ls.*,
            o.nama_opd,
            u.nama_lengkap as nama_evaluator,
            au.nama_lengkap as nama_auditor,
            t.nama_tahun,
            COUNT(je.id) as total_instrumen,
            SUM(CASE WHEN je.skor_mandiri IS NOT NULL THEN 1 ELSE 0 END) as sudah_dijawab,
            SUM(je.skor_mandiri) as total_skor_mandiri,
            AVG(je.skor_mandiri) as avg_skor_mandiri,
            SUM(je.skor_review_mandiri) as total_skor_review,
            AVG(je.skor_review_mandiri) as avg_skor_review,
            ROUND((SUM(CASE WHEN je.skor_mandiri IS NOT NULL THEN 1 ELSE 0 END) / COUNT(je.id)) * 100, 1) as persentase_kelengkapan
        FROM lhas_status ls
        JOIN opd o ON ls.opd_id = o.id
        JOIN users u ON ls.user_id = u.id
        JOIN tahun t ON ls.tahun_id = t.id
        LEFT JOIN users au ON ls.auditor_id = au.id
        LEFT JOIN jawaban_evaluasi je ON ls.tahun_id = je.tahun_id AND ls.user_id = je.user_id
        WHERE $whereClause
        GROUP BY ls.id
        ORDER BY o.nama_opd ASC, ls.tanggal_submit DESC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $laporanLHAS = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Hitung statistik umum
    foreach ($laporanLHAS as $lhas) {
        $statistikUmum['total_lhas']++;
        $statistikUmum[$lhas['status']]++;
        $statistikUmum['avg_skor'] += floatval($lhas['avg_skor_mandiri'] ?? 0);
        $statistikUmum['total_instrumen'] += intval($lhas['total_instrumen']);
    }
    
    if ($statistikUmum['total_lhas'] > 0) {
        $statistikUmum['avg_skor'] = round($statistikUmum['avg_skor'] / $statistikUmum['total_lhas'], 2);
    }
    
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data laporan: ' . $e->getMessage();
}

// Ambil ringkasan per aspek evaluasi
$ringkasanAspek = [];
try {
    $sql = "
        SELECT 
            i.aspek,
            COUNT(DISTINCT i.id) as total_instrumen,
            AVG(je.skor_mandiri) as avg_skor_mandiri,
            AVG(je.skor_review_mandiri) as avg_skor_review,
            COUNT(CASE WHEN je.skor_mandiri IS NOT NULL THEN 1 END) as total_jawaban
        FROM instrumen i
        LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id AND je.tahun_id = ?
        LEFT JOIN lhas_status ls ON je.tahun_id = ls.tahun_id AND je.user_id = ls.user_id
        WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
        " . ($filter_opd !== 'all' ? "AND ls.opd_id = ?" : "") . "
        GROUP BY i.aspek
        ORDER BY i.aspek
    ";
    
    $aspekParams = [$tahun_id, $tahun_id];
    if ($filter_opd !== 'all') {
        $aspekParams[] = intval($filter_opd);
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($aspekParams);
    $ringkasanAspek = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    // Skip error untuk ringkasan aspek
}
?>

<style>
.laporan-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #3b82f6;
    transition: transform 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #1e40af;
    margin-bottom: 5px;
}

.stat-label {
    color: #6b7280;
    font-size: 0.9rem;
}

.filter-section {
    background: #f8fafc;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #e5e7eb;
}

.lhas-table {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-draft { background: #fef3c7; color: #d97706; }
.status-submitted { background: #dbeafe; color: #2563eb; }
.status-reviewed { background: #dcfce7; color: #16a34a; }
.status-approved { background: #d1fae5; color: #059669; }
.status-rejected { background: #fee2e2; color: #dc2626; }

.progress-bar-custom {
    height: 8px;
    border-radius: 4px;
    overflow: hidden;
}

.aspek-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
}

.chart-container {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

@media print {
    .no-print { display: none !important; }
    .filter-section { display: none !important; }
}
</style>

<main class="py-4 px-4">
    <section class="w-100" style="max-width: 1400px; margin: 0 auto;">
        
        <!-- Header Laporan -->
        <div class="laporan-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2">
                        <i class="material-icons align-middle me-2" style="font-size: 32px;">assessment</i>
                        Laporan Konsolidasi LHAS
                    </h2>
                    <p class="mb-0 opacity-90">Laporan Sementara Hasil Evaluasi Unit Kearsipan</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group no-print">
                        <button class="btn btn-light" onclick="window.print()">
                            <i class="material-icons align-middle">print</i> Cetak
                        </button>
                        <button class="btn btn-light" onclick="exportExcel()">
                            <i class="material-icons align-middle">table_chart</i> Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section no-print">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="tahun_id" class="form-label">Tahun Evaluasi:</label>
                    <select name="tahun_id" id="tahun_id" class="form-select">
                        <?php foreach ($daftarTahun as $tahun): ?>
                        <option value="<?= $tahun['id'] ?>" <?= $tahun['id'] == $tahun_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($tahun['nama_tahun']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status LHAS:</label>
                    <select name="status" id="status" class="form-select">
                        <option value="all" <?= $filter_status === 'all' ? 'selected' : '' ?>>Semua Status</option>
                        <option value="draft" <?= $filter_status === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="submitted" <?= $filter_status === 'submitted' ? 'selected' : '' ?>>Submitted</option>
                        <option value="reviewed" <?= $filter_status === 'reviewed' ? 'selected' : '' ?>>Reviewed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="opd_id" class="form-label">OPD:</label>
                    <select name="opd_id" id="opd_id" class="form-select">
                        <option value="all" <?= $filter_opd === 'all' ? 'selected' : '' ?>>Semua OPD</option>
                        <?php foreach ($daftarOPD as $opd): ?>
                        <option value="<?= $opd['id'] ?>" <?= $opd['id'] == $filter_opd ? 'selected' : '' ?>>
                            <?= htmlspecialchars($opd['nama_opd']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="material-icons align-middle">search</i> Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Statistik Umum -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="stat-card">
                    <div class="stat-number"><?= $statistikUmum['total_lhas'] ?></div>
                    <div class="stat-label">Total LHAS</div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-card">
                    <div class="stat-number"><?= $statistikUmum['submitted'] ?></div>
                    <div class="stat-label">Submitted</div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-card">
                    <div class="stat-number"><?= $statistikUmum['reviewed'] ?></div>
                    <div class="stat-label">Reviewed</div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-card">
                    <div class="stat-number"><?= $statistikUmum['draft'] ?></div>
                    <div class="stat-label">Draft</div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-card">
                    <div class="stat-number"><?= $statistikUmum['avg_skor'] ?></div>
                    <div class="stat-label">Avg Skor</div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stat-card">
                    <div class="stat-number"><?= $statistikUmum['total_instrumen'] ?></div>
                    <div class="stat-label">Total Instrumen</div>
                </div>
            </div>
        </div>

        <!-- Tabel Data LHAS -->
        <div class="lhas-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">OPD</th>
                            <th width="15%">Evaluator</th>
                            <th width="10%">Status</th>
                            <th width="10%">Kelengkapan</th>
                            <th width="10%">Skor Mandiri</th>
                            <th width="10%">Skor Review</th>
                            <th width="10%">Tanggal Submit</th>
                            <th width="5%" class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporanLHAS)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="material-icons" style="font-size: 48px;">inbox</i><br>
                                Tidak ada data LHAS ditemukan
                            </td>
                        </tr>
                        <?php else: ?>
                        
                        <?php foreach ($laporanLHAS as $index => $lhas): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($lhas['nama_opd']) ?></strong>
                                <?php if ($lhas['nama_auditor']): ?>
                                <br><small class="text-muted">Auditor: <?= htmlspecialchars($lhas['nama_auditor']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($lhas['nama_evaluator']) ?></td>
                            <td>
                                <span class="status-badge status-<?= $lhas['status'] ?>">
                                    <?= $lhas['status'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="progress progress-bar-custom mb-1">
                                    <div class="progress-bar bg-success" style="width: <?= $lhas['persentase_kelengkapan'] ?>%"></div>
                                </div>
                                <small><?= $lhas['sudah_dijawab'] ?>/<?= $lhas['total_instrumen'] ?> (<?= $lhas['persentase_kelengkapan'] ?>%)</small>
                            </td>
                            <td class="text-center">
                                <strong><?= number_format($lhas['avg_skor_mandiri'] ?? 0, 1) ?></strong>
                                <br><small class="text-muted">Total: <?= $lhas['total_skor_mandiri'] ?? 0 ?></small>
                            </td>
                            <td class="text-center">
                                <?php if ($lhas['avg_skor_review']): ?>
                                <strong><?= number_format($lhas['avg_skor_review'], 1) ?></strong>
                                <br><small class="text-muted">Total: <?= $lhas['total_skor_review'] ?></small>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($lhas['tanggal_submit']): ?>
                                <?= date('d/m/Y', strtotime($lhas['tanggal_submit'])) ?>
                                <br><small class="text-muted"><?= date('H:i', strtotime($lhas['tanggal_submit'])) ?></small>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="no-print">
                                <div class="btn-group btn-group-sm">
                                    <a href="../UK/LHAS.php?opd_id=<?= $lhas['opd_id'] ?>&tahun_id=<?= $lhas['tahun_id'] ?>" 
                                       class="btn btn-outline-primary" title="Lihat LHAS">
                                        <i class="material-icons" style="font-size: 16px;">visibility</i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ringkasan per Aspek -->
        <?php if (!empty($ringkasanAspek)): ?>
        <div class="row mt-4">
            <div class="col-12">
                <h5 class="mb-3">Ringkasan per Aspek Evaluasi</h5>
                <div class="row">
                    <?php foreach ($ringkasanAspek as $aspek): ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="aspek-card">
                            <h6 class="text-primary mb-3"><?= htmlspecialchars($aspek['aspek']) ?></h6>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="h5 mb-1"><?= $aspek['total_instrumen'] ?></div>
                                    <small class="text-muted">Instrumen</small>
                                </div>
                                <div class="col-6">
                                    <div class="h5 mb-1"><?= number_format($aspek['avg_skor_mandiri'] ?? 0, 1) ?></div>
                                    <small class="text-muted">Avg Skor</small>
                                </div>
                            </div>
                            <?php if ($aspek['avg_skor_review']): ?>
                            <hr class="my-2">
                            <div class="text-center">
                                <small class="text-muted">Skor Review: </small>
                                <strong><?= number_format($aspek['avg_skor_review'], 1) ?></strong>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </section>
</main>

<script>
function exportExcel() {
    // Simple export to CSV (dapat dikembangkan lebih lanjut)
    const table = document.querySelector('.table');
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = [];
        const cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length - 1; j++) { // Skip last column (Actions)
            let cellText = cols[j].innerText.replace(/\n/g, ' ').replace(/,/g, ';');
            row.push('"' + cellText + '"');
        }
        csv.push(row.join(','));
    }
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan_lhas_' + new Date().toISOString().slice(0, 10) + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Auto refresh setiap 30 detik (optional)
setInterval(() => {
    if (!document.hidden) {
        // Refresh data tanpa reload halaman
        location.reload();
    }
}, 30000);
</script>
