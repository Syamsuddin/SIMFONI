<?php
/**
 * SIMFONI - fASKIUK.php
 * 
 * Halaman form untuk pengisian Alat Ukur Kinerja (ASKI) Unit Kearsipan (UK).
 * 
 * @filename    fASKIUK.php
 * @description Halaman form untuk pengisian Alat Ukur Kinerja (ASKI) Unit Kearsipan (UK).
 * @author      Syams
 * @created     August 29, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     1.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Untuk uji coba, kita definisikan INDEX_CHECK secara manual
if (!defined('INDEX_CHECK')) {
	define('INDEX_CHECK', true);
}

require_once 'lib/config.php';

// Token untuk halaman ini
define('PAGE_TOKEN', 'oad1vupx');

$is_ajax_request = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

// Inisialisasi variabel
$grupInstrumen = [];
$jawabanTersimpan = [];
$tahun_id = null;
$user_id = null;
$workflow_id = null;
$opd_name = 'Nama OPD (Uji Coba)';
$is_edit_mode = true;
$isEvaluationPeriodActive = true;
$isEvaluationPeriodEnded = false;

// Mendapatkan ID dari parameter
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false) {
	$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}
$id = ($id === false) ? null : $id;

// Cek koneksi database
if ($db) {
	// Untuk AJAX request, kita tidak perlu menampilkan form HTML
	if (!$is_ajax_request) {
		if ($id === null) {
			echo "<div class='alert alert-warning'>ID data tidak diberikan. Harap akses form dengan POST id=...</div>";
		}
		
		if ($id !== null) {
			try {
				// Load data tahun
				$tahun_stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
				$tahun_stmt->execute();
				$tahun_data = $tahun_stmt->fetch(PDO::FETCH_ASSOC);
				$tahun_id = $tahun_data['id'] ?? null;
				
				$user_id = 19; // Untuk testing, nanti diganti dengan user session
				
				// Load data workflow
				$workflow_stmt = $db->prepare("SELECT id FROM workflow_evaluasi WHERE tahun_id = ? AND unit_id = ? AND unit_type = 'unit_kearsipan' LIMIT 1");
				$workflow_stmt->execute([$tahun_id, $id]);
				$workflow_data = $workflow_stmt->fetch(PDO::FETCH_ASSOC);
				$workflow_id = $workflow_data['id'] ?? null;
				
				// Load data jawaban tersimpan
				if ($workflow_id) {
					$jawaban_stmt = $db->prepare("SELECT instrumen_id, skor_mandiri as skor FROM jawaban_evaluasi WHERE workflow_id = ?");
					$jawaban_stmt->execute([$workflow_id]);
					$jawaban_results = $jawaban_stmt->fetchAll(PDO::FETCH_ASSOC);
					
					foreach ($jawaban_results as $jawaban) {
						$jawabanTersimpan[$jawaban['instrumen_id']] = $jawaban['skor'];
					}
				}
				
				// Load data instrumen
				$stmt = $db->prepare("
					SELECT i.*, 
					       GROUP_CONCAT(
					           CONCAT(pj.id, '|', pj.label, '|', pj.deskripsi, '|', pj.nilai) 
					           SEPARATOR '~'
					       ) as pilihan_jawaban
					FROM instrumen i
					LEFT JOIN pilihan_jawaban pj ON i.id = pj.instrumen_id
					WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
					GROUP BY i.id
					ORDER BY i.urutan
				");
				$stmt->execute([$tahun_id]);
				$instrumen_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
				
				// Kelompokkan instrumen berdasarkan aspek
				foreach ($instrumen_results as $instrumen) {
					$grupInstrumen[$instrumen['aspek']][] = $instrumen;
				}
				
				// Load nama OPD/Unit Kearsipan
				$opd_stmt = $db->prepare("SELECT nama_opd, nama_unit FROM v_data_umum_uk_lengkap WHERE unit_kearsipan_id = ?");
				$opd_stmt->execute([$id]);
				$opd_data = $opd_stmt->fetch(PDO::FETCH_ASSOC);
				if ($opd_data) {
					$opd_name = $opd_data['nama_opd'] . ' - ' . $opd_data['nama_unit'];
				} else {
					// Fallback: Coba query langsung ke tabel unit_kearsipan
					$unit_stmt = $db->prepare("SELECT nama_unit FROM unit_kearsipan WHERE id = ?");
					$unit_stmt->execute([$id]);
					$unit_data = $unit_stmt->fetch(PDO::FETCH_ASSOC);
					if ($unit_data) {
						$opd_name = $unit_data['nama_unit'];
					}
				}
				
			} catch (Exception $e) {
				error_log("Database query error: " . $e->getMessage());
				echo "<div class='alert alert-danger'>Error loading data: " . htmlspecialchars($e->getMessage()) . "</div>";
			}
		}
	}
} else {
	if (!$is_ajax_request) {
		echo "<div class='alert alert-danger'>Koneksi database gagal. Periksa file config.php.</div>";
	}
}

// Handler untuk AJAX request
$__is_ajax = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
if ($__is_ajax) {
	// Prevent any output before JSON response
	ob_clean();
	header('Content-Type: application/json');
	
	$action = $_POST['action'] ?? $_GET['action'] ?? '';
	
	// Check database connection first
	if (!$db) {
		echo json_encode(['success'=>false,'error'=>'Database connection failed']);
		exit;
	}
	
	try {
		if ($action === 'load') {
			$reqId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
			if (!$reqId) { $reqId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); }
			if (!$reqId) { echo json_encode(['success'=>false,'error'=>'ID tidak valid']); exit; }
			
			// Debug logging
			error_log("AJAX Load request for ID: " . $reqId);
			
			// Load data tahun
			$tahun_stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
			$tahun_stmt->execute();
			$tahun_data = $tahun_stmt->fetch(PDO::FETCH_ASSOC);
			$tahun_id = $tahun_data['id'] ?? null;
			
			if (!$tahun_id) {
				error_log("No active tahun found");
				echo json_encode(['success'=>false,'error'=>'Tahun aktif tidak ditemukan']);
				exit;
			}
			
			$user_id = 19; // Untuk testing, nanti diganti dengan user session
			
			// Load data workflow
			$workflow_stmt = $db->prepare("SELECT id FROM workflow_evaluasi WHERE tahun_id = ? AND unit_id = ? AND unit_type = 'unit_kearsipan' LIMIT 1");
			$workflow_stmt->execute([$tahun_id, $reqId]);
			$workflow_data = $workflow_stmt->fetch(PDO::FETCH_ASSOC);
			$workflow_id = $workflow_data['id'] ?? null;
			
			// Load data jawaban tersimpan
			$jawabanTersimpan = [];
			if ($workflow_id) {
				$jawaban_stmt = $db->prepare("SELECT instrumen_id, skor_mandiri as skor FROM jawaban_evaluasi WHERE workflow_id = ?");
				$jawaban_stmt->execute([$workflow_id]);
				$jawaban_results = $jawaban_stmt->fetchAll(PDO::FETCH_ASSOC);
				
				foreach ($jawaban_results as $jawaban) {
					$jawabanTersimpan[$jawaban['instrumen_id']] = $jawaban['skor'];
				}
			}
			
			// Load data instrumen
			$stmt = $db->prepare("
				SELECT i.*, 
				       GROUP_CONCAT(
				           CONCAT(pj.id, '|', pj.label, '|', pj.deskripsi, '|', pj.nilai) 
				           SEPARATOR '~'
				       ) as pilihan_jawaban
				FROM instrumen i
				LEFT JOIN pilihan_jawaban pj ON i.id = pj.instrumen_id
				WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
				GROUP BY i.id
				ORDER BY i.urutan
			");
			$stmt->execute([$tahun_id]);
			$instrumen_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
			// Debug logging
			error_log("Loaded " . count($instrumen_results) . " instrumen records");
			
			// Kelompokkan instrumen berdasarkan aspek
			$grupInstrumen = [];
			foreach ($instrumen_results as $instrumen) {
				$grupInstrumen[$instrumen['aspek']][] = $instrumen;
			}
			
			// Load nama OPD/Unit Kearsipan
			$opd_name = 'Nama OPD tidak ditemukan';
			$opd_stmt = $db->prepare("SELECT nama_opd, nama_unit FROM v_data_umum_uk_lengkap WHERE unit_kearsipan_id = ?");
			$opd_stmt->execute([$reqId]);
			$opd_data = $opd_stmt->fetch(PDO::FETCH_ASSOC);
			if ($opd_data) {
				$opd_name = $opd_data['nama_opd'] . ' - ' . $opd_data['nama_unit'];
			} else {
				// Fallback: Coba query langsung ke tabel unit_kearsipan
				$unit_stmt = $db->prepare("SELECT nama_unit FROM unit_kearsipan WHERE id = ?");
				$unit_stmt->execute([$reqId]);
				$unit_data = $unit_stmt->fetch(PDO::FETCH_ASSOC);
				if ($unit_data) {
					$opd_name = $unit_data['nama_unit'];
				}
			}
			
			// Debug logging
			error_log("OPD name: " . $opd_name);
			
			echo json_encode([
				'success'=>true,
				'data'=>[
					'grupInstrumen'=>$grupInstrumen,
					'jawabanTersimpan'=>$jawabanTersimpan,
					'opd_name'=>$opd_name
				]
			]);
			exit;
		}
		
		if ($action === 'save') {
			$reqId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
			if (!$reqId) { echo json_encode(['success'=>false,'error'=>'ID tidak valid']); exit; }
			
			// Debug: Log received data
			error_log("Save action triggered for ID: " . $reqId);
			error_log("POST data: " . print_r($_POST, true));
			
			// Load data tahun
			$tahun_stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
			$tahun_stmt->execute();
			$tahun_data = $tahun_stmt->fetch(PDO::FETCH_ASSOC);
			$tahun_id = $tahun_data['id'] ?? null;
			
			if (!$tahun_id) {
				echo json_encode(['success'=>false,'error'=>'Tahun aktif tidak ditemukan']);
				exit;
			}
			
			$user_id = 19; // Untuk testing, nanti diganti dengan user session
			
			// Load atau buat workflow
			$workflow_stmt = $db->prepare("SELECT id FROM workflow_evaluasi WHERE tahun_id = ? AND unit_id = ? AND unit_type = 'unit_kearsipan' LIMIT 1");
			$workflow_stmt->execute([$tahun_id, $reqId]);
			$workflow_data = $workflow_stmt->fetch(PDO::FETCH_ASSOC);
			
			if ($workflow_data) {
				$workflow_id = $workflow_data['id'];
			} else {
				// Buat workflow baru
				$insert_workflow = $db->prepare("INSERT INTO workflow_evaluasi (tahun_id, unit_id, unit_type, current_stage_id, status, started_at) VALUES (?, ?, 'unit_kearsipan', 2, 'active', NOW())");
				$insert_workflow->execute([$tahun_id, $reqId]);
				$workflow_id = $db->lastInsertId();
			}
			
			// Simpan jawaban
			$jawaban = $_POST['jawaban'] ?? [];
			$affected_rows = 0;
			
			foreach ($jawaban as $instrumen_id => $pilihan_id) {
				// Dapatkan nilai dari pilihan jawaban
				$pilihan_stmt = $db->prepare("SELECT nilai FROM pilihan_jawaban WHERE id = ? LIMIT 1");
				$pilihan_stmt->execute([$pilihan_id]);
				$pilihan_data = $pilihan_stmt->fetch(PDO::FETCH_ASSOC);
				$nilai = $pilihan_data['nilai'] ?? 0;
				
				// Cek apakah jawaban sudah ada
				$cek_stmt = $db->prepare("SELECT id FROM jawaban_evaluasi WHERE workflow_id = ? AND instrumen_id = ? LIMIT 1");
				$cek_stmt->execute([$workflow_id, $instrumen_id]);
				$existing = $cek_stmt->fetch(PDO::FETCH_ASSOC);
				
				if ($existing) {
					// Update jawaban yang sudah ada
					$update_stmt = $db->prepare("UPDATE jawaban_evaluasi SET skor_mandiri = ?, updated_at = NOW() WHERE id = ?");
					$update_stmt->execute([$nilai, $existing['id']]);
				} else {
					// Insert jawaban baru
					$insert_stmt = $db->prepare("INSERT INTO jawaban_evaluasi (tahun_id, user_id, unit_kearsipan_id, workflow_id, stage_id, instrumen_id, skor_mandiri, created_at) VALUES (?, ?, ?, ?, 2, ?, ?, NOW())");
					$insert_stmt->execute([$tahun_id, $user_id, $reqId, $workflow_id, $instrumen_id, $nilai]);
				}
				$affected_rows++;
			}
			
			echo json_encode(['success'=>true, 'affected_rows' => $affected_rows]);
			exit;
		}
	} catch (Exception $e) {
		error_log("Save error: " . $e->getMessage());
		echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
		exit;
	}
	
	// If no valid action, return error
	echo json_encode(['success'=>false,'error'=>'Invalid action']);
	exit;
}

// Jika bukan AJAX request, tampilkan form HTML
?>
<style>
/* Replikasi style dari masterTahun.php untuk konsistensi */
.form-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

