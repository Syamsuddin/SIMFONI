<?php
/**
 * SIMFONI - Messaging System Data Seeder
 * 
 * Script untuk generate sample data messaging system
 * Includes: 2 messages from admin, 1 system notification, 1 reminder
 * 
 * @filename    seed_messaging_data.php
 * @description Sample data seeder for messaging system
 * @author      Syams
 * @created     August 18, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     1.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

// Ensure we have database connection
if (!$db) {
    die("❌ Error: Database connection not available\n");
}

echo "🚀 SIMFONI Messaging System Data Seeder\n";
echo "======================================\n\n";

try {
    $db->beginTransaction();
    
    // Get admin user ID (level_id = 1)
    $admin_stmt = $db->prepare("SELECT id FROM users WHERE level_id = 1 LIMIT 1");
    $admin_stmt->execute();
    $admin_user = $admin_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin_user) {
        throw new Exception("No admin user found (level_id = 1)");
    }
    $admin_id = $admin_user['id'];
    echo "✅ Admin user found: ID = {$admin_id}\n";
    
    // Get sample users for recipients
    $users_stmt = $db->prepare("SELECT id, nama_lengkap, level_id FROM users WHERE status = 'aktif' AND id != ? ORDER BY level_id LIMIT 10");
    $users_stmt->execute([$admin_id]);
    $users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        throw new Exception("No active users found for recipients");
    }
    echo "✅ Found " . count($users) . " active users for recipients\n\n";
    
    // =====================================================
    // 1. INSERT MESSAGES FROM ADMIN (2 pesan)
    // =====================================================
    
    echo "📬 Seeding Messages from Admin...\n";
    
    $message_stmt = $db->prepare("
        INSERT INTO messages (sender_id, recipient_id, subject, content, is_read, created_at) 
        VALUES (?, ?, ?, ?, FALSE, ?)
    ");
    
    // Message 1: System Update Announcement
    $message1_content = "Selamat pagi,\n\nDengan ini kami informasikan bahwa sistem SIMFONI telah diperbarui ke versi 2.1 dengan fitur-fitur baru:\n\n1. 📬 Sistem pesan internal dengan role-based messaging\n2. 🔔 Notifikasi real-time untuk semua aktivitas\n3. 🔄 Auto-refresh setiap 15-30 detik untuk update terbaru\n4. 💬 Reply functionality dengan quoted messages\n5. 👥 Kategorisasi pesan berdasarkan hierarki organisasi\n\nFitur messaging ini memungkinkan komunikasi yang lebih efektif antar pengguna sistem sesuai dengan aturan hierarki organisasi.\n\nJika ada pertanyaan atau kendala, silakan hubungi administrator sistem.\n\nTerima kasih,\nTim IT SIMFONI";
    
    $recipient1 = $users[0]; // First available user
    $message_stmt->execute([
        $admin_id, 
        $recipient1['id'], 
        'Pengumuman: Update Sistem SIMFONI v2.1', 
        $message1_content,
        date('Y-m-d H:i:s', strtotime('-30 minutes'))
    ]);
    echo "  ✅ Message 1: System update announcement sent to {$recipient1['nama_lengkap']}\n";
    
    // Message 2: Evaluation Reminder
    $message2_content = "Kepada Yth. Penanggungjawab Unit Kearsipan,\n\nKami ingatkan bahwa batas waktu pengisian Evaluasi Mandiri Unit Kearsipan akan berakhir dalam 3 hari ke depan.\n\n**Detail Evaluasi:**\n- Periode: Tahun 2025\n- Batas Waktu: 21 Agustus 2025, 23:59 WITA\n- Status: Belum Selesai\n- Progress: 65% (13 dari 20 instrumen terisi)\n\n**Instrumen yang belum diisi:**\n1. Aspek Kebijakan dan Regulasi (2 instrumen)\n2. Aspek Sumber Daya Manusia (3 instrumen)\n3. Aspek Infrastruktur dan Fasilitas (2 instrumen)\n\nHarap segera melengkapi evaluasi melalui menu \"Evaluasi Mandiri UK\" di sistem SIMFONI.\n\nUntuk bantuan teknis, silakan hubungi administrator sistem.\n\nHormat kami,\nAdministrator SIMFONI";
    
    $recipient2 = $users[1] ?? $users[0]; // Second available user or fallback
    $message_stmt->execute([
        $admin_id, 
        $recipient2['id'], 
        'Reminder: Batas Waktu Evaluasi Mandiri UK', 
        $message2_content,
        date('Y-m-d H:i:s', strtotime('-2 hours'))
    ]);
    echo "  ✅ Message 2: Evaluation reminder sent to {$recipient2['nama_lengkap']}\n\n";
    
    // =====================================================
    // 2. INSERT SYSTEM NOTIFICATION (1 notifikasi sistem)
    // =====================================================
    
    echo "🔧 Seeding System Notifications...\n";
    
    $notification_stmt = $db->prepare("
        INSERT INTO notifications (user_id, type, title, content, is_read, created_at) 
        VALUES (?, ?, ?, ?, FALSE, ?)
    ");
    
    $system_content = "Sistem SIMFONI akan menjalani maintenance rutin pada:\n📅 Minggu, 20 Agustus 2025\n⏰ 01:00 - 03:00 WITA\n\nSelama maintenance, akses sistem akan terbatas. Harap simpan pekerjaan Anda sebelum waktu maintenance.\n\nTerima kasih atas pengertian Anda.";
    
    // Send system notification to all users (up to 5 for demo)
    $notification_count = 0;
    foreach (array_slice($users, 0, 5) as $user) {
        $notification_stmt->execute([
            $user['id'], 
            'system', 
            'Maintenance Sistem Terjadwal', 
            $system_content,
            date('Y-m-d H:i:s', strtotime('-1 hour'))
        ]);
        $notification_count++;
    }
    echo "  ✅ System notification sent to {$notification_count} users\n\n";
    
    // =====================================================
    // 3. INSERT REMINDER NOTIFICATION (1 reminder)
    // =====================================================
    
    echo "⏰ Seeding Reminder Notifications...\n";
    
    $reminder_content = "Pengingat otomatis dari sistem SIMFONI:\n\n🗓️ **Batas Waktu Evaluasi Mandiri UK**\nDeadline: Rabu, 21 Agustus 2025 (23:59 WITA)\n\n📊 **Status Progress Anda:**\n- Total Instrumen: 20\n- Sudah Diisi: 13 instrumen (65%)\n- Belum Diisi: 7 instrumen (35%)\n\n⏰ **Waktu Tersisa: 3 hari**\n\n📝 **Instrumen yang perlu dilengkapi:**\n• Kebijakan dan Regulasi\n• Sumber Daya Manusia\n• Infrastruktur dan Fasilitas\n\nHarap segera lengkapi evaluasi Anda melalui menu \"UK > Evaluasi Mandiri\".\n\nSistem akan mengirim pengingat harian hingga evaluasi selesai.\n\n---\n*Ini adalah notifikasi otomatis dari sistem SIMFONI*";
    
    // Send reminder to users with level_id 3 (PJ UK) if available
    $pj_uk_users = array_filter($users, function($user) { 
        return $user['level_id'] == 3; 
    });
    
    if (empty($pj_uk_users)) {
        // Fallback to any user if no PJ UK found
        $pj_uk_users = [$users[0]];
    }
    
    $reminder_count = 0;
    foreach (array_slice($pj_uk_users, 0, 3) as $user) {
        $notification_stmt->execute([
            $user['id'], 
            'reminder', 
            '⚠️ Deadline Evaluasi Mandiri: 3 Hari Lagi', 
            $reminder_content,
            date('Y-m-d H:i:s', strtotime('-15 minutes'))
        ]);
        $reminder_count++;
    }
    echo "  ✅ Reminder notification sent to {$reminder_count} PJ UK users\n\n";
    
    // =====================================================
    // 4. BONUS: ALERT NOTIFICATION
    // =====================================================
    
    echo "🚨 Seeding Alert Notification...\n";
    
    $alert_content = "Sistem pesan internal SIMFONI telah berhasil diaktifkan!\n\n✅ **Fitur yang tersedia:**\n• Personal messaging untuk semua user\n• Role-based messaging sesuai hierarki\n• Real-time notifications\n• Reply functionality\n• Auto-refresh every 15-30 seconds\n\n👥 **Aturan Pengiriman:**\n• Personal: Semua user bisa kirim ke semua user\n• Admin: Akses penuh ke semua kategori\n• Auditor: Ke auditor lain + staff OPD tugas\n• PJ UK/UP: Sesuai lingkup organisasi\n\n📚 **Dokumentasi lengkap tersedia di:**\n/docs/MESSAGING_SYSTEM_ROLES.md\n\nSelamat menggunakan fitur baru ini untuk komunikasi yang lebih efektif!";
    
    $notification_stmt->execute([
        $admin_id, 
        'alert', 
        '🎉 Sistem Messaging Berhasil Diaktifkan', 
        $alert_content,
        date('Y-m-d H:i:s', strtotime('-5 minutes'))
    ]);
    echo "  ✅ Alert notification sent to admin\n\n";
    
    // Commit transaction
    $db->commit();
    
    // =====================================================
    // 5. VERIFICATION
    // =====================================================
    
    echo "🔍 Verifying seeded data...\n";
    
    // Count messages
    $msg_count_stmt = $db->prepare("SELECT COUNT(*) FROM messages WHERE created_at >= CURDATE()");
    $msg_count_stmt->execute();
    $message_count = $msg_count_stmt->fetchColumn();
    
    // Count notifications  
    $notif_count_stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE created_at >= CURDATE()");
    $notif_count_stmt->execute();
    $notification_count = $notif_count_stmt->fetchColumn();
    
    echo "  📬 Messages created today: {$message_count}\n";
    echo "  🔔 Notifications created today: {$notification_count}\n\n";
    
    // Show recent data
    echo "📋 Recent Messages:\n";
    $recent_msg_stmt = $db->prepare("
        SELECT m.id, u1.nama_lengkap as sender, u2.nama_lengkap as recipient, m.subject, m.created_at 
        FROM messages m 
        JOIN users u1 ON m.sender_id = u1.id 
        JOIN users u2 ON m.recipient_id = u2.id 
        WHERE m.created_at >= CURDATE()
        ORDER BY m.created_at DESC
        LIMIT 5
    ");
    $recent_msg_stmt->execute();
    $recent_messages = $recent_msg_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($recent_messages as $msg) {
        echo "  • [{$msg['id']}] {$msg['sender']} → {$msg['recipient']}: {$msg['subject']}\n";
    }
    
    echo "\n🔔 Recent Notifications:\n";
    $recent_notif_stmt = $db->prepare("
        SELECT n.id, u.nama_lengkap as recipient, n.type, n.title, n.created_at
        FROM notifications n
        JOIN users u ON n.user_id = u.id
        WHERE n.created_at >= CURDATE()
        ORDER BY n.created_at DESC
        LIMIT 5
    ");
    $recent_notif_stmt->execute();
    $recent_notifications = $recent_notif_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($recent_notifications as $notif) {
        echo "  • [{$notif['id']}] {$notif['recipient']}: [{$notif['type']}] {$notif['title']}\n";
    }
    
    echo "\n🎉 SUCCESS: Messaging system seeder completed successfully!\n";
    echo "======================================\n";
    echo "📊 Summary:\n";
    echo "  • 2 messages from admin\n";
    echo "  • 1+ system notifications\n";
    echo "  • 1+ reminder notifications\n";
    echo "  • 1 alert notification\n";
    echo "  • All data timestamped with realistic intervals\n";
    echo "  • Ready for testing messaging functionality\n\n";
    echo "🔗 Next Steps:\n";
    echo "  1. Login to SIMFONI as different users\n";
    echo "  2. Check notification icon for badge count\n";
    echo "  3. Test messaging modal functionality\n";
    echo "  4. Verify role-based recipient filtering\n";
    echo "  5. Test reply functionality\n\n";
    echo "💡 To clear test data later, run:\n";
    echo "  DELETE FROM messages WHERE created_at >= CURDATE();\n";
    echo "  DELETE FROM notifications WHERE created_at >= CURDATE();\n";
    
} catch (Exception $e) {
    $db->rollBack();
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Seeder failed, all changes rolled back.\n";
    exit(1);
}
?>
