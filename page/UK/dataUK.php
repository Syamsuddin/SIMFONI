<?php
/**
 * Filename   : dataUK.php
 * Deskripsi  : Input dan Edit Data Umum Unit Kearsipan
 * Dibuat oleh: Diskominfo HSS
 * Dibuat pada: 2025-07-31
 * Versi      : 1.0.0
 * Path       : /page/UK/dataUK.php
 */

require_once __DIR__ . '/../../lib/config.php';

// Asumsi tahun_id dan opd_id (nanti bisa diambil dari session/parameter)
$tahun_id = 2;
$opd_id = 1;

$isSuccess = false;
$errorMsg = '';

// Cek apakah ada parameter success dari redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $isSuccess = true;
}

// Handler POST untuk simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'save') {
        try {
            $nama_unit = trim($_POST['nama_unit'] ?? '');
            $alamat_unit = trim($_POST['alamat_unit'] ?? '');
            $nama_penanggung_jawab = trim($_POST['nama_penanggung_jawab'] ?? '');
            $jumlah_arsiparis = intval($_POST['jumlah_arsiparis'] ?? 0);
            $jumlah_pengelola_arsip = intval($_POST['jumlah_pengelola_arsip'] ?? 0);
            $volume_arsip_inaktif = intval($_POST['volume_arsip_inaktif'] ?? 0);
            $jumlah_arsip_inaktif_terdaftar = intval($_POST['jumlah_arsip_inaktif_terdaftar'] ?? 0);
            $jumlah_pengguna_arsip = intval($_POST['jumlah_pengguna_arsip'] ?? 0);
            $tahun_arsip_inaktif_tertua = trim($_POST['tahun_arsip_inaktif_tertua'] ?? '');
            $nama_narahubung = trim($_POST['nama_narahubung'] ?? '');
            $nomor_hp = trim($_POST['nomor_hp'] ?? '');
            $arsip_permanen = trim($_POST['arsip_permanen'] ?? '');
            $arsip_non_teks = trim($_POST['arsip_non_teks'] ?? '');
            $kebijakan_pemda = trim($_POST['kebijakan_pemda'] ?? '');
            
            // Validasi input wajib
            if (empty($nama_unit)) {
                throw new Exception('Nama unit wajib diisi!');
            }
            
            $conn->beginTransaction();
            
            // Cek apakah data sudah ada (berdasarkan tahun_id dan opd_id)
            $stmt = $conn->prepare("SELECT id FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
            $stmt->execute([$tahun_id, $opd_id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existing) {
                // Update data yang sudah ada
                $stmt = $conn->prepare("
                    UPDATE data_umum_uk SET 
                        nama_unit = ?, alamat_unit = ?, nama_penanggung_jawab = ?,
                        jumlah_arsiparis = ?, jumlah_pengelola_arsip = ?,
                        volume_arsip_inaktif = ?, jumlah_arsip_inaktif_terdaftar = ?,
                        jumlah_pengguna_arsip = ?, tahun_arsip_inaktif_tertua = ?,
                        nama_narahubung = ?, nomor_hp = ?, arsip_permanen = ?,
                        arsip_non_teks = ?, kebijakan_pemda = ?
                    WHERE tahun_id = ? AND opd_id = ?
                ");
                $stmt->execute([
                    $nama_unit, $alamat_unit, $nama_penanggung_jawab,
                    $jumlah_arsiparis, $jumlah_pengelola_arsip,
                    $volume_arsip_inaktif, $jumlah_arsip_inaktif_terdaftar,
                    $jumlah_pengguna_arsip, $tahun_arsip_inaktif_tertua,
                    $nama_narahubung, $nomor_hp, $arsip_permanen,
                    $arsip_non_teks, $kebijakan_pemda,
                    $tahun_id, $opd_id
                ]);
                $msg = 'Data UK berhasil diupdate';
            } else {
                // Insert data baru
                $stmt = $conn->prepare("
                    INSERT INTO data_umum_uk (
                        tahun_id, opd_id, nama_unit, alamat_unit, 
                        nama_penanggung_jawab, jumlah_arsiparis, jumlah_pengelola_arsip,
                        volume_arsip_inaktif, jumlah_arsip_inaktif_terdaftar, 
                        jumlah_pengguna_arsip, tahun_arsip_inaktif_tertua,
                        nama_narahubung, nomor_hp, arsip_permanen, 
                        arsip_non_teks, kebijakan_pemda
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $tahun_id, $opd_id, $nama_unit, $alamat_unit,
                    $nama_penanggung_jawab, $jumlah_arsiparis, $jumlah_pengelola_arsip,
                    $volume_arsip_inaktif, $jumlah_arsip_inaktif_terdaftar,
                    $jumlah_pengguna_arsip, $tahun_arsip_inaktif_tertua,
                    $nama_narahubung, $nomor_hp, $arsip_permanen,
                    $arsip_non_teks, $kebijakan_pemda
                ]);
                $msg = 'Data UK berhasil disimpan';
            }
            
            $conn->commit();
            $isSuccess = true;
            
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

// Ambil data UK yang sudah ada (jika ada)
$dataUK = null;
try {
    $stmt = $conn->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
    $stmt->execute([$tahun_id, $opd_id]);
    $dataUK = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data: ' . $e->getMessage();
}

// Ambil nama OPD untuk display
$namaOPD = '';
try {
    $stmt = $conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opd_id]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaOPD = $opd ? $opd['nama_opd'] : 'OPD Tidak Ditemukan';
} catch (Exception $e) {
    $namaOPD = 'Error';
}

// Ambil nama tahun untuk display
$namaTahun = '';
try {
    $stmt = $conn->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahun ? $tahun['nama_tahun'] : 'Tahun Tidak Ditemukan';
} catch (Exception $e) {
    $namaTahun = 'Error';
}
?>

<style>
/* Input styling yang lebih jelas */
.form-control {
    border: 2px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
}

.form-control:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    outline: none !important;
}

.form-control:hover:not(:focus) {
    border-color: #9ca3af !important;
}

/* Label styling */
.table td {
    vertical-align: middle !important;
    padding: 12px 8px !important;
    border: none !important;
}

.table td:first-child {
    text-align: right !important;
    font-weight: 500 !important;
    color: #374151 !important;
    width: 30% !important;
    padding-right: 15px !important;
}

.table td:first-child::after {
    content: " :" !important;
}

.table {
    margin-bottom: 0 !important;
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1000px;">
        <div class="bg-white p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1"><i class="material-icons align-middle text-primary">folder_special</i> Data Umum Unit Kearsipan</h3>
                    <p class="text-muted mb-0"><?= htmlspecialchars($namaOPD) ?> - Tahun <?= htmlspecialchars($namaTahun) ?></p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="post" id="formDataUK">
                        <input type="hidden" name="action" value="save">
                        
                        <!-- Informasi Unit -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Informasi Unit</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Nama Unit Kearsipan</td>
                                        <td><input type="text" class="form-control" name="nama_unit" value="<?= htmlspecialchars($dataUK['nama_unit'] ?? '') ?>" required></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat Unit</td>
                                        <td><textarea class="form-control" name="alamat_unit" rows="2"><?= htmlspecialchars($dataUK['alamat_unit'] ?? '') ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Penanggung Jawab</td>
                                        <td><input type="text" class="form-control" name="nama_penanggung_jawab" value="<?= htmlspecialchars($dataUK['nama_penanggung_jawab'] ?? '') ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Data SDM -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Data Sumber Daya Manusia</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Jumlah Arsiparis</td>
                                        <td><input type="number" class="form-control" name="jumlah_arsiparis" min="0" value="<?= $dataUK['jumlah_arsiparis'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Pengelola Arsip</td>
                                        <td><input type="number" class="form-control" name="jumlah_pengelola_arsip" min="0" value="<?= $dataUK['jumlah_pengelola_arsip'] ?? 0 ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Data Arsip -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Data Arsip</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Volume Arsip Inaktif</td>
                                        <td><input type="number" class="form-control" name="volume_arsip_inaktif" min="0" value="<?= $dataUK['volume_arsip_inaktif'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Arsip Inaktif Terdaftar</td>
                                        <td><input type="number" class="form-control" name="jumlah_arsip_inaktif_terdaftar" min="0" value="<?= $dataUK['jumlah_arsip_inaktif_terdaftar'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Pengguna Arsip</td>
                                        <td><input type="number" class="form-control" name="jumlah_pengguna_arsip" min="0" value="<?= $dataUK['jumlah_pengguna_arsip'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Tahun Arsip Inaktif Tertua</td>
                                        <td><input type="text" class="form-control" name="tahun_arsip_inaktif_tertua" maxlength="4" placeholder="YYYY" value="<?= htmlspecialchars($dataUK['tahun_arsip_inaktif_tertua'] ?? '') ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Kontak -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Kontak</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Nama Narahubung</td>
                                        <td><input type="text" class="form-control" name="nama_narahubung" value="<?= htmlspecialchars($dataUK['nama_narahubung'] ?? '') ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Nomor HP</td>
                                        <td><input type="text" class="form-control" name="nomor_hp" value="<?= htmlspecialchars($dataUK['nomor_hp'] ?? '') ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Informasi Tambahan</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Arsip Permanen</td>
                                        <td><textarea class="form-control" name="arsip_permanen" rows="3" placeholder="Deskripsi arsip permanen"><?= htmlspecialchars($dataUK['arsip_permanen'] ?? '') ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Arsip Non Teks</td>
                                        <td><textarea class="form-control" name="arsip_non_teks" rows="3" placeholder="Deskripsi arsip non teks"><?= htmlspecialchars($dataUK['arsip_non_teks'] ?? '') ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Kebijakan Pemda</td>
                                        <td><textarea class="form-control" name="kebijakan_pemda" rows="3" placeholder="Kebijakan terkait kearsipan"><?= htmlspecialchars($dataUK['kebijakan_pemda'] ?? '') ?></textarea></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg" id="btnSimpan">
                                <i class="material-icons align-middle">save</i> <?= $dataUK ? 'Update Data' : 'Simpan Data' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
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
            <div class="mb-3 text-muted">Data Unit Kearsipan telah disimpan.</div>
            <div class="d-flex justify-content-center gap-2 mb-2">
                <button type="button" class="btn btn-success px-4" id="btnOkeSukses">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form submit handler
    document.getElementById('formDataUK').addEventListener('submit', function(e) {
        let btnSimpan = document.getElementById('btnSimpan');
        let originalText = btnSimpan.innerHTML;
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
        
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
});
</script>