.aspek-section {
    margin-bottom: 30px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
}

.aspek-header {
    background-color: #f8f9fa;
    padding: 15px 20px;
    font-weight: bold;
    border-bottom: 1px solid #e0e0e0;
}

.instrumen-card {
    border: none;
    border-radius: 0;
    border-bottom: 1px solid #e0e0e0;
    margin-bottom: 0;
}

.instrumen-card:last-child {
    border-bottom: none;
}

.instrumen-header {
    background-color: #ffffff;
}

.definisi-content {
    display: none;
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-top: 15px;
    border-left: 4px solid #007bff;
}

.file-item {
    border: 1px solid #e0e0e0;
    border-radius: 5px;
}

.btn-definisi {
    font-size: 0.85rem;
    padding: 0.25rem 0.5rem;
}
</style>

<div class="container py-3">
    <!-- Header Section -->
    <div class="form-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-2">
                    <i class="bi bi-clipboard-data me-2"></i>
                    Formulir Evaluasi Mandiri Unit Kearsipan (UK)
                </h3>
                <p class="mb-0">Lengkapi evaluasi mandiri untuk Unit Kearsipan Anda.</p>
            </div>
            <div class="text-end">
                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                    OPD: <?php echo htmlspecialchars($opd_name); ?>
                </div>
            </div>
        </div>
    </div>

    <form method="post" id="formEvaluasi" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
        <input type="hidden" name="action" value="save">
        
        <div id="form-content">
            <?php if (empty($grupInstrumen)): ?>
                <div class="alert alert-info">Belum ada instrumen evaluasi yang tersedia.</div>
            <?php else: ?>
                <?php 
                $nomorInstrumen = 1; // Inisialisasi nomor instrumen
                foreach ($grupInstrumen as $namaAspek => $instrumenAspek): 
                ?>
                <div class="aspek-section">
                    <div class="aspek-header">
                        <i class="material-icons align-middle me-2">folder</i>
                        <?= htmlspecialchars($namaAspek) ?>
                    </div>
                    
                    <?php foreach ($instrumenAspek as $instrumen): ?>
                    <div class="card instrumen-card">
                        <div class="card-header instrumen-header">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="flex-grow-1">
                                    <span class="badge bg-warning me-2"><h5><?= $nomorInstrumen ?></h5></span>
                                    <strong><?= htmlspecialchars($instrumen['kode']) ?></strong>
                                    <?php if ($instrumen['sub_aspek']): ?>
                                        <span class="ms-2 opacity-75"><?= htmlspecialchars($instrumen['sub_aspek']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($instrumen['definisi'])): ?>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-light btn-definisi" onclick="toggleDefinisi(<?= $instrumen['id'] ?>)">
                                        <i class="material-icons" style="font-size: 16px;">info</i> Definisi
                                    </button>
                                </div>
                                <?php endif; ?>
                                <?php $nomorInstrumen++; // Increment nomor instrumen ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3"><?= htmlspecialchars($instrumen['pernyataan']) ?></h6>
                            
                            <div class="row py-1">
                                <div class="col-12 py-0">
                                    <?php 
                                    $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
                                    $jawabanTerpilih = null;
                                    
                                    // Cari jawaban yang sudah tersimpan berdasarkan skor
                                    if (isset($jawabanTersimpan[$instrumen['id']])) {
                                        $skorTersimpan = $jawabanTersimpan[$instrumen['id']] ?? $jawabanTersimpan[$instrumen['id']];
                                        foreach ($pilihanList as $pilihan) {
                                            $parts = explode('|', $pilihan);
                                            if (count($parts) >= 4 && intval($parts[3]) == $skorTersimpan) {
                                                $jawabanTerpilih = intval($parts[0]);
                                                break;
                                            }
                                        }
                                    }
                                    
                                    foreach ($pilihanList as $pilihan): 
                                        $parts = explode('|', $pilihan);
                                        if (count($parts) >= 4):
                                            $pilihanId = $parts[0];
                                            $label = $parts[1];
                                            $deskripsi = $parts[2];
                                            $nilai = $parts[3];
                                            $checked = ($jawabanTerpilih == $pilihanId) ? 'checked' : '';
                                    ?>
                                    <div class="form-check py-0">
                                        <input class="form-check-input jawaban-radio" type="radio" 
                                               name="jawaban[<?= $instrumen['id'] ?>]" 
                                               value="<?= $pilihanId ?>" 
                                               id="pilihan_<?= $instrumen['id'] ?>_<?= $pilihanId ?>"
                                               data-score="<?= $nilai ?>"
                                               data-instrumen="<?= $instrumen['id'] ?>"
                                               <?= $checked ?>
                                               <?= (!$isEvaluationPeriodActive) ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="pilihan_<?= $instrumen['id'] ?>_<?= $pilihanId ?>">
                                            <strong><?= $label ?>.</strong> <?= htmlspecialchars($deskripsi) ?>
                                            <span class="badge bg-primary ms-2">Skor: <?= $nilai ?></span>
                                        </label>
                                    </div>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($instrumen['definisi'])): ?>
                            <div id="definisi-<?= $instrumen['id'] ?>" class="definisi-content">
                                <?= $instrumen['definisi'] ?>
                            </div>
                            <?php endif; ?>
                            
                            <!-- File Upload Section untuk Bukti Dukung -->
                            <div class="file-upload-section mt-3 pt-3 border-top">
                                <h6 class="mb-2">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">attach_file</i>
                                    Dokumen Bukti Dukung
                                </h6>
                                
                                <!-- Upload Area -->
                                <div class="upload-area mb-3" id="upload-area-<?= $instrumen['id'] ?>">
                                    <input type="file" 
                                           class="form-control file-input" 
                                           id="file-<?= $instrumen['id'] ?>" 
                                           name="files[<?= $instrumen['id'] ?>][]" 
                                           multiple 
                                           accept=".pdf"
                                           <?= !$isEvaluationPeriodActive ? 'disabled' : '' ?>
                                           data-instrumen="<?= $instrumen['id'] ?>">
                                    <small class="form-text text-muted">
                                        Format yang diizinkan: PDF saja. Maksimal <?= ini_get('upload_max_filesize') ?> per file, total <?= ini_get('post_max_size') ?> untuk semua file.
                                        <?php if (!$isEvaluationPeriodActive): ?>
                                            <?php if ($isEvaluationPeriodEnded): ?>
                                                <br><strong class="text-info">Upload file dinonaktifkan karena periode evaluasi telah berakhir.</strong>
                                            <?php else: ?>
                                                <br><strong class="text-warning">Upload file dinonaktifkan karena periode evaluasi belum dimulai.</strong>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                                
                                <!-- File List yang sudah diupload -->
                                <div class="uploaded-files" id="files-list-<?= $instrumen['id'] ?>">
                                    <div class="no-files">
                                        <small class="text-muted">
                                            Belum ada file yang diupload.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <button type="submit" 
                    class="btn btn-success btn-lg px-5" 
                    id="btnSimpan"
                    <?= !$isEvaluationPeriodActive ? 'disabled' : '' ?>>
                <i class="material-icons align-middle me-2">save</i> 
                <?php if ($isEvaluationPeriodActive): ?>
                    Simpan Evaluasi Mandiri
                <?php elseif ($isEvaluationPeriodEnded): ?>
                    Form dalam Mode Baca Saja
                <?php else: ?>
                    Periode Evaluasi Belum Dimulai
                <?php endif; ?>
            </button>
            <?php if (!$isEvaluationPeriodActive): ?>
                <br><small class="text-muted mt-2 d-block">
                    <?php if ($isEvaluationPeriodEnded): ?>
                        Form ditampilkan dalam mode baca saja karena periode evaluasi telah berakhir
                    <?php else: ?>
                        Tombol simpan dinonaktifkan di luar periode evaluasi
                    <?php endif; ?>
                </small>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
