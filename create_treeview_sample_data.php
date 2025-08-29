<?php
require_once 'lib/config.php';
$pdo = $db;

echo "=== CREATING COMPLETE TREEVIEW SAMPLE DATA ===\n";

try {
    // Create more comprehensive sample data for TreeView testing
    
    echo "1. Creating additional auditor assignments...\n";
    
    // Add auditor assignments for more OPDs
    $auditor_assignments = [
        [1, 1, 'auditor', 2], // User 1 -> OPD 1 (SETDA) 
        [1, 2, 'auditor', 2], // User 1 -> OPD 2 (SETWAN)
        [1, 23, 'auditor', 2], // User 1 -> OPD 23 (BAPPEDA)
        [1, 24, 'auditor', 2], // User 1 -> OPD 24 (BPKPD)
    ];
    
    foreach ($auditor_assignments as $assignment) {
        try {
            $stmt = $pdo->prepare("INSERT IGNORE INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id) VALUES (?, ?, ?, ?)");
            $stmt->execute($assignment);
            echo "  ✓ Added auditor assignment: User {$assignment[0]} -> OPD {$assignment[1]}\n";
        } catch (Exception $e) {
            echo "  - Assignment already exists or error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n2. Creating UK sample data for multiple OPDs...\n";
    
    // Update existing UK records and create comprehensive data
    $uk_updates = [
        ['opd_id' => 1, 'unit_kearsipan_id' => 9, 'nama_unit' => 'Unit Kearsipan SETDA', 'pj' => 'PJ UK SETDA'],
        ['opd_id' => 2, 'unit_kearsipan_id' => 10, 'nama_unit' => 'Unit Kearsipan SETWAN', 'pj' => 'PJ UK SETWAN'],
        ['opd_id' => 23, 'unit_kearsipan_id' => 11, 'nama_unit' => 'Unit Kearsipan BAPPEDA', 'pj' => 'PJ UK BAPPEDA'],
        ['opd_id' => 24, 'unit_kearsipan_id' => 12, 'nama_unit' => 'Unit Kearsipan BPKPD', 'pj' => 'PJ UK BPKPD'],
    ];
    
    foreach ($uk_updates as $uk) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO data_umum_uk (
                    tahun_id, opd_id, unit_kearsipan_id, nama_unit, 
                    nama_penanggung_jawab, alamat_unit, jumlah_arsiparis, 
                    jumlah_pengelola_arsip, volume_arsip_inaktif, 
                    nama_narahubung, nomor_hp
                ) VALUES (
                    2, ?, ?, ?, ?, 
                    'Alamat Unit Kearsipan', 5, 10, 1500, 
                    'Narahubung UK', '081234567890'
                )
                ON DUPLICATE KEY UPDATE
                    unit_kearsipan_id = VALUES(unit_kearsipan_id),
                    nama_unit = VALUES(nama_unit),
                    nama_penanggung_jawab = VALUES(nama_penanggung_jawab)
            ");
            $stmt->execute([
                $uk['opd_id'], 
                $uk['unit_kearsipan_id'], 
                $uk['nama_unit'], 
                $uk['pj']
            ]);
            echo "  ✓ Updated UK data for OPD {$uk['opd_id']}: {$uk['nama_unit']}\n";
        } catch (Exception $e) {
            echo "  ✗ Error updating UK for OPD {$uk['opd_id']}: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n3. Creating UP sample data for multiple OPDs...\n";
    
    // Create UP sample data for different OPDs
    $up_data = [
        ['opd_id' => 1, 'nama_unit' => 'UP SETDA Bagian Umum', 'nama_opd' => 'SETDA', 'pj' => 'PJ UP SETDA 1'],
        ['opd_id' => 1, 'nama_unit' => 'UP SETDA Bagian Hukum', 'nama_opd' => 'SETDA', 'pj' => 'PJ UP SETDA 2'],
        ['opd_id' => 2, 'nama_unit' => 'UP SETWAN Bagian Persidangan', 'nama_opd' => 'SETWAN', 'pj' => 'PJ UP SETWAN'],
        ['opd_id' => 23, 'nama_unit' => 'UP BAPPEDA Perencanaan', 'nama_opd' => 'BAPPEDA', 'pj' => 'PJ UP BAPPEDA 1'],
        ['opd_id' => 23, 'nama_unit' => 'UP BAPPEDA Evaluasi', 'nama_opd' => 'BAPPEDA', 'pj' => 'PJ UP BAPPEDA 2'],
        ['opd_id' => 24, 'nama_unit' => 'UP BPKPD Keuangan', 'nama_opd' => 'BPKPD', 'pj' => 'PJ UP BPKPD'],
    ];
    
    foreach ($up_data as $up) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO data_umum_up (
                    tahun_id, opd_id, nama_unit, nama_opd, nama_penanggung_jawab,
                    alamat_unit, jumlah_arsiparis, jumlah_pengelola_arsip,
                    volume_arsip_aktif, nama_narahubung, nomor_hp
                ) VALUES (
                    2, ?, ?, ?, ?,
                    'Alamat Unit Pengolah', 3, 8, 800,
                    'Narahubung UP', '081234567891'
                )
            ");
            $stmt->execute([
                $up['opd_id'], 
                $up['nama_unit'], 
                $up['nama_opd'], 
                $up['pj']
            ]);
            echo "  ✓ Created UP data: {$up['nama_unit']} (OPD {$up['opd_id']})\n";
        } catch (Exception $e) {
            echo "  ✗ Error creating UP {$up['nama_unit']}: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n4. Verifying TreeView structure...\n";
    
    // Verify the data structure for TreeView
    $stmt = $pdo->prepare("
        SELECT DISTINCT o.id as opd_id, o.nama_opd, o.singkatan
        FROM opd o 
        INNER JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
        WHERE uoa.user_id = 1 
        AND uoa.role_in_opd = 'auditor' 
        AND uoa.tahun_id = 2
        ORDER BY o.nama_opd ASC
    ");
    $stmt->execute();
    $assigned_opds = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "  Auditor has access to " . count($assigned_opds) . " OPDs:\n";
    
    foreach ($assigned_opds as $opd) {
        echo "  📁 {$opd['nama_opd']} (ID: {$opd['opd_id']})\n";
        
        // Check UK units
        $stmt_uk = $pdo->prepare("SELECT id, nama_unit FROM unit_kearsipan WHERE opd_id = ? AND aktif = 1");
        $stmt_uk->execute([$opd['opd_id']]);
        $uk_units = $stmt_uk->fetchAll(PDO::FETCH_ASSOC);
        
        echo "    └── 📂 Unit Kearsipan (" . count($uk_units) . " units)\n";
        foreach ($uk_units as $uk) {
            echo "        └── 📄 {$uk['nama_unit']} (ID: {$uk['id']})\n";
        }
        
        // Check UP units
        $stmt_up = $pdo->prepare("SELECT id, nama_unit FROM unit_pengolah WHERE opd_id = ? AND aktif = 1");
        $stmt_up->execute([$opd['opd_id']]);
        $up_units = $stmt_up->fetchAll(PDO::FETCH_ASSOC);
        
        echo "    └── 📂 Unit Pengolah (" . count($up_units) . " units)\n";
        foreach ($up_units as $up) {
            echo "        └── 📄 {$up['nama_unit']} (ID: {$up['id']})\n";
        }
        
        echo "\n";
    }
    
    echo "=== SAMPLE DATA CREATION COMPLETE ===\n";
    echo "✅ TreeView should now show complete structure with UK/UP sub-trees\n";
    echo "🔗 Test URL: http://localhost/simfoni/page/auditor/dataUmum.php\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

?>
