<?php
/**
 * SIMFONI - ajax_instrumenUP.php
 * 
 * AJAX endpoint untuk instrumenUP.
 * 
 * @filename    ajax_instrumenUP.php
 * @description AJAX endpoint untuk instrumenUP
 * @author      Syams
 * @created     August 16, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Versi: v0.1
// Handler AJAX untuk tambah/edit/hapus instrumen UP

require_once __DIR__ . '/../lib/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi'])) {
    echo json_encode(['success' => false, 'msg' => 'Akses tidak valid!']);
    exit;
}

$aksi = $_POST['aksi'];

try {
    // Log request untuk debugging
    error_log("AJAX Request UP: " . print_r($_POST, true));
    
    if ($aksi === 'get') {
        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'msg' => 'ID tidak valid!']);
            exit;
        }
        
        // Ambil data instrumen
        $stmt = $conn->prepare("SELECT * FROM instrumen WHERE id = ? AND tipe = 'up'");
        $stmt->execute([$id]);
        $instrumen = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$instrumen) {
            echo json_encode(['success' => false, 'msg' => 'Instrumen tidak ditemukan!']);
            exit;
        }
        
        // Ambil pilihan jawaban
        $pj_stmt = $conn->prepare("SELECT * FROM pilihan_jawaban WHERE instrumen_id = ? ORDER BY label");
        $pj_stmt->execute([$id]);
        $pilihan_jawaban = $pj_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'instrumen' => $instrumen,
            'pilihan_jawaban' => $pilihan_jawaban
        ]);
        exit;
    }

    if ($aksi === 'tambah') {
        $tahun_id = intval($_POST['tahun_id'] ?? 0);
        $kode = trim($_POST['kode'] ?? '');
        $aspek = trim($_POST['aspek'] ?? '');
        $sub_aspek = trim($_POST['sub_aspek'] ?? '');
        $pernyataan = trim($_POST['pernyataan'] ?? '');
        $definisi = trim($_POST['definisi'] ?? '');
        $pjw = $_POST['pjw'] ?? [];

        if (!$tahun_id || !$kode || !$aspek || !$pernyataan || !$definisi) {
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

        $cek = $conn->prepare("SELECT COUNT(*) FROM instrumen WHERE kode=? AND tahun_id=? AND tipe='up'");
        $cek->execute([$kode, $tahun_id]);
        if ($cek->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'msg' => 'Kode instrumen sudah ada!']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO instrumen (tahun_id, kode, aspek, sub_aspek, pernyataan, definisi, tipe) VALUES (?, ?, ?, ?, ?, ?, 'up')");
        $stmt->execute([$tahun_id, $kode, $aspek, $sub_aspek, $pernyataan, $definisi]);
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
        $tahun_id = intval($_POST['tahun_id'] ?? 0);
        $kode = trim($_POST['kode'] ?? '');
        $aspek = trim($_POST['aspek'] ?? '');
        $sub_aspek = trim($_POST['sub_aspek'] ?? '');
        $pernyataan = trim($_POST['pernyataan'] ?? '');
        $definisi = trim($_POST['definisi'] ?? '');
        $pjw = $_POST['pjw'] ?? [];

        if (!$id || !$tahun_id || !$kode || !$aspek || !$pernyataan || !$definisi) {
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

        $cek = $conn->prepare("SELECT COUNT(*) FROM instrumen WHERE kode=? AND tahun_id=? AND tipe='up' AND id<>?");
        $cek->execute([$kode, $tahun_id, $id]);
        if ($cek->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'msg' => 'Kode instrumen sudah ada!']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE instrumen SET tahun_id=?, kode=?, aspek=?, sub_aspek=?, pernyataan=?, definisi=? WHERE id=? AND tipe='up'");
        $stmt->execute([$tahun_id, $kode, $aspek, $sub_aspek, $pernyataan, $definisi, $id]);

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
        
        // Cek apakah ada jawaban evaluasi yang menggunakan instrumen ini
        $cek_evaluasi = $conn->prepare("SELECT COUNT(*) FROM jawaban_evaluasi WHERE instrumen_id = ?");
        $cek_evaluasi->execute([$id]);
        $count_evaluasi = $cek_evaluasi->fetchColumn();
        
        if ($count_evaluasi > 0) {
            echo json_encode([
                'success' => false, 
                'msg' => "Tidak dapat menghapus instrumen. Ada $count_evaluasi jawaban evaluasi yang menggunakan instrumen ini. Hapus jawaban evaluasi terlebih dahulu atau gunakan fitur nonaktifkan instrumen."
            ]);
            exit;
        }
        
        $conn->prepare("DELETE FROM pilihan_jawaban WHERE instrumen_id=?")->execute([$id]);
        $conn->prepare("DELETE FROM instrumen WHERE id=? AND tipe='up'")->execute([$id]);
        echo json_encode(['success' => true, 'msg' => 'Instrumen & pilihan jawaban berhasil dihapus.']);
        exit;
    }

    echo json_encode(['success' => false, 'msg' => 'Aksi tidak dikenal.']);
    exit;

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'msg' => 'Terjadi error: ' . $e->getMessage()]);
    exit;
}
