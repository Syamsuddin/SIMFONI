<?php
/**
 * Filename   : dataUmum.php (REFACTORED)
 * Deskripsi  : Input dan Edit Data Umum Unit Kearsipan - Versi Perbaikan
 * Dibuat oleh: syams ideris
 * Dibuat pada: 2025-07-31
 * Versi      : 2.0.0 (Refactored)
 * Path       : /page/UK/dataUmum.php
 * 
 * PERBAIKAN:
 * - Menggunakan foreign key user_id alih-alih nama_penanggung_jawab
 * - Menambahkan validasi yang lebih ketat
 * - Menggunakan prepared statements dengan error handling yang lebih baik
 * - Memisahkan logic ke dalam fungsi-fungsi terpisah
 * - Menggunakan view database untuk query yang lebih efisien
 */

require_once __DIR__ . '/../../lib/config.php';

// ========================================
// CONFIGURATION & INITIALIZATION
// ========================================

// Parameter dari session/URL (dalam implementasi nyata)
$tahun_id = $_GET['tahun_id'] ?? $_SESSION['tahun_id'] ?? 2;
$opd_id = $_GET['opd_id'] ?? $_SESSION['opd_id'] ?? 1;
$current_user_id = $_SESSION['user_id'] ?? 6; // Dari session login

$isSuccess = false;
$errorMsg = '';
$successMsg = '';

// ========================================
// HELPER FUNCTIONS
// ========================================

/**
 * Validasi input data UK
 */
function validateDataUK($data) {
    $errors = [];
    
    if (empty(trim($data['nama_unit'] ?? ''))) {
        $errors[] = 'Nama unit kearsipan wajib diisi';
    }
    
    if (!empty($data['tahun_arsip_inaktif_tertua'])) {
        $tahun = $data['tahun_arsip_inaktif_tertua'];
        if (!preg_match('/^\d{4}$/', $tahun) || $tahun < 1900 || $tahun > 2100) {
            $errors[] = 'Format tahun arsip inaktif tertua tidak valid (YYYY)';
        }
    }
    
    // Validasi nomor HP
    if (!empty($data['nomor_hp'])) {
        $hp = preg_replace('/[^0-9]/', '', $data['nomor_hp']);
        if (strlen($hp) < 10 || strlen($hp) > 15) {
            $errors[] = 'Format nomor HP tidak valid';
        }
    }
    
    // Validasi angka negatif
    $numericFields = [
        'jumlah_arsiparis', 'jumlah_pengelola_arsip', 'volume_arsip_inaktif',
        'jumlah_arsip_inaktif_terdaftar', 'jumlah_pengguna_arsip'
    ];
    
    foreach ($numericFields as $field) {
        if (isset($data[$field]) && $data[$field] < 0) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' tidak boleh negatif';
        }
    }
    
    return $errors;
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    return [
        'nama_unit' => trim($data['nama_unit'] ?? ''),
        'alamat_unit' => trim($data['alamat_unit'] ?? ''),
        'user_id' => intval($data['user_id'] ?? 0),
        'jumlah_arsiparis' => intval($data['jumlah_arsiparis'] ?? 0),
        'jumlah_pengelola_arsip' => intval($data['jumlah_pengelola_arsip'] ?? 0),
        'volume_arsip_inaktif' => intval($data['volume_arsip_inaktif'] ?? 0),
        'jumlah_arsip_inaktif_terdaftar' => intval($data['jumlah_arsip_inaktif_terdaftar'] ?? 0),
        'jumlah_pengguna_arsip' => intval($data['jumlah_pengguna_arsip'] ?? 0),
        'tahun_arsip_inaktif_tertua' => trim($data['tahun_arsip_inaktif_tertua'] ?? ''),
        'nama_narahubung' => trim($data['nama_narahubung'] ?? ''),
        'nomor_hp' => trim($data['nomor_hp'] ?? ''),
        'arsip_permanen' => trim($data['arsip_permanen'] ?? ''),
        'arsip_non_teks' => trim($data['arsip_non_teks'] ?? ''),
        'kebijakan_pemda' => trim($data['kebijakan_pemda'] ?? ''),
    ];
}

/**
 * Cek apakah user valid dan aktif
 */
