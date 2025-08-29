<?php
/**
 * SIMFONI - ajax_instrumenUK.php
 * 
 * Core library component untuk SIMFONI system.
 * 
 * @filename    ajax_instrumenUK.php
 * @description Core library component untuk SIMFONI system
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Versi: v0.1
// Handler AJAX untuk tambah/edit/hapus instrumen UK

require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi'])) {
    echo json_encode(['success' => false, 'msg' => 'Akses tidak valid!']);
    exit;
}

$aksi = $_POST['aksi'];

try {
    if ($aksi === 'tambah') {
        $kode = trim($_POST['kode'] ?? '');
        $aspek = trim($_POST['aspek'] ?? '');
        $sub_aspek = trim($_POST['sub_aspek'] ?? '');
        $pernyataan = trim($_POST['pernyataan'] ?? '');
        $pjw = $_POST['pjw'] ?? [];

        if (!$kode || !$aspek || !$pernyataan) {
            echo json_encode(['success' => false, 'msg' => 'Semua field wajib diisi!']);
            exit;
        }

        if (count($pjw) != 5) {
            echo json_encode(['success' => false, 'msg' => 'Harus ada 5 pilihan jawaban.']);
            exit;
        }

        foreach ($pjw as $pj) {
            if (!isset($pj['label'], $pj['nilai'], $pj['deskripsi']) || $pj['deskripsi'] === '') {
                echo json_encode(['success' => false, 'msg' => 'Semua pilihan jawaban wajib diisi!']);
                exit;
            }
        }

        $cek = $conn->prepare("SELECT COUNT(*) FROM instrumen WHERE kode=? AND tipe='uk'");
        $cek->execute([$kode]);
        if ($cek->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'msg' => 'Kode instrumen sudah ada!']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO instrumen (kode, aspek, sub_aspek, pernyataan, tipe) VALUES (?, ?, ?, ?, 'uk')");
        $stmt->execute([$kode, $aspek, $sub_aspek, $pernyataan]);
        $instrumen_id = $conn->lastInsertId();

        $pj_stmt = $conn->prepare("INSERT INTO pilihan_jawaban (instrumen_id, nilai, label, deskripsi) VALUES (?, ?, ?, ?)");
        foreach ($pjw as $pj) {
            $pj_stmt->execute([$instrumen_id, $pj['nilai'], $pj['label'], $pj['deskripsi']]);
        }

        echo json_encode(['success' => true, 'msg' => 'Instrumen & pilihan jawaban berhasil ditambah.']);
        exit;
    }

    if ($aksi === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $kode = trim($_POST['kode'] ?? '');
        $aspek = trim($_POST['aspek'] ?? '');
        $sub_aspek = trim($_POST['sub_aspek'] ?? '');
        $pernyataan = trim($_POST['pernyataan'] ?? '');
        $pjw = $_POST['pjw'] ?? [];

        if (!$id || !$kode || !$aspek || !$pernyataan) {
            echo json_encode(['success' => false, 'msg' => 'Semua field wajib diisi!']);
            exit;
        }

        if (count($pjw) != 5) {
            echo json_encode(['success' => false, 'msg' => 'Harus ada 5 pilihan jawaban.']);
            exit;
        }

        foreach ($pjw as $pj) {
            if (!isset($pj['label'], $pj['nilai'], $pj['deskripsi']) || $pj['deskripsi'] === '') {
                echo json_encode(['success' => false, 'msg' => 'Semua pilihan jawaban wajib diisi!']);
                exit;
            }
        }

        $cek = $conn->prepare("SELECT COUNT(*) FROM instrumen WHERE kode=? AND tipe='uk' AND id<>?");
        $cek->execute([$kode, $id]);
        if ($cek->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'msg' => 'Kode instrumen sudah ada!']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE instrumen SET kode=?, aspek=?, sub_aspek=?, pernyataan=? WHERE id=? AND tipe='uk'");
        $stmt->execute([$kode, $aspek, $sub_aspek, $pernyataan, $id]);

        foreach ($pjw as $pj) {
            $up = $conn->prepare("UPDATE pilihan_jawaban SET nilai=?, deskripsi=? WHERE instrumen_id=? AND label=?");
            $up->execute([$pj['nilai'], $pj['deskripsi'], $id, $pj['label']]);
            if ($up->rowCount() == 0) {
                $ins = $conn->prepare("INSERT INTO pilihan_jawaban (instrumen_id, nilai, label, deskripsi) VALUES (?, ?, ?, ?)");
                $ins->execute([$id, $pj['nilai'], $pj['label'], $pj['deskripsi']]);
            }
        }

        echo json_encode(['success' => true, 'msg' => 'Instrumen & pilihan jawaban berhasil diubah.']);
        exit;
    }

    if ($aksi === 'hapus') {
        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'msg' => 'ID tidak valid!']);
            exit;
        }
        $conn->prepare("DELETE FROM pilihan_jawaban WHERE instrumen_id=?")->execute([$id]);
        $conn->prepare("DELETE FROM instrumen WHERE id=? AND tipe='uk'")->execute([$id]);
        echo json_encode(['success' => true, 'msg' => 'Instrumen & pilihan jawaban dihapus.']);
        exit;
    }

    echo json_encode(['success' => false, 'msg' => 'Aksi tidak dikenal.']);
    exit;

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'msg' => 'Terjadi error: ' . $e->getMessage()]);
    exit;
}
