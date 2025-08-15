<?php
/**
 * SIMFONI - evaluasiMandiriAdmin.php
 * 
 * Admin interface for monitoring evaluasi mandiri across all OPDs
 * 
 * @filename    evaluasiMandiriAdmin.php
 * @description Admin monitoring dashboard for evaluasi mandiri
 * @author      Syams
 * @created     August 13, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Pastikan file ini hanya bisa diakses melalui routing dari evaluasiMandiri.php
if (!isset($userContext) || $userContext['level_id'] !== 1) {
    header('Location: /page/no_access.php');
    exit;
}

// Use correct PDO variable from config.php
$pdo = $db;

// Get current tahun
$currentYear = date('Y');
$stmt = $pdo->prepare("SELECT id FROM tahun WHERE nama_tahun = ? AND aktif = 1");
$stmt->execute([$currentYear]);
$tahunData = $stmt->fetch(PDO::FETCH_ASSOC);
$tahunId = $tahunData['id'] ?? null;

if (!$tahunId) {
    echo "<div class='alert alert-warning'>Tahun evaluasi aktif tidak ditemukan.</div>";
    return;
}

// Query untuk mendapatkan data OPD dengan statistik evaluasi mandiri
$sql = "
    SELECT 
        o.id,
        o.nama_opd,
        COUNT(DISTINCT i.id) as total_instrumen,
        COALESCE(MAX(stats.total_jawaban), 0) as total_jawaban,
        ROUND((COALESCE(MAX(stats.total_jawaban), 0) / COUNT(DISTINCT i.id)) * 100, 2) as persentase
    FROM opd o
    CROSS JOIN instrumen i
    LEFT JOIN (
        SELECT 
            uoa.opd_id,
            COUNT(DISTINCT je.instrumen_id) as total_jawaban
        FROM user_opd_assignments uoa
        JOIN jawaban_evaluasi je ON (
            je.user_id = uoa.user_id 
            AND je.tahun_id = ?
            AND je.skor_mandiri IS NOT NULL
        )
        JOIN instrumen i2 ON (je.instrumen_id = i2.id AND i2.tipe = 'uk' AND i2.tahun_id = ?)
        WHERE uoa.role_in_opd = 'penanggungjawab_uk' 
        AND uoa.tahun_id = ?
        GROUP BY uoa.opd_id, uoa.user_id
    ) stats ON stats.opd_id = o.id
    WHERE i.tipe = 'uk' AND i.tahun_id = ? AND i.aktif = 1
    GROUP BY o.id, o.nama_opd
    ORDER BY o.id
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$tahunId, $tahunId, $tahunId, $tahunId]);
$opdData = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
.progress-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 12px;
}
.modal-dialog-xl {
    max-width: 90%;
}
.table-responsive {
    max-height: 700px;
    overflow-y: auto;
    padding: 20px;
    margin: 20px 0;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
.container-fluid {
    padding: 20px;
}
.card-body {
    padding: 30px;
}
.table {
    margin-bottom: 0;
}
.table th, .table td {
    padding: 12px 15px;
    vertical-align: middle;
}
.modal-body {
    padding: 25px;
}
.modal-header {
    padding: 20px 25px;
}
.modal-footer {
    padding: 15px 25px;
}
</style>

<?php if (empty($opdData)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Belum ada data evaluasi mandiri untuk tahun <?= $currentYear ?>.
    </div>
<?php else: ?>
    <div class="table-responsive rounded">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama OPD</th>
                    <th>Persentase Evaluasi Mandiri</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($opdData as $opd): 
                    $persentase = $opd['persentase'] ?? 0;
                    $statusClass = 'bg-danger';
                    if ($persentase >= 80) $statusClass = 'bg-success';
                    elseif ($persentase >= 60) $statusClass = 'bg-warning';
                    elseif ($persentase >= 40) $statusClass = 'bg-info';
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <strong><?= htmlspecialchars($opd['nama_opd']) ?></strong>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="progress-circle <?= $statusClass ?> me-3">
                                <?= number_format($persentase, 1) ?>%
                            </div>
                            <span class="text-muted">
                                (<?= $opd['total_jawaban'] ?>/<?= $opd['total_instrumen'] ?> instrumen)
                            </span>
                        </div>
                    </td>
                    <td>
                        <button type="button" 
                                class="btn btn-sm btn-outline-primary"
                                onclick="showDetail(<?= $opd['id'] ?>, '<?= htmlspecialchars($opd['nama_opd']) ?>')">
                            <i class="fas fa-eye me-1"></i>Lihat
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="detailModalLabel">
                    <i class="fas fa-list-alt me-2"></i>Detail Evaluasi Mandiri
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detailContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showDetail(opdId, opdNama) {
    // Set modal title
    document.getElementById('detailModalLabel').innerHTML = 
        '<i class="fas fa-list-alt me-2"></i>Detail Evaluasi Mandiri - ' + opdNama;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
    
    // Reset content
    document.getElementById('detailContent').innerHTML = 
        '<div class="text-center">' +
        '<div class="spinner-border text-primary" role="status">' +
        '<span class="visually-hidden">Loading...</span>' +
        '</div>' +
        '<p class="mt-2">Memuat data...</p>' +
        '</div>';
    
    // Load detail data via AJAX
    const ajaxUrl = '/simfoni/page/UK/ajax_modal_detail.php?opd_id=' + opdId + '&tahun_id=<?= $tahunId ?>';
    
    fetch(ajaxUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.getElementById('detailContent').innerHTML = data.html;
            } else {
                document.getElementById('detailContent').innerHTML = 
                    '<div class="alert alert-warning">' +
                    '<i class="fas fa-exclamation-triangle me-2"></i>' +
                    (data.error || 'Terjadi kesalahan saat memuat data.') +
                    '</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('detailContent').innerHTML = 
                '<div class="alert alert-danger">' +
                '<i class="fas fa-exclamation-triangle me-2"></i>' +
                'Terjadi kesalahan saat memuat data detail: ' + error.message +
                '</div>';
        });
}
</script>
