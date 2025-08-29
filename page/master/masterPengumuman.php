<?php
/**
 * SIMFONI - masterPengumuman.php
 * 
 * Master module - Pengumuman Management.
 * 
 * @filename    masterPengumuman.php
 * @description Master module - Pengumuman Management for Admin
 * @author      Syams
 * @created     August 17, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Initialize PDO connection
$pdo = $db;

// Initialize authentication
$auth = new RoleBasedAuth($pdo);
if (!$auth->isAuthenticated()) {
    header('Location: /page/auth/login.php');
    exit;
}

// Check menu access using database access_rights table
$auth->requireMenuAccess('master/masterPengumuman.php');

// Get user context after access check
$userContext = $auth->getCurrentUserContext();

$successMsg = '';
$errorMsg = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        if ($action === 'create') {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'] ?: null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (empty($title) || empty($content) || empty($start_date)) {
                throw new Exception('Judul, konten, dan tanggal mulai harus diisi');
            }
            
            $stmt = $pdo->prepare("INSERT INTO announcements (title, content, start_date, end_date, is_active, created_by) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $start_date, $end_date, $is_active, $userContext['user_id']]);
            
            $successMsg = 'Pengumuman berhasil dibuat!';
            
        } elseif ($action === 'update') {
            $id = intval($_POST['id']);
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'] ?: null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (empty($title) || empty($content) || empty($start_date)) {
                throw new Exception('Judul, konten, dan tanggal mulai harus diisi');
            }
            
            $stmt = $pdo->prepare("UPDATE announcements SET title=?, content=?, start_date=?, end_date=?, is_active=? WHERE id=?");
            $stmt->execute([$title, $content, $start_date, $end_date, $is_active, $id]);
            
            $successMsg = 'Pengumuman berhasil diupdate!';
            
        } elseif ($action === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE id=?");
            $stmt->execute([$id]);
            
            $successMsg = 'Pengumuman berhasil dihapus!';
            
        } elseif ($action === 'toggle') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("UPDATE announcements SET is_active = NOT is_active WHERE id=?");
            $stmt->execute([$id]);
            
            $successMsg = 'Status pengumuman berhasil diubah!';
        }
        
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}

// Get all announcements
$stmt = $pdo->query("
    SELECT a.*, u.nama_lengkap as creator_name 
    FROM announcements a 
    JOIN users u ON a.created_by = u.id 
    ORDER BY a.created_at DESC
");
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get announcement for editing
$editAnnouncement = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id=?");
    $stmt->execute([$editId]);
    $editAnnouncement = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<link rel="stylesheet" href="../../inc/css/simfoni.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
/* Master Header Styling */
.master-auditor-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

.announcement-card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    margin-bottom: 1rem;
}

