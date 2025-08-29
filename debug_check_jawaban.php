<?php
/**
 * Quick Database Check for Evaluasi Mandiri
 */

require_once __DIR__ . '/lib/config.php';

$pdo = $db;

if (!$pdo) {
    die("❌ Database connection failed\n");
}

echo "=== CHECKING JAWABAN_EVALUASI TABLE ===\n\n";

// Check table structure
echo "1️⃣ Table Structure:\n";
$stmt = $pdo->query("DESCRIBE jawaban_evaluasi");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($columns as $col) {
    echo "   {$col['Field']} - {$col['Type']} - {$col['Null']} - {$col['Key']}\n";
}
echo "\n";

// Check all saved answers
echo "2️⃣ All Saved Answers:\n";
$stmt = $pdo->query("SELECT user_id, instrumen_id, skor_mandiri, created_at, updated_at FROM jawaban_evaluasi ORDER BY updated_at DESC LIMIT 20");
$answers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($answers)) {
    echo "   No answers found in database\n";
} else {
    foreach ($answers as $answer) {
        echo "   User {$answer['user_id']}, Instrumen {$answer['instrumen_id']}, Score: {$answer['skor_mandiri']}, Updated: {$answer['updated_at']}\n";
    }
}
echo "\n";

// Check user dengan jawaban terbanyak
echo "3️⃣ Users with Most Answers:\n";
$stmt = $pdo->query("SELECT user_id, COUNT(*) as answer_count FROM jawaban_evaluasi GROUP BY user_id ORDER BY answer_count DESC LIMIT 5");
$userStats = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($userStats)) {
    echo "   No user statistics available\n";
} else {
    foreach ($userStats as $stat) {
        echo "   User {$stat['user_id']}: {$stat['answer_count']} answers\n";
    }
}
echo "\n";

// Check recent activity (last 24 hours)
echo "4️⃣ Recent Activity (last 24h):\n";
$stmt = $pdo->query("SELECT user_id, instrumen_id, skor_mandiri, updated_at FROM jawaban_evaluasi WHERE updated_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) ORDER BY updated_at DESC");
$recentAnswers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($recentAnswers)) {
    echo "   No recent activity found\n";
} else {
    foreach ($recentAnswers as $answer) {
        echo "   User {$answer['user_id']}, Instrumen {$answer['instrumen_id']}, Score: {$answer['skor_mandiri']}, Time: {$answer['updated_at']}\n";
    }
}
echo "\n";

echo "=== CHECK COMPLETE ===\n";
?>
