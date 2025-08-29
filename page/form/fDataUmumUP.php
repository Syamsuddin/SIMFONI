<?php
/**
 * SIMFONI - fDataUmumUP.php
 * 
 * Halaman form untuk pengisian Data Umum Unit Pengolah (UP).
 * 
 * @filename    fDataUmumUP.php
 * @description Halaman form untuk pengisian Data Umum Unit Pengolah (UP).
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

$is_ajax_request = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

$data_umum = [];
$opd_name = 'Nama OPD (Uji Coba)';
$is_edit_mode = true;

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false) {
	$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}
$id = ($id === false) ? null : $id;

if ($db) {
	if ($id === null && !$is_ajax_request) {
		echo "<div class='alert alert-warning'>ID data tidak diberikan. Harap akses form dengan POST id=...</div>";
	}
	if ($id !== null) {
		$stmt = $db->prepare("SELECT du.*, o.nama_opd FROM data_umum_up du JOIN opd o ON du.opd_id = o.id WHERE du.id = ?");
		$stmt->execute([$id]);
		$data_umum = $stmt->fetch(PDO::FETCH_ASSOC);
		if (!$data_umum && !$is_ajax_request) {
			echo "<div class='alert alert-danger'>Data dengan ID=" . htmlspecialchars((string)$id) . " tidak ditemukan di database.</div>";
			$data_umum = [];
		} elseif ($data_umum) {
			$opd_name = $data_umum['nama_opd'];
		}
	}
} else {
	if (!$is_ajax_request) {
		echo "<div class='alert alert-danger'>Koneksi database gagal. Periksa file config.php.</div>";
	}
}

$__is_ajax = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
if ($__is_ajax) {
	header('Content-Type: application/json');
	$action = $_POST['action'] ?? $_GET['action'] ?? '';
	try {
		if ($action === 'load') {
			$reqId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
			if (!$reqId) { $reqId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); }
			if (!$reqId) { echo json_encode(['success'=>false,'error'=>'ID tidak valid']); exit; }
			$stmt = $db->prepare("SELECT du.*, o.nama_opd FROM data_umum_up du JOIN opd o ON du.opd_id = o.id WHERE du.id = ? LIMIT 1");
			$stmt->execute([$reqId]);
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			if (!$row) { echo json_encode(['success'=>false,'error'=>'Data tidak ditemukan']); exit; }
			echo json_encode(['success'=>true,'data'=>$row]);
			exit;
		}
		if ($action === 'save') {
			$reqId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
			if (!$reqId) { echo json_encode(['success'=>false,'error'=>'ID tidak valid']); exit; }
			$fields = [
				'nama_unit' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
				'alamat_unit' => FILTER_UNSAFE_RAW,
				'nama_penanggung_jawab' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
				'jumlah_arsiparis' => FILTER_VALIDATE_INT,
				'jumlah_pengelola_arsip' => FILTER_VALIDATE_INT,
				'volume_arsip_aktif' => FILTER_VALIDATE_INT,
				'jumlah_arsip_aktif_terdaftar' => FILTER_VALIDATE_INT,
				'jumlah_pengguna_arsip' => FILTER_VALIDATE_INT,
				'tahun_arsip_aktif_tertua' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
				'nama_narahubung' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
				'nomor_hp' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
				'arsip_vital' => FILTER_UNSAFE_RAW,
				'arsip_terjaga' => FILTER_UNSAFE_RAW,
				'arsip_non_teks' => FILTER_UNSAFE_RAW,
				'naskah_dinas_khas' => FILTER_UNSAFE_RAW,
			];
			$update = [];
			$params = [];
			foreach ($fields as $field => $filter) {
				$val = filter_input(INPUT_POST, $field, $filter);
				$update[] = "$field = ?";
				$params[] = $val;
			}
			$params[] = $reqId;
			$sql = "UPDATE data_umum_up SET ".implode(", ", $update).", updated_at=NOW() WHERE id = ?";
			$stmt = $db->prepare($sql);
			$stmt->execute($params);
			echo json_encode(['success'=>true]);
			exit;
		}
	} catch (Exception $e) {
		echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
		exit;
	}
}

// --- HTML FORM ---
?>
<div class="container py-3">
	<h3 class="mb-3">Form Data Umum Unit Pengolah (UP)</h3>
	<div class="mb-2"><strong>OPD:</strong> <?= htmlspecialchars($opd_name) ?></div>
	<form id="form-data-umum-up" method="post" autocomplete="off">
		<input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
		<div class="row mb-3">
			<div class="col-md-6">
				<label class="form-label">Nama Unit Pengolah</label>
				<input type="text" class="form-control" name="nama_unit" value="<?= htmlspecialchars($data_umum['nama_unit'] ?? '') ?>" required>
			</div>
			<div class="col-md-6">
				<label class="form-label">Alamat Unit</label>
				<input type="text" class="form-control" name="alamat_unit" value="<?= htmlspecialchars($data_umum['alamat_unit'] ?? '') ?>">
			</div>
		</div>
		<div class="row mb-3">
			<div class="col-md-6">
				<label class="form-label">Nama Penanggung Jawab</label>
				<input type="text" class="form-control" name="nama_penanggung_jawab" value="<?= htmlspecialchars($data_umum['nama_penanggung_jawab'] ?? '') ?>">
			</div>
			<div class="col-md-3">
				<label class="form-label">Jumlah Arsiparis</label>
				<input type="number" class="form-control" name="jumlah_arsiparis" value="<?= htmlspecialchars($data_umum['jumlah_arsiparis'] ?? 0) ?>">
			</div>
			<div class="col-md-3">
				<label class="form-label">Jumlah Pengelola Arsip</label>
				<input type="number" class="form-control" name="jumlah_pengelola_arsip" value="<?= htmlspecialchars($data_umum['jumlah_pengelola_arsip'] ?? 0) ?>">
			</div>
		</div>
		<div class="row mb-3">
			<div class="col-md-3">
				<label class="form-label">Volume Arsip Aktif</label>
				<input type="number" class="form-control" name="volume_arsip_aktif" value="<?= htmlspecialchars($data_umum['volume_arsip_aktif'] ?? 0) ?>">
			</div>
			<div class="col-md-3">
				<label class="form-label">Jumlah Arsip Aktif Terdaftar</label>
				<input type="number" class="form-control" name="jumlah_arsip_aktif_terdaftar" value="<?= htmlspecialchars($data_umum['jumlah_arsip_aktif_terdaftar'] ?? 0) ?>">
			</div>
			<div class="col-md-3">
				<label class="form-label">Jumlah Pengguna Arsip</label>
				<input type="number" class="form-control" name="jumlah_pengguna_arsip" value="<?= htmlspecialchars($data_umum['jumlah_pengguna_arsip'] ?? 0) ?>">
			</div>
			<div class="col-md-3">
				<label class="form-label">Tahun Arsip Aktif Tertua</label>
				<input type="text" class="form-control" name="tahun_arsip_aktif_tertua" value="<?= htmlspecialchars($data_umum['tahun_arsip_aktif_tertua'] ?? '') ?>">
			</div>
		</div>
		<div class="row mb-3">
			<div class="col-md-6">
				<label class="form-label">Nama Narahubung</label>
				<input type="text" class="form-control" name="nama_narahubung" value="<?= htmlspecialchars($data_umum['nama_narahubung'] ?? '') ?>">
			</div>
			<div class="col-md-6">
				<label class="form-label">Nomor HP</label>
				<input type="text" class="form-control" name="nomor_hp" value="<?= htmlspecialchars($data_umum['nomor_hp'] ?? '') ?>">
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Arsip Vital</label>
			<textarea class="form-control" name="arsip_vital" rows="2"><?= htmlspecialchars($data_umum['arsip_vital'] ?? '') ?></textarea>
		</div>
		<div class="mb-3">
			<label class="form-label">Arsip Terjaga</label>
			<textarea class="form-control" name="arsip_terjaga" rows="2"><?= htmlspecialchars($data_umum['arsip_terjaga'] ?? '') ?></textarea>
		</div>
		<div class="mb-3">
			<label class="form-label">Arsip Non Teks</label>
			<textarea class="form-control" name="arsip_non_teks" rows="2"><?= htmlspecialchars($data_umum['arsip_non_teks'] ?? '') ?></textarea>
		</div>
		<div class="mb-3">
			<label class="form-label">Naskah Dinas Khas</label>
			<textarea class="form-control" name="naskah_dinas_khas" rows="2"><?= htmlspecialchars($data_umum['naskah_dinas_khas'] ?? '') ?></textarea>
		</div>
		<div class="mb-3 text-end">
			<button type="submit" class="btn btn-primary">Simpan Data</button>
		</div>
	</form>
</div>

?>