function validateUser($conn, $user_id) {
    try {
        $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND status = 'aktif'");
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn() !== false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Ambil data UK berdasarkan OPD dan tahun
 */
function getDataUK($conn, $tahun_id, $opd_id) {
    try {
        // Menggunakan view yang sudah dibuat untuk query yang lebih efisien
        $stmt = $conn->prepare("
            SELECT * FROM v_data_umum_uk_lengkap 
            WHERE tahun_id = ? AND opd_id = ?
        ");
        $stmt->execute([$tahun_id, $opd_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error getting data UK: " . $e->getMessage());
        return null;
    }
}

/**
 * Ambil user berdasarkan ID
 */
function getUserById($conn, $user_id) {
    try {
        $stmt = $conn->prepare("
            SELECT id, nama_lengkap, username, email 
            FROM users 
            WHERE id = ? AND status = 'aktif'
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Ambil data OPD berdasarkan ID
 */
function getOPDById($conn, $opd_id) {
    try {
        $stmt = $conn->prepare("SELECT id, nama_opd, singkatan FROM opd WHERE id = ?");
        $stmt->execute([$opd_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Ambil data tahun berdasarkan ID
 */
function getTahunById($conn, $tahun_id) {
    try {
        $stmt = $conn->prepare("SELECT id, nama_tahun FROM tahun WHERE id = ?");
        $stmt->execute([$tahun_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Simpan atau update data UK
 */
function saveDataUK($conn, $data, $tahun_id, $opd_id) {
    try {
        $conn->beginTransaction();
        
        // Cek apakah data sudah ada
        $stmt = $conn->prepare("SELECT id FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
        $stmt->execute([$tahun_id, $opd_id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing) {
            // Update data yang sudah ada
            $sql = "
                UPDATE data_umum_uk SET 
                    nama_unit = ?, alamat_unit = ?, user_id = ?,
                    jumlah_arsiparis = ?, jumlah_pengelola_arsip = ?,
                    volume_arsip_inaktif = ?, jumlah_arsip_inaktif_terdaftar = ?,
                    jumlah_pengguna_arsip = ?, tahun_arsip_inaktif_tertua = ?,
                    nama_narahubung = ?, nomor_hp = ?, arsip_permanen = ?,
                    arsip_non_teks = ?, kebijakan_pemda = ?
                WHERE tahun_id = ? AND opd_id = ?
            ";
            
            $params = [
                $data['nama_unit'], $data['alamat_unit'], $data['user_id'],
                $data['jumlah_arsiparis'], $data['jumlah_pengelola_arsip'],
                $data['volume_arsip_inaktif'], $data['jumlah_arsip_inaktif_terdaftar'],
                $data['jumlah_pengguna_arsip'], $data['tahun_arsip_inaktif_tertua'],
                $data['nama_narahubung'], $data['nomor_hp'], $data['arsip_permanen'],
                $data['arsip_non_teks'], $data['kebijakan_pemda'],
                $tahun_id, $opd_id
            ];
            
            $message = 'Data UK berhasil diperbarui';
        } else {
            // Insert data baru
            $sql = "
                INSERT INTO data_umum_uk (
                    tahun_id, opd_id, nama_unit, alamat_unit, user_id,
                    jumlah_arsiparis, jumlah_pengelola_arsip,
                    volume_arsip_inaktif, jumlah_arsip_inaktif_terdaftar, 
                    jumlah_pengguna_arsip, tahun_arsip_inaktif_tertua,
                    nama_narahubung, nomor_hp, arsip_permanen, 
                    arsip_non_teks, kebijakan_pemda
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ";
            
            $params = [
                $tahun_id, $opd_id, $data['nama_unit'], $data['alamat_unit'], $data['user_id'],
                $data['jumlah_arsiparis'], $data['jumlah_pengelola_arsip'],
                $data['volume_arsip_inaktif'], $data['jumlah_arsip_inaktif_terdaftar'],
                $data['jumlah_pengguna_arsip'], $data['tahun_arsip_inaktif_tertua'],
                $data['nama_narahubung'], $data['nomor_hp'], $data['arsip_permanen'],
                $data['arsip_non_teks'], $data['kebijakan_pemda']
            ];
            
            $message = 'Data UK berhasil disimpan';
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        
        $conn->commit();
        return ['success' => true, 'message' => $message];
        
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollback();
        }
        error_log("Error saving data UK: " . $e->getMessage());
        return ['success' => false, 'message' => 'Gagal menyimpan data: ' . $e->getMessage()];
    }
}

// ========================================
// MAIN PROCESSING LOGIC
// ========================================

// Ambil data master untuk display
$currentUser = getUserById($conn, $current_user_id);
$opdData = getOPDById($conn, $opd_id);
$tahunData = getTahunById($conn, $tahun_id);

// Default values
$currentUserName = $currentUser ? $currentUser['nama_lengkap'] : 'User Tidak Ditemukan';
$namaOPD = $opdData ? $opdData['nama_opd'] : 'OPD Tidak Ditemukan';
$namaTahun = $tahunData ? $tahunData['nama_tahun'] : 'Tahun Tidak Ditemukan';

// Handle POST untuk simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    // Sanitize dan validasi input
    $inputData = sanitizeInput($_POST);
    $inputData['user_id'] = $current_user_id; // Force menggunakan user yang login
    
    $validationErrors = validateDataUK($inputData);
    
    if (empty($validationErrors)) {
        // Validasi user
        if (!validateUser($conn, $inputData['user_id'])) {
            $errorMsg = 'User tidak valid atau tidak aktif';
        } else {
            // Simpan data
            $result = saveDataUK($conn, $inputData, $tahun_id, $opd_id);
            
            if ($result['success']) {
                $isSuccess = true;
                $successMsg = $result['message'];
            } else {
                $errorMsg = $result['message'];
            }
        }
    } else {
        $errorMsg = implode('<br>', $validationErrors);
    }
}

// Ambil data UK yang sudah ada
$dataUK = getDataUK($conn, $tahun_id, $opd_id);

// ========================================
// RESPONSE DATA UNTUK AJAX (OPTIONAL)
// ========================================

// Jika request AJAX untuk mendapatkan data JSON
if (isset($_GET['ajax']) && $_GET['ajax'] === 'get_data') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $dataUK,
        'meta' => [
            'opd' => $opdData,
            'tahun' => $tahunData,
            'user' => $currentUser
        ]
    ]);
    exit;
}

?>

<!-- HTML dan styling tetap sama seperti sebelumnya -->
<style>
/* Input styling yang lebih jelas */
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

.form-control:hover:not(:focus), .form-select:hover:not(:focus) {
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

.alert {
    border-radius: 8px !important;
    border: none !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="material-icons align-middle me-2">error</i>
    <?= $errorMsg ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($successMsg): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="material-icons align-middle me-2">check_circle</i>
    <?= htmlspecialchars($successMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1000px;">
        <div class="bg-white p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1">
                        <i class="material-icons align-middle text-primary">folder_special</i> 
                        Data Umum Unit Kearsipan
                    </h3>
                    <p class="text-muted mb-0">
                        <?= htmlspecialchars($namaOPD) ?> - Tahun <?= htmlspecialchars($namaTahun) ?>
                    </p>
                </div>
                <div class="text-end">
                    <small class="text-muted">
                        Penanggung Jawab: <strong><?= htmlspecialchars($currentUserName) ?></strong>
                    </small>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="post" id="formDataUK" novalidate>
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="user_id" value="<?= $current_user_id ?>">
                        
                        <!-- Informasi Unit -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="material-icons align-middle me-1">business</i>
                                Informasi Unit
                            </h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Nama Unit Kearsipan</td>
                                        <td>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="nama_unit" 
                                                   value="<?= htmlspecialchars($dataUK['nama_unit'] ?? '') ?>" 
                                                   required
                                                   maxlength="100"
                                                   placeholder="Contoh: Unit Kearsipan Sekretariat Daerah">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Alamat Unit</td>
                                        <td>
                                            <textarea class="form-control" 
                                                      name="alamat_unit" 
                                                      rows="2"
                                                      maxlength="255"
                                                      placeholder="Alamat lengkap unit kearsipan"><?= htmlspecialchars($dataUK['alamat_unit'] ?? '') ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Penanggung Jawab</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="form-control-plaintext fw-bold text-primary">
                                                        <i class="material-icons align-middle me-1">person</i>
                                                        <?= htmlspecialchars($currentUserName) ?>
                                                    </div>
                                                    <small class="text-muted">
                                                        Otomatis menggunakan user yang sedang login
                                                        <?php if ($currentUser): ?>
                                                        <br>Username: <?= htmlspecialchars($currentUser['username']) ?>
                                                        <?php endif; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Data SDM -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="material-icons align-middle me-1">groups</i>
                                Data Sumber Daya Manusia
                            </h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Jumlah Arsiparis</td>
                                        <td>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="jumlah_arsiparis" 
                                                   min="0" 
                                                   max="9999"
                                                   value="<?= $dataUK['jumlah_arsiparis'] ?? 0 ?>"
                                                   placeholder="0">
                                            <small class="text-muted">Jumlah pegawai dengan jabatan arsiparis</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Pengelola Arsip</td>
                                        <td>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="jumlah_pengelola_arsip" 
                                                   min="0"
                                                   max="9999"
                                                   value="<?= $dataUK['jumlah_pengelola_arsip'] ?? 0 ?>"
                                                   placeholder="0">
                                            <small class="text-muted">Jumlah pegawai yang mengelola arsip</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Data Arsip -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="material-icons align-middle me-1">inventory_2</i>
                                Data Arsip
                            </h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Volume Arsip Inaktif</td>
                                        <td>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="volume_arsip_inaktif" 
                                                   min="0"
                                                   max="999999"
                                                   value="<?= $dataUK['volume_arsip_inaktif'] ?? 0 ?>"
                                                   placeholder="0">
                                            <small class="text-muted">Volume dalam satuan dokumen/berkas</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Arsip Inaktif Terdaftar</td>
                                        <td>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="jumlah_arsip_inaktif_terdaftar" 
                                                   min="0"
                                                   max="999999"
                                                   value="<?= $dataUK['jumlah_arsip_inaktif_terdaftar'] ?? 0 ?>"
                                                   placeholder="0">
                                            <small class="text-muted">Jumlah arsip yang sudah terdaftar resmi</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Pengguna Arsip</td>
                                        <td>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="jumlah_pengguna_arsip" 
                                                   min="0"
                                                   max="99999"
                                                   value="<?= $dataUK['jumlah_pengguna_arsip'] ?? 0 ?>"
                                                   placeholder="0">
                                            <small class="text-muted">Jumlah orang yang menggunakan layanan arsip</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tahun Arsip Inaktif Tertua</td>
                                        <td>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="tahun_arsip_inaktif_tertua" 
                                                   maxlength="4" 
                                                   pattern="[0-9]{4}"
                                                   placeholder="YYYY" 
                                                   value="<?= htmlspecialchars($dataUK['tahun_arsip_inaktif_tertua'] ?? '') ?>">
                                            <small class="text-muted">Format: YYYY (contoh: 2020)</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Kontak -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="material-icons align-middle me-1">contact_phone</i>
                                Informasi Kontak
                            </h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Nama Narahubung</td>
                                        <td>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="nama_narahubung" 
                                                   maxlength="100"
                                                   value="<?= htmlspecialchars($dataUK['nama_narahubung'] ?? '') ?>"
                                                   placeholder="Nama lengkap narahubung">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Nomor HP</td>
                                        <td>
                                            <input type="tel" 
                                                   class="form-control" 
                                                   name="nomor_hp" 
                                                   maxlength="20"
                                                   pattern="[0-9+\-\s]+"
                                                   value="<?= htmlspecialchars($dataUK['nomor_hp'] ?? '') ?>"
                                                   placeholder="Contoh: 0812-3456-7890">
                                            <small class="text-muted">Format: 08xx-xxxx-xxxx atau +62xxx</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="material-icons align-middle me-1">description</i>
                                Informasi Tambahan
                            </h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Arsip Permanen</td>
                                        <td>
                                            <textarea class="form-control" 
                                                      name="arsip_permanen" 
                                                      rows="3" 
                                                      maxlength="1000"
                                                      placeholder="Deskripsi jenis arsip permanen yang dikelola"><?= htmlspecialchars($dataUK['arsip_permanen'] ?? '') ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Arsip Non Teks</td>
                                        <td>
                                            <textarea class="form-control" 
                                                      name="arsip_non_teks" 
                                                      rows="3"
                                                      maxlength="1000" 
                                                      placeholder="Deskripsi arsip non teks (foto, video, audio, dll)"><?= htmlspecialchars($dataUK['arsip_non_teks'] ?? '') ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Kebijakan Pemda</td>
                                        <td>
                                            <textarea class="form-control" 
                                                      name="kebijakan_pemda" 
                                                      rows="3"
                                                      maxlength="1000" 
                                                      placeholder="Kebijakan pemerintah daerah terkait kearsipan"><?= htmlspecialchars($dataUK['kebijakan_pemda'] ?? '') ?></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg" id="btnSimpan">
                                <i class="material-icons align-middle">save</i> 
                                <?= $dataUK ? 'Perbarui Data' : 'Simpan Data' ?>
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
        <div class="modal-content text-center p-4">
            <div class="my-3">
                <div class="success-icon">
                    <i class="material-icons text-success" style="font-size: 64px;">check_circle</i>
                </div>
            </div>
            <h4 class="fw-bold mt-3 mb-2">Berhasil!</h4>
            <div class="mb-3 text-muted">Data Unit Kearsipan telah disimpan dengan baik.</div>
            <div class="d-flex justify-content-center gap-2 mb-2">
                <button type="button" class="btn btn-success px-4" id="btnOkeSukses">
                    <i class="material-icons align-middle me-1">check</i> OK
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('formDataUK');
    const btnSimpan = document.getElementById('btnSimpan');
    
    // Form submit handler dengan validasi
    form.addEventListener('submit', function(e) {
        // Reset previous validation
        form.classList.remove('was-validated');
        
        // Custom validation
        let isValid = true;
        const namaUnit = form.querySelector('[name="nama_unit"]');
        
        if (!namaUnit.value.trim()) {
            namaUnit.setCustomValidity('Nama unit kearsipan wajib diisi');
            isValid = false;
        } else {
            namaUnit.setCustomValidity('');
        }
        
        // Validasi tahun
        const tahunInput = form.querySelector('[name="tahun_arsip_inaktif_tertua"]');
        if (tahunInput.value && !/^\d{4}$/.test(tahunInput.value)) {
            tahunInput.setCustomValidity('Format tahun harus YYYY');
            isValid = false;
        } else {
            tahunInput.setCustomValidity('');
        }
        
        // Validasi nomor HP
        const hpInput = form.querySelector('[name="nomor_hp"]');
        if (hpInput.value) {
            const cleanHp = hpInput.value.replace(/[^0-9]/g, '');
            if (cleanHp.length < 10 || cleanHp.length > 15) {
                hpInput.setCustomValidity('Nomor HP harus 10-15 digit');
                isValid = false;
            } else {
                hpInput.setCustomValidity('');
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        // Loading state
        const originalText = btnSimpan.innerHTML;
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        
        // Jika validasi lolos, form akan submit normal
    });
    
    // Modal sukses
    <?php if ($isSuccess): ?>
        const modalSukses = new bootstrap.Modal(document.getElementById('modalSukses'));
        modalSukses.show();

        document.getElementById('btnOkeSukses').onclick = function() {
            modalSukses.hide();
            // Optional: redirect atau refresh
            window.location.reload();
        }
    <?php endif; ?>
    
    // Auto-format nomor HP
    const hpInput = document.querySelector('[name="nomor_hp"]');
    if (hpInput) {
        hpInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.startsWith('62')) {
                value = '+' + value;
            } else if (value.startsWith('0')) {
                // Format: 08xx-xxxx-xxxx
                if (value.length > 4) {
                    value = value.substring(0, 4) + '-' + value.substring(4);
                }
                if (value.length > 9) {
                    value = value.substring(0, 9) + '-' + value.substring(9);
                }
            }
            e.target.value = value;
        });
    }
    
    // Auto-uppercase tahun input
    const tahunInput = document.querySelector('[name="tahun_arsip_inaktif_tertua"]');
    if (tahunInput) {
        tahunInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 4);
        });
    }
});
</script>
