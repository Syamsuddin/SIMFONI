<?php
require_once '../lib/config.php';
$pdo = $db;

echo "Checking tahun_id compatibility:\n";
echo "Active tahun in database:\n";
$stmt = $pdo->query('SELECT id, nama_tahun, aktif FROM tahun WHERE aktif = 1');
$tahun = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($tahun as $t) {
    echo "ID: {$t['id']}, Nama: {$t['nama_tahun']}, Aktif: {$t['aktif']}\n";
}

echo "\nData UK by tahun_id:\n";
$stmt = $pdo->query('SELECT tahun_id, COUNT(*) as count FROM data_umum_uk GROUP BY tahun_id');
$uk_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($uk_counts as $count) {
    echo "Tahun ID: {$count['tahun_id']}, UK Records: {$count['count']}\n";
}

echo "\nData UP by tahun_id:\n";
$stmt = $pdo->query('SELECT tahun_id, COUNT(*) as count FROM data_umum_up GROUP BY tahun_id');
$up_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($up_counts as $count) {
    echo "Tahun ID: {$count['tahun_id']}, UP Records: {$count['count']}\n";
}

echo "\nTest direct ID access:\n";
echo "UK ID 1:\n";
$stmt = $pdo->query('SELECT id, nama_unit, tahun_id, opd_id FROM data_umum_uk WHERE id = 1');
$uk = $stmt->fetch(PDO::FETCH_ASSOC);
if ($uk) {
    print_r($uk);
} else {
    echo "No UK data found with ID 1\n";
}

echo "UP ID 1:\n";
$stmt = $pdo->query('SELECT id, nama_unit, tahun_id, opd_id FROM data_umum_up WHERE id = 1');
$up = $stmt->fetch(PDO::FETCH_ASSOC);
if ($up) {
    print_r($up);
} else {
    echo "No UP data found with ID 1\n";
}
?>
