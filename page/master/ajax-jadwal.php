<?php
/**
 * SIMFONI - ajax-jadwal.php
 * 
 * Master data management - ajax-jadwal.
 * 
 * @filename    ajax-jadwal.php
 * @description Master data management - ajax-jadwal
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action == 'edit') {
        $id = intval($_POST['id']);
        $tahapan = trim($_POST['tahapan']);
        $mulai = $_POST['mulai'];
        $selesai = $_POST['selesai'];
        $aktif = intval($_POST['aktif']);

        try {
            $stmt = $db->prepare("UPDATE jadwal_evaluasi SET tahapan=?, mulai=?, selesai=?, aktif=? WHERE id=?");
            $stmt->execute([$tahapan, $mulai, $selesai, $aktif, $id]);
            echo json_encode(['success' => true, 'msg' => 'Jadwal berhasil diupdate']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'msg' => $e->getMessage()]);
        }
    }

    if ($action == 'hapus') {
        $id = intval($_POST['id']);
        try {
            $stmt = $db->prepare("DELETE FROM jadwal_evaluasi WHERE id=?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'msg' => 'Jadwal berhasil dihapus']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'msg' => $e->getMessage()]);
        }
    }

    exit;
}