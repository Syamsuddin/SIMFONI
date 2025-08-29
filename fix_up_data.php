<?php
require_once 'lib/config.php';
$pdo = $db;

// Create matching UP data for assigned OPDs
$user_id = 309;
$tahun_id = 2;

echo "Creating matching UP data for assigned OPDs...\n";

// Get assigned OPDs
$stmt = $pdo->prepare("SELECT DISTINCT opd_id FROM user_opd_assignments WHERE user_id = ? AND role_in_opd = 'auditor' AND tahun_id = ?");
$stmt->execute([$user_id, $tahun_id]);
$opds = $stmt->fetchAll(PDO::FETCH_COLUMN);

foreach ($opds as $opd_id) {
    echo "Processing OPD $opd_id...\n";
    
    // Get unit names from unit_pengolah for this OPD
    $stmt = $pdo->prepare("SELECT id, nama_unit FROM unit_pengolah WHERE opd_id = ?");
    $stmt->execute([$opd_id]);
    $units = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($units as $unit) {
        // Check if data already exists
        $check = $pdo->prepare("SELECT id FROM data_umum_up WHERE nama_unit = ? AND opd_id = ? AND tahun_id = ?");
        $check->execute([$unit['nama_unit'], $opd_id, $tahun_id]);
        
        if (!$check->fetch()) {
            // Insert new UP data
            $insert = $pdo->prepare("
                INSERT INTO data_umum_up (
                    tahun_id, opd_id, nama_unit, alamat_unit, 
                    nama_penanggung_jawab, jumlah_arsiparis, jumlah_pengelola_arsip,
                    volume_arsip_aktif, jumlah_arsip_aktif_terdaftar, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $insert->execute([
                $tahun_id, $opd_id, $unit['nama_unit'], 
                "Alamat " . $unit['nama_unit'],
                "PJ " . $unit['nama_unit'],
                rand(2, 5), rand(5, 10),
                rand(100, 500), rand(50, 200)
            ]);
            
            echo "  ✅ Created: {$unit['nama_unit']}\n";
        } else {
            echo "  ⚠️ Exists: {$unit['nama_unit']}\n";
        }
    }
}

echo "Completed UP data creation!\n";
?>
