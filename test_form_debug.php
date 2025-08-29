<?php
require_once 'lib/config.php';

echo "<h1>Form Submission Debug</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>POST Data Received:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    if (isset($_POST['action']) && $_POST['action'] === 'save_uk') {
        echo "<h2>Attempting UK Save:</h2>";
        
        $unit_id = $_POST['unit_id'] ?? null;
        $opd_id = $_POST['opd_id'] ?? null;
        $tahun_id = $_POST['tahun_id'] ?? null;
        
        echo "unit_id: $unit_id<br>";
        echo "opd_id: $opd_id<br>";
        echo "tahun_id: $tahun_id<br>";
        
        try {
            $data = [
                'nama_unit' => trim($_POST['nama_unit'] ?? ''),
                'alamat_unit' => trim($_POST['alamat_unit'] ?? ''),
                'nama_penanggung_jawab' => trim($_POST['nama_penanggung_jawab'] ?? ''),
                'jumlah_arsiparis' => (int)($_POST['jumlah_arsiparis'] ?? 0),
                'jumlah_pengelola_arsip' => (int)($_POST['jumlah_pengelola_arsip'] ?? 0),
                'volume_arsip_inaktif' => (int)($_POST['volume_arsip_inaktif'] ?? 0),
                'jumlah_arsip_inaktif_terdaftar' => (int)($_POST['jumlah_arsip_inaktif_terdaftar'] ?? 0),
                'jumlah_pengguna_arsip' => (int)($_POST['jumlah_pengguna_arsip'] ?? 0),
                'tahun_arsip_inaktif_tertua' => trim($_POST['tahun_arsip_inaktif_tertua'] ?? ''),
                'nama_narahubung' => trim($_POST['nama_narahubung'] ?? ''),
                'nomor_hp' => trim($_POST['nomor_hp'] ?? '')
            ];
            
            echo "<h3>Data Array:</h3>";
            echo "<pre>";
            print_r($data);
            echo "</pre>";
            
            // Test insert
            $data['tahun_id'] = $tahun_id;
            $data['opd_id'] = $opd_id;
            $data['unit_kearsipan_id'] = $unit_id;
            
            $columns = implode(', ', array_keys($data));
            $placeholders = str_repeat('?,', count($data) - 1) . '?';
            $sql = "INSERT INTO data_umum_uk ($columns) VALUES ($placeholders)";
            
            echo "<h3>SQL Query:</h3>";
            echo "<code>$sql</code><br>";
            
            echo "<h3>Values:</h3>";
            echo "<pre>";
            print_r(array_values($data));
            echo "</pre>";
            
            $stmt = $db->prepare($sql);
            $result = $stmt->execute(array_values($data));
            
            if ($result) {
                echo "<div style='color:green'><h3>✅ SUCCESS: Data saved successfully!</h3></div>";
                echo "Inserted ID: " . $db->lastInsertId();
            } else {
                echo "<div style='color:red'><h3>❌ FAILED: Could not save data</h3></div>";
            }
            
        } catch (Exception $e) {
            echo "<div style='color:red'><h3>❌ ERROR: " . $e->getMessage() . "</h3></div>";
        }
    }
} else {
    ?>
    <form method="post">
        <input type="hidden" name="action" value="save_uk">
        <input type="hidden" name="unit_id" value="23">
        <input type="hidden" name="opd_id" value="15">
        <input type="hidden" name="tahun_id" value="2">
        
        <label>Nama Unit:</label><br>
        <input type="text" name="nama_unit" value="Test Form Debug" required><br><br>
        
        <label>Alamat Unit:</label><br>
        <input type="text" name="alamat_unit" value="Test Address"><br><br>
        
        <label>Nama Penanggung Jawab:</label><br>
        <input type="text" name="nama_penanggung_jawab" value="Test PJ"><br><br>
        
        <label>Jumlah Arsiparis:</label><br>
        <input type="number" name="jumlah_arsiparis" value="5"><br><br>
        
        <button type="submit">Test Submit</button>
    </form>
    <?php
}
?>
