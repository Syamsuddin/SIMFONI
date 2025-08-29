<?php
/**
 * Debug Script - Analisis Proses Loading Form Evaluasi Mandiri UK
 * 
 * Menganalisis mengapa form gagal update setelah penyimpanan
 */

echo "=== DEBUG EVALUASI MANDIRI UK - PROSES LOADING ===\n\n";

// Include config dan koneksi database
require_once __DIR__ . '/lib/config.php';

// Gunakan koneksi database
$pdo = $db;

if (!$pdo) {
    die("❌ Database connection failed\n");
}

echo "✅ Database connection established\n\n";

// Test parameters
$test_user_id = 21; // User dengan data tersimpan
$test_tahun_id = 2; // Sample tahun_id

echo "📋 TEST PARAMETERS:\n";
echo "   User ID: $test_user_id\n";
echo "   Tahun ID: $test_tahun_id\n\n";

// 1. Cek data instrumen yang tersedia
echo "1️⃣ CHECKING INSTRUMEN DATA:\n";
$stmt = $pdo->prepare("
    SELECT i.*, 
           GROUP_CONCAT(
               CONCAT(pj.id, '|', pj.label, '|', pj.deskripsi, '|', pj.nilai) 
               ORDER BY pj.nilai ASC SEPARATOR '~'
           ) as pilihan_jawaban
    FROM instrumen i 
    LEFT JOIN pilihan_jawaban pj ON i.id = pj.instrumen_id
    WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
    GROUP BY i.id
    ORDER BY i.urutan ASC, i.kode ASC
");
$stmt->execute([$test_tahun_id]);
$instrumenList = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "   Total instrumen: " . count($instrumenList) . "\n";
if (count($instrumenList) > 0) {
    echo "   Sample instrumen: " . $instrumenList[0]['kode'] . " - " . substr($instrumenList[0]['pernyataan'], 0, 50) . "...\n";
    echo "   Sample pilihan: " . substr($instrumenList[0]['pilihan_jawaban'], 0, 100) . "...\n";
}
echo "\n";

// 2. Cek jawaban yang sudah tersimpan
echo "2️⃣ CHECKING SAVED ANSWERS:\n";
$stmt = $pdo->prepare("
    SELECT instrumen_id, skor_mandiri, created_at, updated_at 
    FROM jawaban_evaluasi 
    WHERE tahun_id = ? AND user_id = ? 
    ORDER BY updated_at DESC
");
$stmt->execute([$test_tahun_id, $test_user_id]);
$jawabanTersimpan = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "   Total jawaban tersimpan: " . count($jawabanTersimpan) . "\n";
foreach ($jawabanTersimpan as $jawaban) {
    echo "   - Instrumen {$jawaban['instrumen_id']}: Skor {$jawaban['skor_mandiri']} (Updated: {$jawaban['updated_at']})\n";
}
echo "\n";

// 3. Test proses mapping jawaban ke pilihan
echo "3️⃣ TESTING ANSWER MAPPING PROCESS:\n";
if (!empty($jawabanTersimpan) && !empty($instrumenList)) {
    $sampleInstrumenId = $jawabanTersimpan[0]['instrumen_id'];
    $sampleSkor = $jawabanTersimpan[0]['skor_mandiri'];
    
    // Cari instrumen yang sesuai
    $sampleInstrumen = null;
    foreach ($instrumenList as $instrumen) {
        if ($instrumen['id'] == $sampleInstrumenId) {
            $sampleInstrumen = $instrumen;
            break;
        }
    }
    
    if ($sampleInstrumen) {
        echo "   Sample mapping for instrumen ID: $sampleInstrumenId\n";
        echo "   Saved score: $sampleSkor\n";
        echo "   Available choices:\n";
        
        $pilihanList = explode('~', $sampleInstrumen['pilihan_jawaban']);
        $jawabanTerpilih = null;
        
        foreach ($pilihanList as $pilihan) {
            $parts = explode('|', $pilihan);
            if (count($parts) >= 4) {
                $pilihanId = $parts[0];
                $label = $parts[1];
                $nilai = $parts[3];
                
                $isSelected = (intval($nilai) == $sampleSkor);
                if ($isSelected) {
                    $jawabanTerpilih = intval($pilihanId);
                }
                
                echo "     - Choice ID: $pilihanId, Label: $label, Value: $nilai " . ($isSelected ? "← SELECTED" : "") . "\n";
            }
        }
        
        if ($jawabanTerpilih) {
            echo "   ✅ Mapping successful: Choice ID $jawabanTerpilih should be selected\n";
        } else {
            echo "   ❌ Mapping failed: No choice found for score $sampleSkor\n";
        }
    } else {
        echo "   ⚠️  Sample instrumen not found in current list\n";
    }
} else {
    echo "   ⚠️  No data available for mapping test\n";
}
echo "\n";

// 4. Test simulasi proses POST save
echo "4️⃣ SIMULATING SAVE PROCESS:\n";
if (!empty($instrumenList)) {
    $testInstrumenId = $instrumenList[0]['id'];
    $testPilihanSample = explode('~', $instrumenList[0]['pilihan_jawaban'])[0];
    $testParts = explode('|', $testPilihanSample);
    
    if (count($testParts) >= 4) {
        $testPilihanId = $testParts[0];
        $testSkor = $testParts[3];
        
        echo "   Test save parameters:\n";
        echo "   - Instrumen ID: $testInstrumenId\n";
        echo "   - Pilihan ID: $testPilihanId\n";
        echo "   - Score: $testSkor\n";
        
        // Check if answer already exists
        $stmt = $pdo->prepare("SELECT id FROM jawaban_evaluasi WHERE tahun_id = ? AND user_id = ? AND instrumen_id = ?");
        $stmt->execute([$test_tahun_id, $test_user_id, $testInstrumenId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing) {
            echo "   ✅ Would UPDATE existing answer (ID: {$existing['id']})\n";
        } else {
            echo "   ✅ Would INSERT new answer\n";
        }
    }
}
echo "\n";

// 5. Test proses redirect dan parameter success
echo "5️⃣ TESTING REDIRECT PROCESS:\n";
echo "   Current URL simulation: http://localhost/simfoni/index.php?page=evaluasiMandiri\n";

// Simulate query building process
$query = ['page' => 'evaluasiMandiri'];
$query['success'] = 1;
$redirectUrl = 'index.php?' . http_build_query($query);

echo "   Redirect URL: $redirectUrl\n";
echo "   Success parameter: " . (isset($query['success']) && $query['success'] == '1' ? "SET" : "NOT SET") . "\n";
echo "\n";

// 6. Analisis potential issues
echo "6️⃣ POTENTIAL ISSUES ANALYSIS:\n";
$issues = [];

// Check transaction rollback scenarios
if (empty($jawabanTersimpan)) {
    $issues[] = "No saved answers found - check if save process is working";
}

// Check instrumen availability
if (empty($instrumenList)) {
    $issues[] = "No instrumen found - check instrumen table data";
}

// Check mapping logic
if (!empty($jawabanTersimpan) && !empty($instrumenList)) {
    $mappingIssues = 0;
    foreach ($jawabanTersimpan as $jawaban) {
        $instrumen_id = $jawaban['instrumen_id'];
        $skor = $jawaban['skor_mandiri'];
        
        // Find corresponding instrumen
        $instrumen = null;
        foreach ($instrumenList as $i) {
            if ($i['id'] == $instrumen_id) {
                $instrumen = $i;
                break;
            }
        }
        
        if ($instrumen) {
            $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
            $found = false;
            foreach ($pilihanList as $pilihan) {
                $parts = explode('|', $pilihan);
                if (count($parts) >= 4 && intval($parts[3]) == $skor) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $mappingIssues++;
            }
        }
    }
    
    if ($mappingIssues > 0) {
        $issues[] = "$mappingIssues answers cannot be mapped back to choices";
    }
}

if (empty($issues)) {
    echo "   ✅ No obvious issues detected\n";
} else {
    echo "   ⚠️  Potential issues found:\n";
    foreach ($issues as $issue) {
        echo "     - $issue\n";
    }
}

echo "\n";

// 7. Recommendations
echo "7️⃣ RECOMMENDATIONS:\n";
echo "   1. Check error logs during save process\n";
echo "   2. Verify POST-Redirect-GET pattern is working\n";
echo "   3. Ensure JavaScript loadSavedAnswers() function runs after page load\n";
echo "   4. Test with browser developer tools to see form state changes\n";
echo "   5. Check if any JavaScript errors prevent form updates\n";
echo "   6. Verify session data persistence across redirects\n";

echo "\n=== DEBUG COMPLETE ===\n";
?>
