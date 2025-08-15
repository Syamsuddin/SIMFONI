<?php
/**
 * SIMFONI - getPenugasan.php
 * 
 * Master data management - getPenugasan.
 * 
 * @filename    getPenugasan.php
 * @description Master data management - getPenugasan
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

// Ambil parameter dari AJAX GET
$auditor_id = $_GET['auditor_id'] ?? 0;
$tahun_id = $_GET['tahun_id'] ?? 0;

// Query database: cari semua opd_id yang jadi tugas auditor_id pada tahun_id tsb
$stmt = $conn->prepare("SELECT opd_id FROM tugas_auditor WHERE auditor_id=? AND tahun_id=?");
$stmt->execute([$auditor_id, $tahun_id]);
$ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Kirim data array id OPD dalam bentuk JSON
echo json_encode($ids);