.announcement-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.status-active {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.status-inactive {
    background: linear-gradient(135deg, #64748b, #475569);
    color: white;
}

.announcement-form {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.preview-marquee {
    background-color: #ffd700;
    color: #000000;
    padding: 8px 15px;
    border-radius: 6px;
    margin-top: 10px;
    font-family: Arial, sans-serif;
    overflow: hidden;
    white-space: nowrap;
}

.preview-marquee marquee {
    background: transparent;
}
</style>

<div class="container-fluid mt-4">
    <!-- Header Section -->
    <div class="master-auditor-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-2">
                    <i class="bi bi-megaphone-fill me-2"></i>
                    Master Pengumuman
                </h3>
                <p class="mb-0">Kelola pengumuman sistem yang tampil di marquee footer dalam sistem SIMFONI</p>
            </div>
            <div class="text-end">
                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                    Total: <?php 
                        try {
                            if ($pdo) {
                                $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM announcements");
                                $count_stmt->execute();
                                echo $count_stmt->fetchColumn();
                            } else {
                                echo "0";
                            }
                        } catch (Exception $e) {
                            echo "0";
                        }
                    ?> Pengumuman
                </div>
            </div>
        </div>
    </div>

    <?php if ($successMsg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="material-icons">check_circle</i> <?= htmlspecialchars($successMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="material-icons">error</i> <?= htmlspecialchars($errorMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Form Create/Edit -->
    <div class="announcement-form">
        <h5><i class="material-icons">add</i> <?= $editAnnouncement ? 'Edit Pengumuman' : 'Tambah Pengumuman Baru' ?></h5>
        
        <form method="POST" class="mt-3">
            <input type="hidden" name="action" value="<?= $editAnnouncement ? 'update' : 'create' ?>">
            <?php if ($editAnnouncement): ?>
            <input type="hidden" name="id" value="<?= $editAnnouncement['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Judul Pengumuman *</label>
                        <input type="text" name="title" class="form-control" required
                               value="<?= htmlspecialchars($editAnnouncement['title'] ?? '') ?>"
                               placeholder="Masukkan judul pengumuman">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai *</label>
                        <input type="datetime-local" name="start_date" class="form-control" required
                               value="<?= $editAnnouncement ? date('Y-m-d\TH:i', strtotime($editAnnouncement['start_date'])) : '' ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Berakhir</label>
                        <input type="datetime-local" name="end_date" class="form-control"
                               value="<?= $editAnnouncement && $editAnnouncement['end_date'] ? date('Y-m-d\TH:i', strtotime($editAnnouncement['end_date'])) : '' ?>">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Isi Pengumuman *</label>
                <textarea name="content" class="form-control" rows="3" required
                          placeholder="Masukkan isi pengumuman yang akan ditampilkan di marquee"><?= htmlspecialchars($editAnnouncement['content'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="is_active"
                           <?= ($editAnnouncement && $editAnnouncement['is_active']) || !$editAnnouncement ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Aktif</label>
                </div>
            </div>

            <!-- Preview -->
            <div class="mb-3">
                <label class="form-label">Preview Marquee:</label>
                <div class="preview-marquee">
                    <marquee id="preview-marquee">Pengumuman: Masukkan isi pengumuman...</marquee>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="material-icons">save</i> <?= $editAnnouncement ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($editAnnouncement): ?>
                <a href="?page=master_pengumuman" class="btn btn-secondary">
                    <i class="material-icons">cancel</i> Batal
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- List Announcements -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Pengumuman</h5>
        </div>
        <div class="card-body">
            <?php if (empty($announcements)): ?>
            <div class="text-center py-4">
                <i class="material-icons text-muted" style="font-size: 48px;">campaign</i>
                <p class="text-muted mt-2">Belum ada pengumuman</p>
            </div>
            <?php else: ?>
            
            <div class="row">
                <?php foreach ($announcements as $announcement): ?>
                <div class="col-12">
                    <div class="announcement-card p-3 <?= $announcement['is_active'] ? 'border-success' : 'border-secondary' ?>">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h6 class="mb-0"><?= htmlspecialchars($announcement['title']) ?></h6>
                                    <span class="badge <?= $announcement['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                        <?= $announcement['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
                                    </span>
                                </div>
                                
                                <p class="text-muted mb-2"><?= htmlspecialchars($announcement['content']) ?></p>
                                
                                <div class="row text-sm text-muted">
                                    <div class="col-md-4">
                                        <small><i class="material-icons" style="font-size: 14px;">schedule</i> 
                                        Mulai: <?= date('d/m/Y H:i', strtotime($announcement['start_date'])) ?></small>
                                    </div>
                                    <div class="col-md-4">
                                        <small><i class="material-icons" style="font-size: 14px;">event</i> 
                                        Berakhir: <?= $announcement['end_date'] ? date('d/m/Y H:i', strtotime($announcement['end_date'])) : 'Tidak terbatas' ?></small>
                                    </div>
                                    <div class="col-md-4">
                                        <small><i class="material-icons" style="font-size: 14px;">person</i> 
                                        Dibuat: <?= htmlspecialchars($announcement['creator_name']) ?></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <a href="?page=master_pengumuman&edit=<?= $announcement['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icons">edit</i>
                                </a>
                                
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Yakin ingin mengubah status pengumuman ini?')">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= $announcement['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $announcement['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                        <i class="material-icons"><?= $announcement['is_active'] ? 'visibility_off' : 'visibility' ?></i>
                                    </button>
                                </form>
                                
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $announcement['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Preview functionality
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.querySelector('textarea[name="content"]');
    const previewMarquee = document.getElementById('preview-marquee');
    
    function updatePreview() {
        const content = contentTextarea.value.trim();
        previewMarquee.textContent = content || 'Pengumuman: Masukkan isi pengumuman...';
    }
    
    contentTextarea.addEventListener('input', updatePreview);
    updatePreview(); // Initial preview
});
</script>
