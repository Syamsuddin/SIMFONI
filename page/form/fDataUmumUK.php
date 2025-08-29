<?php
/**
 * SIMFONI - fDataUmumUK.php (VERSI UJI COBA)
 * 
 * Halaman form untuk pengisian Data Umum Unit Kearsipan (UK).
 * Versi ini mengambil data default (ID=1) untuk keperluan uji coba dan mengabaikan login.
 * 
 * @filename    fDataUmumUK.php
 * @description Halaman form untuk pengisian Data Umum Unit Kearsipan (UK).
 * @author      Syams (disusun oleh Gemini)
 * @created     August 29, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     1.1-test (Layout Updated)
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Untuk uji coba, kita definisikan INDEX_CHECK secara manual
if (!defined('INDEX_CHECK')) {
    define('INDEX_CHECK', true);
}

// Sertakan file konfigurasi untuk koneksi database
require_once 'lib/config.php';

// Deteksi request AJAX sedini mungkin untuk mencegah output HTML bercampur JSON
$is_ajax_request = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

 // --- Blok Uji Coba ---
 $data_umum = [];
 $opd_name = 'Nama OPD (Uji Coba)';
$is_edit_mode = true; // Kita selalu dalam mode edit untuk tes ini

// Ambil ID via POST (prioritas), fallback GET hanya untuk uji coba awal
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}
// Normalisasi nilai ID
$id = ($id === false) ? null : $id;

if ($db) { // Pastikan koneksi DB berhasil
    if ($id === null && !$is_ajax_request) {
        echo "<div class='alert alert-warning'>ID data tidak diberikan. Harap akses form dengan POST id=...</div>";
    }
    if ($id !== null) {
        $stmt = $db->prepare("SELECT du.*, o.nama_opd FROM data_umum_uk du JOIN opd o ON du.opd_id = o.id WHERE du.id = ?");
        $stmt->execute([$id]);
        $data_umum = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data_umum && !$is_ajax_request) {
            echo "<div class='alert alert-danger'>Data dengan ID=" . htmlspecialchars((string)$id) . " tidak ditemukan di database.</div>";
            $data_umum = []; // Pastikan array tetap ada untuk menghindari error di form
        } elseif ($data_umum) {
            $opd_name = $data_umum['nama_opd'];
        }
    }
} else {
    if (!$is_ajax_request) {
        echo "<div class='alert alert-danger'>Koneksi database gagal. Periksa file config.php.</div>";
    }
}
// --- Akhir Blok Uji Coba ---

// AJAX endpoints: load and save form data
$__is_ajax = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
if ($__is_ajax) {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    try {
        if ($action === 'load') {
            $reqId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$reqId) { $reqId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); }
            if (!$reqId) { echo json_encode(['success'=>false,'error'=>'ID tidak valid']); exit; }
            $stmt = $db->prepare("SELECT du.*, o.nama_opd FROM data_umum_uk du JOIN opd o ON du.opd_id = o.id WHERE du.id = ? LIMIT 1");
            $stmt->execute([$reqId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) { echo json_encode(['success'=>false,'error'=>'Data tidak ditemukan']); exit; }
            echo json_encode(['success'=>true,'data'=>$row]);
            exit;
        }
        if ($action === 'save') {
            $reqId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$reqId) { echo json_encode(['success'=>false,'error'=>'ID tidak valid']); exit; }
            // Ambil field dari POST
            $fields = [
                'nama_unit' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
                'alamat_unit' => FILTER_UNSAFE_RAW,
                'nama_penanggung_jawab' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
                'jumlah_arsiparis' => FILTER_VALIDATE_INT,
                'jumlah_pengelola_arsip' => FILTER_VALIDATE_INT,
                'volume_arsip_inaktif' => FILTER_VALIDATE_INT,
                'jumlah_arsip_inaktif_terdaftar' => FILTER_VALIDATE_INT,
                'jumlah_pengguna_arsip' => FILTER_VALIDATE_INT,
                'tahun_arsip_inaktif_tertua' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
                'nama_narahubung' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
                'nomor_hp' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
                'arsip_permanen' => FILTER_UNSAFE_RAW,
                'arsip_non_teks' => FILTER_UNSAFE_RAW,
                'kebijakan_pemda' => FILTER_UNSAFE_RAW,
            ];
            $input = filter_input_array(INPUT_POST, $fields);
            // Normalisasi nilai numerik null ke 0
            $nums = ['jumlah_arsiparis','jumlah_pengelola_arsip','volume_arsip_inaktif','jumlah_arsip_inaktif_terdaftar','jumlah_pengguna_arsip'];
            foreach ($nums as $k) { if ($input[$k] === null || $input[$k] === false) { $input[$k] = 0; } }
            // Update query
            $sql = "UPDATE data_umum_uk SET 
                        nama_unit = ?,
                        alamat_unit = ?,
                        nama_penanggung_jawab = ?,
                        jumlah_arsiparis = ?,
                        jumlah_pengelola_arsip = ?,
                        volume_arsip_inaktif = ?,
                        jumlah_arsip_inaktif_terdaftar = ?,
                        jumlah_pengguna_arsip = ?,
                        tahun_arsip_inaktif_tertua = ?,
                        nama_narahubung = ?,
                        nomor_hp = ?,
                        arsip_permanen = ?,
                        arsip_non_teks = ?,
                        kebijakan_pemda = ?
                    WHERE id = ?";
            $stmt = $db->prepare($sql);
            $ok = $stmt->execute([
                $input['nama_unit'],
                $input['alamat_unit'],
                $input['nama_penanggung_jawab'],
                $input['jumlah_arsiparis'],
                $input['jumlah_pengelola_arsip'],
                $input['volume_arsip_inaktif'],
                $input['jumlah_arsip_inaktif_terdaftar'],
                $input['jumlah_pengguna_arsip'],
                $input['tahun_arsip_inaktif_tertua'],
                $input['nama_narahubung'],
                $input['nomor_hp'],
                $input['arsip_permanen'],
                $input['arsip_non_teks'],
                $input['kebijakan_pemda'],
                $reqId,
            ]);
            if (!$ok) { echo json_encode(['success'=>false,'error'=>'Gagal menyimpan data']); exit; }
            // Fetch updated row
            $stmt = $db->prepare("SELECT du.*, o.nama_opd FROM data_umum_uk du JOIN opd o ON du.opd_id = o.id WHERE du.id = ? LIMIT 1");
            $stmt->execute([$reqId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success'=>true,'message'=>'Data berhasil disimpan','data'=>$row]);
            exit;
        }
        echo json_encode(['success'=>false,'error'=>'Action tidak dikenal']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success'=>false,'error'=>'Kesalahan server','detail'=>$e->getMessage()]);
        exit;
    }
}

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
</style>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1200px;">
        <div class="bg-white p-4 p-md-5 rounded-3">

            <!-- Header Section -->
            <div class="form-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="mb-2">
                            <i class="bi bi-archive-fill me-2"></i>
                            Formulir Data Umum Unit Kearsipan (UK)
                        </h3>
                        <p class="mb-0">Lengkapi data umum untuk Unit Kearsipan Anda.</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-dark fs-6 px-3 py-2">
                            OPD: <?php echo htmlspecialchars($opd_name); ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($success_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form id="dataUmumForm" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($data_umum['id'] ?? $id)); ?>">

                <!-- Informasi Dasar -->
                <fieldset class="mb-4">
                    <legend class="h6">1. Informasi Dasar</legend>
                    <div class="mb-3">
                        <label for="nama_unit" class="form-label">Nama Unit Kearsipan</label>
                        <input type="text" class="form-control" id="nama_unit" name="nama_unit" value="<?php echo htmlspecialchars($data_umum['nama_unit'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat_unit" class="form-label">Alamat Unit</label>
                        <textarea class="form-control" id="alamat_unit" name="alamat_unit" rows="2"><?php echo htmlspecialchars($data_umum['alamat_unit'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="nama_penanggung_jawab" class="form-label">Nama Penanggung Jawab</label>
                        <input type="text" class="form-control" id="nama_penanggung_jawab" name="nama_penanggung_jawab" value="<?php echo htmlspecialchars($data_umum['nama_penanggung_jawab'] ?? ''); ?>">
                    </div>
                </fieldset>

                <!-- Sumber Daya Manusia -->
                <fieldset class="mb-4">
                    <legend class="h6">2. Sumber Daya Manusia & Arsip</legend>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_arsiparis" class="form-label">Jumlah Arsiparis</label>
                            <input type="number" class="form-control" id="jumlah_arsiparis" name="jumlah_arsiparis" value="<?php echo (int)($data_umum['jumlah_arsiparis'] ?? 0); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_pengelola_arsip" class="form-label">Jumlah Pengelola Arsip</label>
                            <input type="number" class="form-control" id="jumlah_pengelola_arsip" name="jumlah_pengelola_arsip" value="<?php echo (int)($data_umum['jumlah_pengelola_arsip'] ?? 0); ?>">
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="volume_arsip_inaktif" class="form-label">Volume Arsip Inaktif (meter linear)</label>
                            <input type="number" class="form-control" id="volume_arsip_inaktif" name="volume_arsip_inaktif" value="<?php echo (int)($data_umum['volume_arsip_inaktif'] ?? 0); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_arsip_inaktif_terdaftar" class="form-label">Jumlah Arsip Inaktif Terdaftar</label>
                            <input type="number" class="form-control" id="jumlah_arsip_inaktif_terdaftar" name="jumlah_arsip_inaktif_terdaftar" value="<?php echo (int)($data_umum['jumlah_arsip_inaktif_terdaftar'] ?? 0); ?>">
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_pengguna_arsip" class="form-label">Jumlah Pengguna Arsip</label>
                            <input type="number" class="form-control" id="jumlah_pengguna_arsip" name="jumlah_pengguna_arsip" value="<?php echo (int)($data_umum['jumlah_pengguna_arsip'] ?? 0); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tahun_arsip_inaktif_tertua" class="form-label">Tahun Arsip Inaktif Tertua</label>
                            <input type="text" class="form-control" id="tahun_arsip_inaktif_tertua" name="tahun_arsip_inaktif_tertua" maxlength="4" value="<?php echo htmlspecialchars($data_umum['tahun_arsip_inaktif_tertua'] ?? ''); ?>">
                        </div>
                    </div>
                </fieldset>

                <!-- Narahubung -->
                <fieldset class="mb-4">
                    <legend class="h6">3. Narahubung</legend>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_narahubung" class="form-label">Nama Narahubung</label>
                            <input type="text" class="form-control" id="nama_narahubung" name="nama_narahubung" value="<?php echo htmlspecialchars($data_umum['nama_narahubung'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nomor_hp" class="form-label">Nomor HP</label>
                            <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" value="<?php echo htmlspecialchars($data_umum['nomor_hp'] ?? ''); ?>">
                        </div>
                    </div>
                </fieldset>

                <!-- Detail Arsip -->
                <fieldset class="mb-4">
                    <legend class="h6">4. Detail Khasanah Arsip</legend>
                    <div class="mb-3">
                        <label for="arsip_permanen" class="form-label">Arsip Bernilai Guna Permanen</label>
                        <textarea class="form-control" id="arsip_permanen" name="arsip_permanen" rows="3"><?php echo htmlspecialchars($data_umum['arsip_permanen'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="arsip_non_teks" class="form-label">Arsip Media Baru (Non Teks)</label>
                        <textarea class="form-control" id="arsip_non_teks" name="arsip_non_teks" rows="3"><?php echo htmlspecialchars($data_umum['arsip_non_teks'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="kebijakan_pemda" class="form-label">Arsip Terkait Kebijakan Pemda</label>
                        <textarea class="form-control" id="kebijakan_pemda" name="kebijakan_pemda" rows="3"><?php echo htmlspecialchars($data_umum['kebijakan_pemda'] ?? ''); ?></textarea>
                    </div>
                </fieldset>

                <hr>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan (Uji Coba)</button>
                </div>
            </form>

    <div id="ajaxMessage" class="alert d-none mt-3" role="alert"></div>
        </div>
    </section>
</main>

<script>
(function() {
  const form = document.getElementById('dataUmumForm');
  if (!form) return;

  const msgBox = document.getElementById('ajaxMessage');
  const showMsg = (type, text) => {
    if (!msgBox) return;
    msgBox.className = 'alert alert-' + type;
    msgBox.textContent = text;
    msgBox.classList.remove('d-none');
    setTimeout(() => msgBox.classList.add('d-none'), 4000);
  };

  const fillForm = (data) => {
    if (!data) return;
    for (const [k, v] of Object.entries(data)) {
      const el = form.querySelector('[name="' + k + '"]');
      if (el) {
        if (el.tagName === 'TEXTAREA' || el.tagName === 'INPUT') {
          el.value = v ?? '';
        }
      }
    }
  };

  const loadData = (id) => {
    const fd = new FormData();
    fd.append('action', 'load');
    fd.append('id', id);
    return fetch('?page=qtaablsq', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(j => {
        if (j.success) { fillForm(j.data); }
        else { showMsg('warning', j.error || 'Gagal memuat data'); }
      })
      .catch(() => showMsg('danger', 'Kesalahan jaringan saat memuat data'));
  };

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const submitBtn = form.querySelector('button[type="submit"]') || form.querySelector('button');
    submitBtn && (submitBtn.disabled = true);
    const fd = new FormData(form);
    fd.append('action', 'save');
    fetch('?page=qtaablsq', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(j => {
        if (j.success) {
          showMsg('success', j.message || 'Tersimpan');
          if (j.data && j.data.id) {
            // Pastikan hidden id ter-set dari server
            const hid = form.querySelector('input[name="id"]');
            if (hid) hid.value = j.data.id;
            fillForm(j.data);
          }
        } else {
          showMsg('danger', j.error || 'Gagal menyimpan');
        }
      })
      .catch(() => showMsg('danger', 'Kesalahan jaringan saat menyimpan'))
      .finally(() => { submitBtn && (submitBtn.disabled = false); });
  });

  // Auto-load saat halaman siap
  document.addEventListener('DOMContentLoaded', function() {
    const hid = form.querySelector('input[name="id"]').value;
    if (hid) { loadData(hid); }
  });
})();
</script>
