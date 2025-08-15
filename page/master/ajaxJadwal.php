<?php
/**
 * SIMFONI - ajaxJadwal.php
 * 
 * Master data management - ajaxJadwal.
 * 
 * @filename    ajaxJadwal.php
 * @description Master data management - ajaxJadwal
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

function formatTanggal($tgl) {
    return $tgl && $tgl !== '0000-00-00' ? date('d-m-Y', strtotime($tgl)) : '-';
}

$tahun_id = isset($_GET['tahun_id']) ? intval($_GET['tahun_id']) : 0;
$sql = "SELECT * FROM jadwal_evaluasi WHERE tahun_id = ? 
        ORDER BY FIELD(tahapan, 'data_umum','mandiri','review_mandiri','perbaikan','review_final')";
$stmt = $conn->prepare($sql);
$stmt->execute([$tahun_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$result = [];
foreach ($data as $i => $row) {
    $result[] = [
        'no'      => $i + 1,
        'tahapan' => htmlspecialchars($row['tahapan']),
        'mulai'   => formatTanggal($row['mulai']),
        'selesai' => formatTanggal($row['selesai']),
        'aksi'    => '
            <button class="btn btn-warning btn-sm btn-edit-jadwal"
                data-id="'.(int)$row['id'].'"
                data-tahapan="'.htmlspecialchars($row['tahapan']).'"
                data-mulai="'.$row['mulai'].'"
                data-selesai="'.$row['selesai'].'"
                data-aktif="'.$row['aktif'].'"
            >Ubah</button>
            <button class="btn btn-danger btn-sm btn-hapus-jadwal"
                data-id="'.(int)$row['id'].'"
            >Hapus</button>
        '
    ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['data' => $result]);
exit;

