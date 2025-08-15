<?php
/**
 * SIMFONI - dataUmum.php
 * 
 * Unit Pengolah module - dataUmum.
 * 
 * @filename    dataUmum.php
 * @description Unit Pengolah module - dataUmum
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Initialize auth system  
$auth = new RoleBasedAuth($db);
$auth->requireAuth();
$auth->requireRole(['PJ_UP', 'ADMIN']);

$user_context = $auth->getCurrentUserContext();
$current_opd_id = $auth->getCurrentOPDId();

// Handle form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'save_data_umum') {
            $data = [
                'opd_id' => $current_opd_id,
                'nama_up' => $_POST['nama_up'] ?? '',
                'alamat' => $_POST['alamat'] ?? '',
                'telepon' => $_POST['telepon'] ?? '',
                'email' => $_POST['email'] ?? '',
                'website' => $_POST['website'] ?? '',
                'kepala_up' => $_POST['kepala_up'] ?? '',
                'nip_kepala' => $_POST['nip_kepala'] ?? '',
                'jumlah_pegawai' => (int)($_POST['jumlah_pegawai'] ?? 0),
                'status' => 'aktif',
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Check if data exists
            $stmt = $db->prepare("SELECT id FROM unit_pengolah WHERE opd_id = ?");
            $stmt->execute([$current_opd_id]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Update existing data
                $stmt = $db->prepare("
                    UPDATE unit_pengolah SET 
                    nama_up=?, alamat=?, telepon=?, email=?, website=?, 
                    kepala_up=?, nip_kepala=?, jumlah_pegawai=?, updated_at=?
                    WHERE opd_id=?
                ");
                $stmt->execute([
                    $data['nama_up'], $data['alamat'], $data['telepon'], 
                    $data['email'], $data['website'], $data['kepala_up'], 
                    $data['nip_kepala'], $data['jumlah_pegawai'], 
                    $data['updated_at'], $current_opd_id
                ]);
                $message = "Data Unit Pengolah berhasil diperbarui!";
            } else {
                // Insert new data
                $stmt = $db->prepare("
                    INSERT INTO unit_pengolah 
                    (opd_id, nama_up, alamat, telepon, email, website, kepala_up, nip_kepala, jumlah_pegawai, status, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)
                ");
                $stmt->execute([
                    $data['opd_id'], $data['nama_up'], $data['alamat'], 
                    $data['telepon'], $data['email'], $data['website'], 
                    $data['kepala_up'], $data['nip_kepala'], $data['jumlah_pegawai'], 
                    $data['status'], $data['updated_at']
                ]);
                $message = "Data Unit Pengolah berhasil disimpan!";
            }
            
            // Log activity
            $auth->logActivity('data_update', "Updated Unit Pengolah data for OPD ID: $current_opd_id");
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get existing data
$up_data = null;
try {
    $stmt = $db->prepare("
        SELECT up.*, o.nama_opd 
        FROM unit_pengolah up 
        JOIN opd o ON up.opd_id = o.id 
        WHERE up.opd_id = ?
    ");
    $stmt->execute([$current_opd_id]);
    $up_data = $stmt->fetch();
} catch (Exception $e) {
    $error = "Error loading data: " . $e->getMessage();
}
?>

<style>
.up-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.form-section {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}

.form-section h6 {
    color: #495057;
    border-bottom: 2px solid #dee2e6;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

.required-field {
    color: #dc3545;
}
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="up-header">
        <div class="d-flex align-items-center">
            <i class="bi bi-building me-3" style="font-size: 2rem;"></i>
            <div>
                <h4 class="mb-1">Data Umum Unit Pengolah</h4>
                <p class="mb-0">
                    <?= htmlspecialchars($user_context['opd_nama']) ?> | 
                    PJ: <?= htmlspecialchars($user_context['nama_lengkap']) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Messages -->
    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Data UP -->
    <form method="POST">
        <input type="hidden" name="action" value="save_data_umum">
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Informasi Dasar -->
                <div class="form-section">
                    <h6><i class="bi bi-info-circle me-2"></i>Informasi Dasar Unit Pengolah</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Unit Pengolah <span class="required-field">*</span></label>
                            <input type="text" class="form-control" name="nama_up" required
                                   value="<?= htmlspecialchars($up_data['nama_up'] ?? '') ?>"
                                   placeholder="Nama lengkap Unit Pengolah">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Pegawai</label>
                            <input type="number" class="form-control" name="jumlah_pegawai" min="0"
                                   value="<?= $up_data['jumlah_pegawai'] ?? '' ?>"
                                   placeholder="Total pegawai">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="3"
                                  placeholder="Alamat lengkap Unit Pengolah"><?= htmlspecialchars($up_data['alamat'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="form-section">
                    <h6><i class="bi bi-telephone me-2"></i>Informasi Kontak</h6>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="tel" class="form-control" name="telepon"
                                   value="<?= htmlspecialchars($up_data['telepon'] ?? '') ?>"
                                   placeholder="Nomor telepon">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                   value="<?= htmlspecialchars($up_data['email'] ?? '') ?>"
                                   placeholder="alamat@email.com">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Website</label>
                            <input type="url" class="form-control" name="website"
                                   value="<?= htmlspecialchars($up_data['website'] ?? '') ?>"
                                   placeholder="https://website.com">
                        </div>
                    </div>
                </div>

                <!-- Pimpinan -->
                <div class="form-section">
                    <h6><i class="bi bi-person-badge me-2"></i>Pimpinan Unit Pengolah</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Kepala UP</label>
                            <input type="text" class="form-control" name="kepala_up"
                                   value="<?= htmlspecialchars($up_data['kepala_up'] ?? '') ?>"
                                   placeholder="Nama lengkap Kepala UP">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIP Kepala UP</label>
                            <input type="text" class="form-control" name="nip_kepala"
                                   value="<?= htmlspecialchars($up_data['nip_kepala'] ?? '') ?>"
                                   placeholder="NIP Kepala UP">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="form-section">
                    <h6><i class="bi bi-info-square me-2"></i>Informasi Status</h6>
                    
                    <?php if ($up_data): ?>
                        <div class="mb-3">
                            <small class="text-muted">Terakhir diperbarui:</small><br>
                            <strong><?= date('d M Y, H:i', strtotime($up_data['updated_at'])) ?></strong>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Status:</small><br>
                            <span class="badge bg-success">Aktif</span>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Data UP belum tersedia. Silakan lengkapi form untuk menyimpan data.
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Data
                        </button>
                        <a href="?page=beranda" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="form-section">
                    <h6><i class="bi bi-question-circle me-2"></i>Bantuan</h6>
                    <small class="text-muted">
                        <ul class="ps-3">
                            <li>Data yang sudah disimpan dapat diubah kapan saja</li>
                            <li>Field bertanda * wajib diisi</li>
                            <li>Data ini akan digunakan untuk laporan dan audit</li>
                        </ul>
                    </small>
                </div>
            </div>
        </div>
    </form>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
