<?php
/**
 * SIMFONI - data_umum_up.php (Form Module)
 * 
 * Form untuk Data Umum Unit Pengolah
 * Dipanggil secara dinamis oleh dataEvaluasi.php
 */

// Validasi parameter - support both POST and GET
$kode_opd = $_POST['kode_opd'] ?? $_GET['kode_opd'] ?? null;
$tahun = $_POST['tahun'] ?? $_GET['tahun'] ?? null;

if (!$kode_opd || !$tahun) {
    echo '<div class="alert alert-danger">Parameter tidak lengkap!</div>';
    exit;
}

// Include database connection
require_once __DIR__ . '/../../../lib/config.php';
$pdo = $db;

// Load existing data if available
$existing_data = null;
if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM data_umum_up 
            WHERE opd_id = ? 
            ORDER BY updated_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$kode_opd]);
        $existing_data = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error loading data_umum_up: " . $e->getMessage());
    }
}
?>

<form id="form-data-umum-up" class="needs-validation" novalidate>
    <input type="hidden" name="kode_opd" value="<?= htmlspecialchars($kode_opd) ?>">
    <input type="hidden" name="tahun" value="<?= htmlspecialchars($tahun) ?>">
    <input type="hidden" name="form_type" value="data_umum_up">
    
    <!-- Data Dasar Unit Pengolah -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-diagram-2-fill"></i>
                Data Dasar Unit Pengolah
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_unit" class="form-label">Nama Unit Pengolah <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control" 
                           id="nama_unit" 
                           name="nama_unit" 
                           value="<?= htmlspecialchars($existing_data['nama_unit'] ?? '') ?>" 
                           required>
                    <div class="invalid-feedback">Nama Unit Pengolah harus diisi!</div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="alamat_unit" class="form-label">Alamat Unit</label>
                    <input type="text" 
                           class="form-control" 
                           id="alamat_unit" 
                           name="alamat_unit" 
                           value="<?= htmlspecialchars($existing_data['alamat_unit'] ?? '') ?>">
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="nama_penanggung_jawab" class="form-label">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control" 
                           id="nama_penanggung_jawab" 
                           name="nama_penanggung_jawab" 
                           value="<?= htmlspecialchars($existing_data['nama_penanggung_jawab'] ?? '') ?>" 
                           required>
                    <div class="invalid-feedback">Nama Penanggung Jawab harus diisi!</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sumber Daya Manusia -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-people-fill"></i>
                Sumber Daya Manusia
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="jumlah_arsiparis" class="form-label">Jumlah Arsiparis</label>
                    <input type="number" 
                           class="form-control" 
                           id="jumlah_arsiparis" 
                           name="jumlah_arsiparis" 
                           value="<?= htmlspecialchars($existing_data['jumlah_arsiparis'] ?? '') ?>" 
                           min="0">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="jumlah_pengelola_arsip" class="form-label">Jumlah Pengelola Arsip</label>
                    <input type="number" 
                           class="form-control" 
                           id="jumlah_pengelola_arsip" 
                           name="jumlah_pengelola_arsip" 
                           value="<?= htmlspecialchars($existing_data['jumlah_pengelola_arsip'] ?? '') ?>" 
                           min="0">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="jumlah_pengguna_arsip" class="form-label">Jumlah Pengguna Arsip</label>
                    <input type="number" 
                           class="form-control" 
                           id="jumlah_pengguna_arsip" 
                           name="jumlah_pengguna_arsip" 
                           value="<?= htmlspecialchars($existing_data['jumlah_pengguna_arsip'] ?? '') ?>" 
                           min="0">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Data Arsip Aktif -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-archive-fill"></i>
                Data Arsip Aktif
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="volume_arsip_aktif" class="form-label">Volume Arsip Aktif</label>
                    <input type="number" 
                           class="form-control" 
                           id="volume_arsip_aktif" 
                           name="volume_arsip_aktif" 
                           value="<?= htmlspecialchars($existing_data['volume_arsip_aktif'] ?? '') ?>" 
                           min="0">
                    <small class="form-text text-muted">Dalam berkas</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="jumlah_arsip_aktif_terdaftar" class="form-label">Arsip Aktif Terdaftar</label>
                    <input type="number" 
                           class="form-control" 
                           id="jumlah_arsip_aktif_terdaftar" 
                           name="jumlah_arsip_aktif_terdaftar" 
                           value="<?= htmlspecialchars($existing_data['jumlah_arsip_aktif_terdaftar'] ?? '') ?>" 
                           min="0">
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="tahun_arsip_aktif_tertua" class="form-label">Tahun Arsip Aktif Tertua</label>
                    <input type="text" 
                           class="form-control" 
                           id="tahun_arsip_aktif_tertua" 
                           name="tahun_arsip_aktif_tertua" 
                           value="<?= htmlspecialchars($existing_data['tahun_arsip_aktif_tertua'] ?? '') ?>" 
                           pattern="[0-9]{4}" 
                           title="Masukkan tahun (4 digit)">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Narahubung -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-person-lines-fill"></i>
                Narahubung
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_narahubung" class="form-label">Nama Narahubung</label>
                    <input type="text" 
                           class="form-control" 
                           id="nama_narahubung" 
                           name="nama_narahubung" 
                           value="<?= htmlspecialchars($existing_data['nama_narahubung'] ?? '') ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nomor_hp" class="form-label">Nomor HP</label>
                    <input type="text" 
                           class="form-control" 
                           id="nomor_hp" 
                           name="nomor_hp" 
                           value="<?= htmlspecialchars($existing_data['nomor_hp'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Arsip Khusus -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-file-text"></i>
                Arsip Khusus
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="arsip_vital" class="form-label">Arsip Vital</label>
                    <textarea class="form-control" 
                              id="arsip_vital" 
                              name="arsip_vital" 
                              rows="3" 
                              placeholder="Deskripsi arsip vital..."><?= htmlspecialchars($existing_data['arsip_vital'] ?? '') ?></textarea>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="arsip_terjaga" class="form-label">Arsip Terjaga</label>
                    <textarea class="form-control" 
                              id="arsip_terjaga" 
                              name="arsip_terjaga" 
                              rows="3" 
                              placeholder="Deskripsi arsip terjaga..."><?= htmlspecialchars($existing_data['arsip_terjaga'] ?? '') ?></textarea>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="arsip_non_teks" class="form-label">Arsip Non Teks</label>
                    <textarea class="form-control" 
                              id="arsip_non_teks" 
                              name="arsip_non_teks" 
                              rows="3" 
                              placeholder="Deskripsi arsip non teks..."><?= htmlspecialchars($existing_data['arsip_non_teks'] ?? '') ?></textarea>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="naskah_dinas_khas" class="form-label">Naskah Dinas Khas Daerah</label>
                    <textarea class="form-control" 
                              id="naskah_dinas_khas" 
                              name="naskah_dinas_khas" 
                              rows="3" 
                              placeholder="Naskah dinas khas daerah..."><?= htmlspecialchars($existing_data['naskah_dinas_khas'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-between">
        <div>
            <?php if ($existing_data): ?>
                <small class="text-muted">
                    <i class="bi bi-clock"></i>
                    Terakhir diupdate: <?= date('d/m/Y H:i', strtotime($existing_data['updated_at'])) ?>
                </small>
            <?php endif; ?>
        </div>
        <div>
            <button type="button" class="btn btn-outline-secondary me-2" onclick="resetFormUP()">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </button>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Data
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('form-data-umum-up');
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        // Show loading
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        submitBtn.disabled = true;
        
        // Prepare form data
        const formData = new FormData(form);
        
        // Submit to handler
        fetch('../handlers/save_data_umum_up.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                showAlertUP('success', 'Data berhasil disimpan!');
                
                // Optionally refresh or update UI
                console.log('Data saved successfully:', data);
            } else {
                showAlertUP('danger', 'Gagal menyimpan data: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error saving data:', error);
            showAlertUP('danger', 'Terjadi kesalahan saat menyimpan data: ' + error.message);
        })
        .finally(() => {
            // Restore button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
});

function resetFormUP() {
    if (confirm('Yakin ingin mereset form? Semua perubahan yang belum disimpan akan hilang.')) {
        document.getElementById('form-data-umum-up').reset();
        document.getElementById('form-data-umum-up').classList.remove('was-validated');
    }
}

function showAlertUP(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at top of form
    const form = document.getElementById('form-data-umum-up');
    form.insertBefore(alertDiv, form.firstChild);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
