<?php
require_once 'lib/config.php';
$pdo = $db;

echo "=== CREATING SAMPLE DATA ===\n";

try {
    // Update existing UK records to have proper unit_kearsipan_id
    $pdo->query('UPDATE data_umum_uk SET unit_kearsipan_id = 9 WHERE opd_id = 1 AND tahun_id = 2');
    echo "Updated UK record for OPD 1.\n";

    $pdo->query('UPDATE data_umum_uk SET unit_kearsipan_id = 10 WHERE opd_id = 2 AND tahun_id = 2');
    echo "Updated UK record for OPD 2.\n";

    // Add sample data to UK record
    $stmt = $pdo->prepare('UPDATE data_umum_uk SET 
        nama_unit = "Unit Kearsipan SETDA", 
        alamat_unit = "Jl. Test Alamat",
        nama_penanggung_jawab = "PJ Test",
        jumlah_arsiparis = 5,
        jumlah_pengelola_arsip = 10,
        volume_arsip_inaktif = 1000,
        nama_narahubung = "Narahubung Test",
        nomor_hp = "08123456789"
        WHERE opd_id = 1 AND tahun_id = 2');
    $stmt->execute();
    echo "Added sample data to UK record.\n";

    // Add more UP sample data
    $stmt = $pdo->prepare('INSERT INTO data_umum_up (tahun_id, opd_id, nama_unit, alamat_unit, nama_opd, nama_penanggung_jawab, jumlah_arsiparis, jumlah_pengelola_arsip) VALUES (2, 1, "Test UP SETDA", "Jl. Test UP", "SETDA", "PJ UP Test", 3, 7)');
    $stmt->execute();
    echo "Added UP record for OPD 1.\n";

    echo "Sample data created successfully!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
