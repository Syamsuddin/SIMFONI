<?php
/**
 * Script untuk menambahkan data sample untuk testing TreeView
 */

require_once '../lib/config.php';

try {
    $pdo = $db;
    
    echo "<h1>Menambahkan Data Sample untuk TreeView Test</h1>";
    
    // 1. Pastikan ada user auditor dengan ID 309
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (id, username, nama_lengkap, level_id) VALUES (309, 'auditor_test', 'Test Auditor', 2)");
    $stmt->execute();
    echo "<p>✅ User auditor test dibuat/diupdate</p>";
    
    // 2. Pastikan ada tahun aktif
    $stmt = $pdo->prepare("INSERT IGNORE INTO tahun (id, nama_tahun, aktif) VALUES (1, '2024', 1) ON DUPLICATE KEY UPDATE aktif=1");
    $stmt->execute();
    echo "<p>✅ Tahun aktif 2024 dibuat/diupdate</p>";
    
    // 3. Tambahkan beberapa OPD sample
    $opd_data = [
        [1, 'Dinas Komunikasi dan Informatika', 'DISKOMINFO'],
        [2, 'Badan Kepegawaian Daerah', 'BKD'],
        [3, 'Dinas Pendidikan', 'DISDIK']
    ];
    
    foreach ($opd_data as $opd) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO opd (id, nama_opd, singkatan) VALUES (?, ?, ?)");
        $stmt->execute($opd);
        echo "<p>✅ OPD {$opd[1]} ditambahkan</p>";
    }
    
    // 4. Assign auditor ke OPD
    foreach ([1, 2, 3] as $opd_id) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id) VALUES (309, ?, 'auditor', 1)");
        $stmt->execute([$opd_id]);
        echo "<p>✅ Auditor ditugaskan ke OPD ID: $opd_id</p>";
    }
    
    // 5. Tambahkan Unit Kearsipan untuk setiap OPD
    $uk_data = [
        [1, 1, 'Unit Kearsipan DISKOMINFO'],
        [2, 2, 'Unit Kearsipan BKD'],
        [3, 3, 'Unit Kearsipan DISDIK']
    ];
    
    foreach ($uk_data as $uk) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO unit_kearsipan (id, opd_id, nama_unit) VALUES (?, ?, ?)");
        $stmt->execute($uk);
        echo "<p>✅ Unit Kearsipan {$uk[2]} ditambahkan</p>";
    }
    
    // 6. Tambahkan Unit Pengolah untuk setiap OPD
    $up_data = [
        [1, 1, 'Bagian Umum DISKOMINFO'],
        [2, 1, 'Bagian IT DISKOMINFO'],
        [3, 2, 'Bagian Kepegawaian BKD'],
        [4, 2, 'Bagian Mutasi BKD'],
        [5, 3, 'Bagian Pendidikan Dasar'],
        [6, 3, 'Bagian Pendidikan Menengah']
    ];
    
    foreach ($up_data as $up) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO unit_pengolah (id, opd_id, nama_unit) VALUES (?, ?, ?)");
        $stmt->execute($up);
        echo "<p>✅ Unit Pengolah {$up[2]} ditambahkan</p>";
    }
    
    // 7. Tambahkan data sample untuk data_umum_uk
    $uk_sample = [
        'opd_id' => 1,
        'unit_kearsipan_id' => 1,
        'tahun_id' => 1,
        'nama_unit' => 'Unit Kearsipan DISKOMINFO',
        'alamat_unit' => 'Jl. Protokol No. 1, HSS',
        'nama_penanggung_jawab' => 'John Doe',
        'jumlah_arsiparis' => 3,
        'jumlah_pengelola_arsip' => 5,
        'volume_arsip_inaktif' => 150,
        'jumlah_arsip_inaktif_terdaftar' => 100,
        'jumlah_pengguna_arsip' => 25,
        'tahun_arsip_inaktif_tertua' => '2010',
        'nama_narahubung' => 'Jane Smith',
        'nomor_hp' => '081234567890',
        'arsip_permanen' => 'Dokumen penting yang harus disimpan permanen',
        'arsip_non_teks' => 'Foto, video, dan dokumen multimedia',
        'kebijakan_pemda' => 'Mengikuti Perda No. 5 Tahun 2020'
    ];
    
    $columns = implode(', ', array_keys($uk_sample));
    $placeholders = ':' . implode(', :', array_keys($uk_sample));
    
    $stmt = $pdo->prepare("INSERT INTO data_umum_uk ($columns) VALUES ($placeholders) ON DUPLICATE KEY UPDATE nama_unit = VALUES(nama_unit)");
    $stmt->execute($uk_sample);
    echo "<p>✅ Data sample UK untuk DISKOMINFO ditambahkan</p>";
    
    // 8. Tambahkan data sample untuk data_umum_up
    $up_sample = [
        'opd_id' => 1,
        'tahun_id' => 1,
        'nama_unit' => 'Bagian Umum DISKOMINFO',
        'alamat_unit' => 'Jl. Protokol No. 1, HSS - Lt. 2',
        'nama_penanggung_jawab' => 'Bob Johnson'
    ];
    
    $columns = implode(', ', array_keys($up_sample));
    $placeholders = ':' . implode(', :', array_keys($up_sample));
    
    $stmt = $pdo->prepare("INSERT INTO data_umum_up ($columns) VALUES ($placeholders) ON DUPLICATE KEY UPDATE nama_unit = VALUES(nama_unit)");
    $stmt->execute($up_sample);
    echo "<p>✅ Data sample UP untuk Bagian Umum DISKOMINFO ditambahkan</p>";
    
    echo "<hr>";
    echo "<h2>✅ Setup Sample Data Selesai!</h2>";
    echo "<p><strong>Untuk testing:</strong></p>";
    echo "<ol>";
    echo "<li>Buka: <a href='../index.php?page=a1p9sd8e' target='_blank'>http://localhost/simfoni/index.php?page=a1p9sd8e</a></li>";
    echo "<li>Login sebagai user ID 309 (atau pastikan session active)</li>";
    echo "<li>Cek TreeView di panel kiri</li>";
    echo "<li>Klik unit UK/UP untuk memuat data</li>";
    echo "</ol>";
    
    // Tampilkan struktur yang dibuat
    echo "<h3>Struktur TreeView yang dibuat:</h3>";
    echo "<ul>";
    foreach ($opd_data as $opd) {
        echo "<li><strong>{$opd[1]}</strong>";
        echo "<ul>";
        echo "<li>📁 Unit Kearsipan (1)";
        echo "<ul><li>📄 Unit Kearsipan {$opd[1]} <em>(ada data)</em></li></ul>";
        echo "</li>";
        echo "<li>📁 Unit Pengolah (" . count(array_filter($up_data, function($up) use ($opd) { return $up[1] == $opd[0]; })) . ")";
        echo "<ul>";
        foreach ($up_data as $up) {
            if ($up[1] == $opd[0]) {
                $hasData = ($up[2] == 'Bagian Umum DISKOMINFO') ? ' <em>(ada data)</em>' : ' <em>(no data)</em>';
                echo "<li>📄 {$up[2]}{$hasData}</li>";
            }
        }
        echo "</ul>";
        echo "</li>";
        echo "</ul>";
        echo "</li>";
    }
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1, h2, h3 { color: #333; }
p { margin: 5px 0; }
a { color: #007bff; }
ul { margin-top: 10px; }
li { margin: 5px 0; }
</style>