function toggleDefinisi(instrumenId) {
    const definisiElement = document.getElementById('definisi-' + instrumenId);
    if (definisiElement) {
        definisiElement.style.display = definisiElement.style.display === 'none' ? 'block' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formEvaluasi');
    if (form) {
        // Load form data if ID is provided
        const idInput = form.querySelector('input[name="id"]');
        if (idInput && idInput.value) {
            loadFormData(idInput.value);
        }
        
        // Handle form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const id = formData.get('id');
            
            if (!id) {
                alert('ID data tidak valid');
                return;
            }
            
            // Show loading state
            const submitBtn = form.querySelector('#btnSimpan');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="material-icons align-middle me-2">hourglass_empty</i> Menyimpan...';
            submitBtn.disabled = true;
            
            // Add action parameter to form data
            formData.append('action', 'save');
            
            // Send AJAX request dengan token SIMFONI
            fetch('index.php?page=<?php echo PAGE_TOKEN; ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Show success message
                    showMessage('success', 'Data berhasil disimpan.');
                    
                    // Auto-reload form with updated data after 2 seconds
                    setTimeout(() => {
                        loadFormData(id);
                    }, 2000);
                } else {
                    // Show error message
                    showMessage('danger', data.error || 'Gagal menyimpan data.');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                showMessage('danger', 'Terjadi kesalahan saat menyimpan data: ' + error.message);
            })
            .finally(() => {
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    function loadFormData(id) {
        // Show loading state
        const form = document.getElementById('formEvaluasi');
        const contentDiv = document.getElementById('form-content');
        const originalContent = contentDiv.innerHTML;
        contentDiv.innerHTML = '<div class="text-center p-5"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Memuat data...</p></div>';
        
        // Load fresh data dengan token SIMFONI
        const formData = new FormData();
        formData.append('action', 'load');
        formData.append('id', id);
        
        fetch('index.php?page=<?php echo PAGE_TOKEN; ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Load response data:', data);
            
            if (data.success) {
                // Update form fields with fresh data
                const formData = data.data;
                
                // Update OPD name in header
                const opdBadge = document.querySelector('.badge.bg-light');
                if (opdBadge) {
                    opdBadge.textContent = 'OPD: ' + formData.opd_name;
                }
                
                // Rebuild form content
                rebuildFormContent(formData.grupInstrumen, formData.jawabanTersimpan);
                
                // Show success message
                showMessage('success', 'Data terbaru berhasil dimuat.');
            } else {
                // Show error message
                contentDiv.innerHTML = originalContent; // Restore original content
                showMessage('danger', data.error || 'Gagal memuat data terbaru.');
            }
        })
        .catch(error => {
            console.error('Error loading data:', error);
            
            // Restore original form
            contentDiv.innerHTML = originalContent;
            showMessage('danger', 'Terjadi kesalahan saat memuat data terbaru: ' + error.message);
        });
    }
    
    function rebuildFormContent(grupInstrumen, jawabanTersimpan) {
        const contentDiv = document.getElementById('form-content');
        let html = '';
        
        if (Object.keys(grupInstrumen).length === 0) {
            html = '<div class="alert alert-info">Belum ada instrumen evaluasi yang tersedia.</div>';
        } else {
            let nomorInstrumen = 1;
            
            for (const [namaAspek, instrumenAspek] of Object.entries(grupInstrumen)) {
                html += `
                <div class="aspek-section">
                    <div class="aspek-header">
                        <i class="material-icons align-middle me-2">folder</i>
                        ${escapeHtml(namaAspek)}
                    </div>
                `;
                
                for (const instrumen of instrumenAspek) {
                    html += `
                    <div class="card instrumen-card">
                        <div class="card-header instrumen-header">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="flex-grow-1">
                                    <span class="badge bg-warning me-2"><h5>${nomorInstrumen}</h5></span>
                                    <strong>${escapeHtml(instrumen.kode)}</strong>
                    `;
                    
                    if (instrumen.sub_aspek) {
                        html += `<span class="ms-2 opacity-75">${escapeHtml(instrumen.sub_aspek)}</span>`;
                    }
                    
                    html += `
                                </div>
                    `;
                    
                    if (instrumen.definisi) {
                        html += `
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-light btn-definisi" onclick="toggleDefinisi(${instrumen.id})">
                                        <i class="material-icons" style="font-size: 16px;">info</i> Definisi
                                    </button>
                                </div>
                        `;
                    }
                    
                    html += `
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3">${escapeHtml(instrumen.pernyataan)}</h6>
                            
                            <div class="row py-1">
                                <div class="col-12 py-0">
                    `;
                    
                    const pilihanList = instrumen.pilihan_jawaban.split('~');
                    let jawabanTerpilih = null;
                    
                    // Cari jawaban yang sudah tersimpan berdasarkan skor
                    if (jawabanTersimpan && jawabanTersimpan[instrumen.id] !== undefined) {
                        const skorTersimpan = jawabanTersimpan[instrumen.id];
                        for (const pilihan of pilihanList) {
                            const parts = pilihan.split('|');
                            if (parts.length >= 4 && parseInt(parts[3]) == skorTersimpan) {
                                jawabanTerpilih = parseInt(parts[0]);
                                break;
                            }
                        }
                    }
                    
                    for (const pilihan of pilihanList) {
                        const parts = pilihan.split('|');
                        if (parts.length >= 4) {
                            const pilihanId = parts[0];
                            const label = parts[1];
                            const deskripsi = parts[2];
                            const nilai = parts[3];
                            const checked = (jawabanTerpilih == pilihanId) ? 'checked' : '';
                            
                            html += `
                            <div class="form-check py-0">
                                <input class="form-check-input jawaban-radio" type="radio" 
                                       name="jawaban[${instrumen.id}]" 
                                       value="${pilihanId}" 
                                       id="pilihan_${instrumen.id}_${pilihanId}"
                                       data-score="${nilai}"
                                       data-instrumen="${instrumen.id}"
                                       ${checked}>
                                <label class="form-check-label" for="pilihan_${instrumen.id}_${pilihanId}">
                                    <strong>${label}.</strong> ${escapeHtml(deskripsi)}
                                    <span class="badge bg-primary ms-2">Skor: ${nilai}</span>
                                </label>
                            </div>
                            `;
                        }
                    }
                    
                    html += `
                                </div>
                            </div>
                    `;
                    
                    if (instrumen.definisi) {
                        html += `
                            <div id="definisi-${instrumen.id}" class="definisi-content">
                                ${instrumen.definisi}
                            </div>
                        `;
                    }
                    
                    html += `
                            <!-- File Upload Section untuk Bukti Dukung -->
                            <div class="file-upload-section mt-3 pt-3 border-top">
                                <h6 class="mb-2">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">attach_file</i>
                                    Dokumen Bukti Dukung
                                </h6>
                                
                                <!-- Upload Area -->
                                <div class="upload-area mb-3" id="upload-area-${instrumen.id}">
                                    <input type="file" 
                                           class="form-control file-input" 
                                           id="file-${instrumen.id}" 
                                           name="files[${instrumen.id}][]" 
                                           multiple 
                                           accept=".pdf"
                                           data-instrumen="${instrumen.id}">
                                    <small class="form-text text-muted">
                                        Format yang diizinkan: PDF saja. Maksimal ${getIniValue('upload_max_filesize')} per file, total ${getIniValue('post_max_size')} untuk semua file.
                                    </small>
                                </div>
                                
                                <!-- File List yang sudah diupload -->
                                <div class="uploaded-files" id="files-list-${instrumen.id}">
                                    <div class="no-files">
                                        <small class="text-muted">
                                            Belum ada file yang diupload.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;
                    
                    nomorInstrumen++;
                }
                
                html += '</div>';
            }
        }
        
        contentDiv.innerHTML = html;
    }
    
    function escapeHtml(text) {
        const map = {
            '&': '&',
            '<': '<',
            '>': '>',
            '"': '"',
            "'": '&#039;'
        };
        
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
    
    function getIniValue(key) {
        // This is a simplified version - in real implementation, you might want to get actual values
        const defaults = {
            'upload_max_filesize': '2M',
            'post_max_size': '8M'
        };
        return defaults[key] || '';
    }
    
    function showMessage(type, message) {
        // Remove any existing alerts
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());
        
        // Create new alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <strong>${type === 'success' ? 'Success!' : 'Error!'}</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert alert before form
        const form = document.getElementById('formEvaluasi');
        form.parentNode.insertBefore(alertDiv, form);
    }
});
</script>