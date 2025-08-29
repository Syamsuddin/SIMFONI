<?php
/**
 * SIMFONI - Debug User Messaging Issue
 * 
 * Script untuk debug masalah user "caca" tidak bisa kirim pesan
 */

require_once __DIR__ . '/../../lib/config.php';

echo "🔍 SIMFONI Messaging Debug Tool\n";
echo "===============================\n\n";

if (!$db) {
    die("❌ Error: Database connection not available\n");
}

try {
    // 1. Cari user "caca"
    echo "1️⃣ Mencari user 'caca'...\n";
    $stmt = $db->prepare("SELECT id, username, nama_lengkap, level_id, status FROM users WHERE username = 'caca'");
    $stmt->execute();
    $caca_user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$caca_user) {
        echo "❌ User 'caca' tidak ditemukan\n";
        
        // Tampilkan semua user untuk reference
        echo "\n📋 Daftar semua user:\n";
        $all_users = $db->query("SELECT id, username, nama_lengkap, level_id, status FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($all_users as $user) {
            echo "  • ID:{$user['id']} | {$user['username']} | {$user['nama_lengkap']} | Level:{$user['level_id']} | {$user['status']}\n";
        }
        exit;
    }
    
    echo "✅ User 'caca' ditemukan:\n";
    echo "   ID: {$caca_user['id']}\n";
    echo "   Nama: {$caca_user['nama_lengkap']}\n";
    echo "   Level: {$caca_user['level_id']}\n";
    echo "   Status: {$caca_user['status']}\n\n";
    
    // 2. Cari user admin (syam)
    echo "2️⃣ Mencari user admin 'syam'...\n";
    $stmt = $db->prepare("SELECT id, username, nama_lengkap, level_id, status FROM users WHERE username = 'syam'");
    $stmt->execute();
    $admin_user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin_user) {
        echo "❌ User 'syam' tidak ditemukan\n";
        
        // Cari admin lain
        $admin_alt = $db->query("SELECT id, username, nama_lengkap, level_id, status FROM users WHERE level_id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if ($admin_alt) {
            $admin_user = $admin_alt;
            echo "✅ Admin alternatif ditemukan: {$admin_user['username']}\n";
        } else {
            echo "❌ Tidak ada admin ditemukan\n";
            exit;
        }
    }
    
    echo "✅ Admin user ditemukan:\n";
    echo "   ID: {$admin_user['id']}\n";
    echo "   Nama: {$admin_user['nama_lengkap']}\n";
    echo "   Level: {$admin_user['level_id']}\n";
    echo "   Status: {$admin_user['status']}\n\n";
    
    // 3. Test validasi canSendMessageTo
    echo "3️⃣ Testing canSendMessageTo function...\n";
    
    // Load the function
    require_once __DIR__ . '/../../lib/messaging_api.php';
    
    // Test caca -> admin
    $can_send_to_admin = canSendMessageTo($db, $caca_user['id'], $admin_user['id']);
    echo "   caca → admin: " . ($can_send_to_admin ? "✅ ALLOWED" : "❌ BLOCKED") . "\n";
    
    // Test admin -> caca
    $can_receive_from_admin = canSendMessageTo($db, $admin_user['id'], $caca_user['id']);
    echo "   admin → caca: " . ($can_receive_from_admin ? "✅ ALLOWED" : "❌ BLOCKED") . "\n";
    
    // Test caca -> caca (self)
    $can_send_to_self = canSendMessageTo($db, $caca_user['id'], $caca_user['id']);
    echo "   caca → caca: " . ($can_send_to_self ? "✅ ALLOWED" : "❌ BLOCKED") . "\n\n";
    
    // 4. Cek assignment OPD untuk user caca
    echo "4️⃣ Checking OPD assignments for caca...\n";
    $stmt = $db->prepare("
        SELECT uoa.*, o.nama_opd 
        FROM user_opd_assignments uoa 
        JOIN opd o ON uoa.opd_id = o.id 
        WHERE uoa.user_id = ?
    ");
    $stmt->execute([$caca_user['id']]);
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($assignments)) {
        echo "   ⚠️ Tidak ada assignment OPD untuk user caca\n";
    } else {
        echo "   ✅ Assignment OPD ditemukan:\n";
        foreach ($assignments as $assign) {
            echo "     • OPD: {$assign['nama_opd']}\n";
            echo "     • Role: {$assign['role_in_opd']}\n";
            echo "     • Tahun: {$assign['tahun_id']}\n";
        }
    }
    echo "\n";
    
    // 5. Cek pesan yang dikirim ke/dari caca
    echo "5️⃣ Checking existing messages for caca...\n";
    
    // Messages TO caca
    $stmt = $db->prepare("
        SELECT m.*, u.nama_lengkap as sender_name 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE m.recipient_id = ? 
        ORDER BY m.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$caca_user['id']]);
    $messages_to = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "   📬 Messages TO caca (" . count($messages_to) . "):\n";
    if (empty($messages_to)) {
        echo "     • Tidak ada pesan masuk\n";
    } else {
        foreach ($messages_to as $msg) {
            echo "     • From: {$msg['sender_name']} | Subject: {$msg['subject']} | {$msg['created_at']}\n";
        }
    }
    
    // Messages FROM caca
    $stmt = $db->prepare("
        SELECT m.*, u.nama_lengkap as recipient_name 
        FROM messages m 
        JOIN users u ON m.recipient_id = u.id 
        WHERE m.sender_id = ? 
        ORDER BY m.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$caca_user['id']]);
    $messages_from = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "   📤 Messages FROM caca (" . count($messages_from) . "):\n";
    if (empty($messages_from)) {
        echo "     • Tidak ada pesan keluar\n";
    } else {
        foreach ($messages_from as $msg) {
            echo "     • To: {$msg['recipient_name']} | Subject: {$msg['subject']} | {$msg['created_at']}\n";
        }
    }
    echo "\n";
    
    // 6. Level mapping
    echo "6️⃣ Level mapping reference:\n";
    $levels = $db->query("SELECT * FROM levels ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($levels as $level) {
        echo "   • Level {$level['id']}: {$level['nama_level']}\n";
    }
    echo "\n";
    
    // 7. Recommendations
    echo "🔧 DIAGNOSIS & RECOMMENDATIONS:\n";
    echo "===============================\n";
    
    if ($caca_user['status'] !== 'aktif') {
        echo "❌ ISSUE: User caca status = '{$caca_user['status']}' (harus 'aktif')\n";
        echo "   FIX: UPDATE users SET status='aktif' WHERE username='caca';\n";
    }
    
    if ($can_send_to_admin) {
        echo "✅ GOOD: Validasi canSendMessageTo sudah benar\n";
        echo "   User caca seharusnya bisa mengirim pesan ke admin\n";
    } else {
        echo "❌ ISSUE: Validasi canSendMessageTo memblokir caca → admin\n";
        echo "   FIX: Check function canSendMessageTo() di messaging_api.php\n";
    }
    
    if (empty($assignments) && $caca_user['level_id'] != 1) {
        echo "⚠️ WARNING: User caca tidak memiliki assignment OPD\n";
        echo "   INFO: Untuk personal messaging, ini tidak masalah\n";
        echo "   INFO: Untuk role-based messaging, perlu assignment\n";
    }
    
    echo "\n🎯 NEXT STEPS:\n";
    echo "1. Pastikan user caca status = 'aktif'\n";
    echo "2. Test lagi fungsi reply setelah perbaikan\n";
    echo "3. Check browser console untuk error JavaScript\n";
    echo "4. Check PHP error log untuk detail error\n";
    echo "5. Test dengan user lain untuk perbandingan\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>
