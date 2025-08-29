<?php
/**
 * SIMFONI - RHASUK.php
 * 
 * Unit Kearsipan module - RHASUK.
 * 
 * @filename    RHASUK.php
 * @description Unit Kearsipan module - RHASUK (UK Implementation)
 * @author      Syams
 * @created     August 12, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Prevent any output before HTML
if (!ob_get_level()) {
    ob_start();
}

// File ini di-include dari RHAS.php
// Variables yang tersedia: $pdo, $auth, $userContext

require_once __DIR__ . '/../../lib/system_context.php';

// Gunakan $pdo yang sudah tersedia dari router
$conn = $pdo;

// Initialize variables to prevent undefined variable warnings
$tahun_id = $_GET['tahun_id'] ?? $_SESSION['tahun_id'] ?? 2;
$opd_id = $_GET['opd_id'] ?? $_SESSION['opd_id'] ?? 1;
$isSuccess = false;
$errorMsg = '';
$successMsg = '';
$namaOPD = '';
$namaTahun = '';
$namaUser = '';
$hasilEvaluasi = [];
$statusSubmitRHAS = false;

// Session validation - sama seperti evaluasiMandiriUK.php
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_context'])) {
    // Clear output buffer before redirect
    if (ob_get_level()) {
        ob_end_clean();
    }
    header('Location: /simfoni/page/auth/login.php?error=session_expired');
    exit;
}

$user_id = $_SESSION['user_id'];

// Debug admin mode context
if (isset($userContext['is_admin_mode']) && $userContext['is_admin_mode']) {
    // echo "<!-- DEBUG ADMIN MODE: Context switched - Original user context: " . print_r($userContext, true) . " -->";
}

// Validasi koneksi database dan tahun aktif
if (!$conn) {
    $errorMsg = 'Koneksi database tidak tersedia.';
    // Don't exit here, let the page show error message
}

// Get tahun_id from user context or database - dengan fallback yang aman
$tahun_id = $userContext['tahun_id'] ?? null;
if (!$tahun_id) {
    // Fallback: ambil tahun aktif dari database
    $stmt = $pdo->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
    $stmt->execute();
    $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
    $tahun_id = $tahun_aktif ? $tahun_aktif['id'] : 2; // Default fallback
}

if (!$tahun_id) {
    $errorMsg = 'Tidak ada tahun evaluasi yang aktif. Hubungi administrator.';
}

// Initialize variables
$isSuccess = false;
$errorMsg = '';
$successMsg = '';

// Get user's OPD information
$opd_id = null;
$namaOPD = 'Unknown OPD';
$namaTahun = 'Unknown Year';
$namaUser = 'Unknown User';

try {
    // Get OPD from user context or user assignments
    if (isset($userContext['opd_id'])) {
        $opd_id = $userContext['opd_id'];
    } else {
        // Fallback: get from user_opd_assignments
        $stmt = $conn->prepare("
            SELECT opd_id FROM user_opd_assignments 
            WHERE user_id = ? AND tahun_id = ? 
            LIMIT 1
        ");
        $stmt->execute([$user_id, $tahun_id]);
        $assignment = $stmt->fetch(PDO::FETCH_ASSOC);
        $opd_id = $assignment ? $assignment['opd_id'] : 1; // Default fallback
    }
    
    // Get OPD, tahun, and user information
    $stmt = $conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opd_id]);
    $opdData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaOPD = $opdData ? $opdData['nama_opd'] : 'OPD Tidak Ditemukan';
    
    $stmt = $conn->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahunData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahunData ? $tahunData['nama_tahun'] : 'Tahun Tidak Ditemukan';
    
    $stmt = $conn->prepare("SELECT nama_lengkap FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaUser = $userData ? $userData['nama_lengkap'] : 'User Tidak Ditemukan';
    
} catch (Exception $e) {
    $namaOPD = 'Error';
    $namaTahun = 'Error';
    $namaUser = 'Error';
}

$isSuccess = false;
$errorMsg = '';
$successMsg = '';

// Handler untuk submit RHAS - Sekarang hanya validasi dan konfirmasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'submit_rhas') {
        try {
            // Validasi: cek apakah evaluasi mandiri sudah diisi untuk OPD ini
            $stmt = $conn->prepare("
                SELECT COUNT(*) as total_dijawab 
                FROM jawaban_evaluasi je
                JOIN instrumen i ON je.instrumen_id = i.id
                WHERE je.tahun_id = ? 
                AND je.user_id IN (
                    SELECT uoa.user_id 
                    FROM user_opd_assignments uoa 
                    WHERE uoa.opd_id = ? 
                    AND uoa.tahun_id = ?
                    AND uoa.role_in_opd = 'penanggungjawab_uk'
                )
                AND i.tipe = 'uk' AND i.aktif = 1 
                AND je.skor_mandiri IS NOT NULL
            ");
            $stmt->execute([$tahun_id, $opd_id, $tahun_id]);
            $validasi = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($validasi['total_dijawab'] == 0) {
                throw new Exception('RHAS tidak dapat dihasilkan karena evaluasi mandiri belum diisi.');
            }
            
            $isSuccess = true;
            $successMsg = 'RHAS Unit Kearsipan berhasil dibuat dari ' . $validasi['total_dijawab'] . ' jawaban evaluasi mandiri. Silakan cetak atau export PDF.';
            
        } catch (Exception $e) {
            $errorMsg = 'Error membuat RHAS: ' . $e->getMessage();
        }
    }
}

// Ambil data OPD dan tahun
try {
    $stmt = $conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opd_id]);
    $opdData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaOPD = $opdData ? $opdData['nama_opd'] : 'OPD Tidak Ditemukan';
    
    $stmt = $conn->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahunData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahunData ? $tahunData['nama_tahun'] : 'Tahun Tidak Ditemukan';
    
    $stmt = $conn->prepare("SELECT nama_lengkap FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaUser = $userData ? $userData['nama_lengkap'] : 'User Tidak Ditemukan';
    
} catch (Exception $e) {
    $namaOPD = 'Error';
    $namaTahun = 'Error';
    $namaUser = 'Error';
}

// Ambil data hasil evaluasi mandiri yang sudah diisi
$hasilEvaluasi = [];
try {
    // Debug info untuk troubleshooting
    // echo "<!-- DEBUG QUERY: tahun_id=$tahun_id, opd_id=$opd_id, user_id=$user_id -->";
    
    // Query mapping untuk RHAS:
    // Ambil jawaban dari user yang bertanggung jawab untuk OPD ini
    // - i.pernyataan        -> Kolom "ASPEK/PERNYATAAN" 
    // - pj.deskripsi        -> Kolom "KONDISI FAKTUAL"
    // - je.skor_mandiri     -> Kolom "LEVEL" (untuk RHAS)
    // - je.catatan_review_mandiri -> Kolom "CATATAN TIM PENGAWAS"
    $sql = "
        SELECT 
            i.id,
            i.kode,
            i.aspek,
            i.sub_aspek,  
            i.pernyataan,
            i.definisi,
            je.skor_mandiri,
            je.skor_review_mandiri,
            je.catatan_review_mandiri,
            pj.label,
            pj.deskripsi,
            pj.nilai,
            je.updated_at as tanggal_jawab,
            u.nama_lengkap as evaluator_name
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
        LEFT JOIN pilihan_jawaban pj ON pj.instrumen_id = i.id 
            AND pj.nilai = je.skor_mandiri
        LEFT JOIN users u ON je.user_id = u.id
        WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
        ORDER BY i.urutan ASC, i.kode ASC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tahun_id, $opd_id, $tahun_id, $tahun_id]);
    $hasilEvaluasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Debug info untuk hasil query
    // echo "<!-- DEBUG: Found " . count($hasilEvaluasi) . " results -->";
    
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data evaluasi: ' . $e->getMessage();
}

// Group hasil evaluasi berdasarkan aspek
$grupHasil = [];
foreach ($hasilEvaluasi as $hasil) {
    $aspek = $hasil['aspek'] ?: 'Lainnya';
    $subAspek = $hasil['sub_aspek'] ?: 'Umum';
    $grupHasil[$aspek][$subAspek][] = $hasil;
}

// Hitung statistik
$totalInstrumen = count($hasilEvaluasi);
$sudahDijawab = 0;
$totalSkor = 0;

foreach ($hasilEvaluasi as $hasil) {
    if ($hasil['skor_mandiri'] !== null) {
        $sudahDijawab++;
        $totalSkor += intval($hasil['skor_mandiri']);
    }
}

$persentaseKelengkapan = $totalInstrumen > 0 ? ($sudahDijawab / $totalInstrumen) * 100 : 0;

// Cek kelengkapan evaluasi mandiri untuk validasi
// Tidak perlu tabel rhas_status karena RHAS hanya merangkum data
$statusSubmitRHAS = false;
foreach ($hasilEvaluasi as $hasil) {
    if ($hasil['skor_mandiri'] !== null) {
        $statusSubmitRHAS = true;
        break;
    }
}
?>

<!-- CSS includes handled by parent page when included -->
<!--
<link rel="stylesheet" href="../../inc/css/simfoni.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
-->

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" class="no-print"></button>
</div>
<?php endif; ?>

<?php if ($isSuccess): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($successMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" class="no-print"></button>
</div>
<?php endif; ?>

<main class="py-4 px-4">
    <section class="w-100" style="max-width: 1200px; margin: 0 auto;">
        
        <!-- Toolbar -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h3 class="mb-1">
                    <i class="material-icons align-middle text-primary">description</i> 
                    Risalah Hasil Audit Kearsipan Internal Sementara (RHAS)
                </h3>
                <p class="text-muted mb-0">Laporan Sementara Hasil Evaluasi dari Data Evaluasi Mandiri</p>
            </div>
            <div class="btn-group">
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i class="material-icons align-middle">print</i> Cetak
                </button>
                <button class="btn btn-outline-success" onclick="exportPDF()">
                    <i class="material-icons align-middle">picture_as_pdf</i> Export PDF
                </button>
            </div>
        </div>

        <!-- Statistik Ringkas -->
            <div class="statistik-box uk" style="padding: 15px 20px;">
                <div class="row text-center" style="margin: 0;">
                    <div class="col-md-3" style="padding: 8px 0;">
                        <div class="h4" style="margin: 0 0 2px 0; line-height: 1.2;"><?= $totalInstrumen ?></div>
                        <small style="line-height: 1.1;">Total Instrumen</small>
                    </div>
                    <div class="col-md-3" style="padding: 8px 0;">
                        <div class="h4" style="margin: 0 0 2px 0; line-height: 1.2;"><?= $sudahDijawab ?></div>
                        <small style="line-height: 1.1;">Sudah Dijawab</small>
                    </div>
                    <div class="col-md-3" style="padding: 8px 0;">
                        <div class="h4" style="margin: 0 0 2px 0; line-height: 1.2;"><?= $totalSkor ?></div>
                        <small style="line-height: 1.1;">Total Skor</small>
                    </div>
                    <div class="col-md-3" style="padding: 8px 0;">
                        <div class="h4" style="margin: 0 0 2px 0; line-height: 1.2;"><?= number_format($persentaseKelengkapan, 1) ?>%</div>
                        <small style="line-height: 1.1;">Kelengkapan</small>
                    </div>
                </div>
                <?php if ($sudahDijawab > 0): ?>
                <hr style="margin: 12px 0 8px 0; border-color: rgba(255,255,255,0.3);">
                <div class="text-center" style="margin: 0;">
                    <small class="opacity-75" style="line-height: 1.1;">
                        <i class="material-icons align-middle" style="font-size: 16px;">schedule</i>
                        Data diambil dari Evaluasi Mandiri yang telah diisi
                    </small>
                </div>
                <?php endif; ?>
            </div>

        <!-- RHAS Document -->
        <div class="rhas-container">
            
            <!-- Header Document -->
            <div class="rhas-header">
                <h3>RHAS</h3>
                <div class="rhas-title">RISALAH HASIL AUDIT KEARSIPAN INTERNAL SEMENTARA</div>
                <div class="rhas-subtitle"><?= strtoupper(htmlspecialchars($namaOPD)) ?></div>
                <div class="rhas-subtitle">TAHUN AUDIT <?= htmlspecialchars($namaTahun) ?></div>
            </div>

            <!-- Tabel Hasil Evaluasi -->
            
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">NO</th>
                            <!-- instrumen.pernyataan -->
                            <th width="35%">ASPEK/PERNYATAAN</th>
                            <!-- pilihan_jawaban.deskripsi -->
                            <th width="25%">KONDISI FAKTUAL</th>
                            <!-- jawaban_evaluasi.skor_mandiri (RHAS) / skor_final (LAKI) -->
                            <th width="10%">LEVEL</th>
                            <!-- jawaban_evaluasi.catatan_review_mandiri -->
                            <th width="25%">CATATAN TIM PENGAWAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $aspekNo = 1;
                        foreach ($grupHasil as $namaAspek => $subAspekList): 
                        ?>
                        <tr class="table-secondary">
                            <td><strong><?= $aspekNo ?>.</strong></td>
                            <td colspan="4"><strong><?= strtoupper(htmlspecialchars($namaAspek)) ?></strong></td>
                        </tr>
                        
                        <?php 
                        $subAspekNo = 1;
                        foreach ($subAspekList as $namaSubAspek => $instrumenList): 
                        ?>
                        <tr class="table-info">
                            <td><strong><?= $aspekNo ?>.<?= $subAspekNo ?>.</strong></td>
                            <td colspan="4"><strong><?= strtoupper(htmlspecialchars($namaSubAspek)) ?></strong></td>
                        </tr>
                        
                        <?php 
                        $instrumenNo = 1;
                        foreach ($instrumenList as $instrumen): 
                        ?>
                        <tr>
                            <td><?= $instrumenNo ?>.</td>
                            <td><?= htmlspecialchars($instrumen['pernyataan']) ?></td>
                            <td>
                                <?php if ($instrumen['deskripsi']): ?>
                                    <?= htmlspecialchars($instrumen['deskripsi']) ?>
                                <?php elseif ($instrumen['skor_mandiri'] !== null): ?>
                                    <span class="text-success">Telah dijawab pada evaluasi mandiri</span>
                                <?php else: ?>
                                    <span class="text-muted">Belum dijawab</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($instrumen['skor_mandiri'] !== null): ?>
                                    <span class="level-badge level-<?= $instrumen['skor_mandiri'] ?>">
                                        <?= $instrumen['skor_mandiri'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($instrumen['catatan_review_mandiri']): ?>
                                    <?= htmlspecialchars($instrumen['catatan_review_mandiri']) ?>
                                <?php else: ?>
                                    <span class="text-muted">Belum ada catatan dari auditor</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php 
                        $instrumenNo++;
                        endforeach; 
                        $subAspekNo++;
                        endforeach; 
                        $aspekNo++;
                        endforeach; 
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Tanda Tangan -->
            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="text-center">
                        <p class="mb-1">Menyetujui,</p>
                        <p class="mb-4">Kepala Unit Kearsipan</p>
                        <div style="height: 80px;"></div>
                        <p class="mb-0 fw-bold text-decoration-underline">(Nama Kepala Unit Kearsipan)</p>
                        <p class="mb-0 small text-muted">NIP. ________________________</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-center">
                        <p class="mb-1">Kandangan, <?= date('d') . ' ' . 
                            ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                             'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][date('n')] . 
                            ' ' . date('Y') ?></p>
                        <p class="mb-4">Ketua Tim Pengawas Kearsipan</p>
                        <div style="height: 80px;"></div>
                        <p class="mb-0 fw-bold text-decoration-underline">(Nama Ketua Tim Pengawas)</p>
                        <p class="mb-0 small text-muted">NIP. ________________________</p>
                    </div>
                </div>
            </div> 
        </div>

        <!-- Submit Section (Non-Print) -->
            <div class="no-print mt-4 pt-4 border-top">
                <div class="alert alert-success text-center">
                    <i class="material-icons align-middle">check_circle</i>
                    <strong>RHAS Unit Kearsipan</strong><br>
                    Data diambil dari <?= $sudahDijawab ?> jawaban evaluasi mandiri dengan total skor <?= $totalSkor ?>.
                    <br><small class="text-muted mt-2 d-block">
                        <i class="material-icons align-middle" style="font-size: 14px;">info</i>
                        RHAS dapat dicetak atau di-export PDF kapan saja. Tidak ada data yang disimpan secara terpisah.
                    </small>
                </div>
                
                <div class="text-center mt-3">
                    <div class="btn-group">
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="material-icons align-middle">print</i> Cetak RHAS
                        </button>
                        <button class="btn btn-success" onclick="exportPDF()">
                            <i class="material-icons align-middle">picture_as_pdf</i> Export PDF
                        </button>
                        <a href="evaluasiMandiri.php?tahun_id=<?= $tahun_id ?>" class="btn btn-outline-secondary">
                            <i class="material-icons align-middle">edit</i> Edit Evaluasi Mandiri
                        </a>
                    </div>
                </div>
            </div>

    </section>
</main>

<script>
function exportPDF() {
    // Hide non-print elements
    document.querySelectorAll('.no-print').forEach(el => el.style.display = 'none');
    
    // Print to PDF
    window.print();
    
    // Show non-print elements back
    setTimeout(() => {
        document.querySelectorAll('.no-print').forEach(el => el.style.display = '');
    }, 1000);
}

// Auto-save catatan
let autoSaveTimer;
document.getElementById('catatan_rhas')?.addEventListener('input', function() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
        // Implement auto-save functionality if needed
        console.log('Auto-saving...');
    }, 2000);
});
</script>
