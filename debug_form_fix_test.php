<?php
/**
 * Final Test - Evaluasi Mandiri Form Loading Fix
 */

echo "=== FINAL TEST - FORM LOADING ISSUE FIX ===\n\n";

require_once __DIR__ . '/lib/config.php';

$pdo = $db;

if (!$pdo) {
    die("❌ Database connection failed\n");
}

echo "✅ Database connection established\n\n";

// Test dengan user yang memiliki data
$test_user_id = 21; 
$test_tahun_id = 2;

echo "📋 TESTING WITH USER: $test_user_id, TAHUN: $test_tahun_id\n\n";

// 1. Check jawaban tersimpan
echo "1️⃣ SAVED ANSWERS:\n";
$stmt = $pdo->prepare("
    SELECT instrumen_id, skor_mandiri, updated_at 
    FROM jawaban_evaluasi 
    WHERE tahun_id = ? AND user_id = ? 
    ORDER BY updated_at DESC
");
$stmt->execute([$test_tahun_id, $test_user_id]);
$jawabanTersimpan = [];
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $row) {
    $jawabanTersimpan[$row['instrumen_id']] = [
        'skor' => $row['skor_mandiri'],
        'updated_at' => $row['updated_at']
    ];
    echo "   Instrumen {$row['instrumen_id']}: Skor {$row['skor_mandiri']}\n";
}
echo "\n";

// 2. Check instrumen dan pilihan
echo "2️⃣ INSTRUMEN AND CHOICES:\n";
$stmt = $pdo->prepare("
    SELECT i.id, i.kode, i.pernyataan,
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

foreach ($instrumenList as $instrumen) {
    $instrumen_id = $instrumen['id'];
    echo "   Instrumen {$instrumen_id} ({$instrumen['kode']}):\n";
    
    if (isset($jawabanTersimpan[$instrumen_id])) {
        $savedScore = $jawabanTersimpan[$instrumen_id]['skor'];
        echo "   - Saved Score: $savedScore\n";
        
        // Parse choices and find matching one
        $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
        $matchFound = false;
        
        foreach ($pilihanList as $pilihan) {
            $parts = explode('|', $pilihan);
            if (count($parts) >= 4) {
                $pilihanId = $parts[0];
                $label = $parts[1];
                $nilai = $parts[3];
                
                if (floatval($nilai) == floatval($savedScore)) {
                    echo "   - MATCH: Choice ID $pilihanId, Label '$label', Score $nilai\n";
                    $matchFound = true;
                    break;
                }
            }
        }
        
        if (!$matchFound) {
            echo "   - ❌ NO MATCH found for score $savedScore\n";
        }
    } else {
        echo "   - No saved answer\n";
    }
    echo "\n";
}

// 3. Simulate JavaScript configuration
echo "3️⃣ JAVASCRIPT CONFIG SIMULATION:\n";
$evaluationConfig = [
    'savedAnswers' => $jawabanTersimpan,
    'progress' => [
        'total' => count($instrumenList),
        'answered' => count($jawabanTersimpan),
        'percentage' => count($instrumenList) > 0 ? round((count($jawabanTersimpan) / count($instrumenList)) * 100) : 0
    ],
    'isEditMode' => count($jawabanTersimpan) > 0
];

echo "   Config that will be passed to JavaScript:\n";
echo "   - Total questions: {$evaluationConfig['progress']['total']}\n";
echo "   - Answered questions: {$evaluationConfig['progress']['answered']}\n";
echo "   - Completion percentage: {$evaluationConfig['progress']['percentage']}%\n";
echo "   - Edit mode: " . ($evaluationConfig['isEditMode'] ? 'Yes' : 'No') . "\n";
echo "   - Saved answers JSON: " . json_encode($evaluationConfig['savedAnswers']) . "\n\n";

// 4. Test score matching logic (what JavaScript will do)
echo "4️⃣ SCORE MATCHING TEST:\n";
$matchCount = 0;
$totalToMatch = count($jawabanTersimpan);

foreach ($jawabanTersimpan as $instrumenId => $answerData) {
    $skor = $answerData['skor'];
    
    // Find corresponding instrumen
    $instrumen = null;
    foreach ($instrumenList as $i) {
        if ($i['id'] == $instrumenId) {
            $instrumen = $i;
            break;
        }
    }
    
    if ($instrumen) {
        echo "   Testing instrumen $instrumenId with saved score $skor:\n";
        
        $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
        $found = false;
        
        foreach ($pilihanList as $pilihan) {
            $parts = explode('|', $pilihan);
            if (count($parts) >= 4) {
                $pilihanId = $parts[0];
                $nilai = $parts[3];
                
                // Test the matching logic
                if (floatval($nilai) == floatval($skor)) {
                    echo "   ✅ Would select choice ID $pilihanId (score $nilai)\n";
                    $found = true;
                    $matchCount++;
                    break;
                }
            }
        }
        
        if (!$found) {
            echo "   ❌ No matching choice found for score $skor\n";
        }
    } else {
        echo "   ❌ Instrumen $instrumenId not found in current list\n";
    }
}

echo "\n   MATCHING RESULTS: $matchCount/$totalToMatch answers can be matched\n\n";

// 5. Summary and recommendations
echo "5️⃣ SUMMARY AND STATUS:\n";

if ($matchCount == $totalToMatch && $totalToMatch > 0) {
    echo "   ✅ ALL FIXES SUCCESSFUL!\n";
    echo "   - All saved answers can be properly matched and loaded\n";
    echo "   - JavaScript should now correctly restore form state\n";
    echo "   - Progress indicators will work correctly\n";
} elseif ($matchCount > 0) {
    echo "   ⚠️  PARTIAL SUCCESS:\n";
    echo "   - $matchCount out of $totalToMatch answers can be matched\n";
    echo "   - Some form restoration may not work completely\n";
} else {
    echo "   ❌ ISSUES REMAIN:\n";
    echo "   - No answers can be matched properly\n";
    echo "   - Form restoration will not work\n";
}

if (count($jawabanTersimpan) == 0) {
    echo "   ℹ️  NO DATA TO TEST:\n";
    echo "   - No saved answers found for this user\n";
    echo "   - Test with a user who has completed some evaluation\n";
}

echo "\n=== TEST COMPLETE ===\n";
?>
