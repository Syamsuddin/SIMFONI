<?php
/**
 * SIMFONI - setup_messaging_system.php
 * 
 * Setup script untuk sistem pesan SIMFONI.
 * Membuat tabel dan data sample untuk testing.
 * 
 * @filename    setup_messaging_system.php
 * @description Setup script untuk sistem pesan SIMFONI
 * @author      Syams
 * @created     August 18, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     1.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/lib/config.php';

try {
    echo "🚀 Setting up SIMFONI Messaging System...\n\n";
    
    if (!$db) {
        throw new Exception("Database connection failed");
    }
    
    // Read SQL migration file
    $sql = file_get_contents(__DIR__ . '/db/migrations/create_messaging_system.sql');
    
    if (!$sql) {
        throw new Exception("Could not read migration file");
    }
    
    // Split and execute SQL statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            echo "Executing: " . substr($statement, 0, 50) . "...\n";
            $db->exec($statement);
        }
    }
    
    echo "\n✅ Database tables created successfully!\n";
    
    // Check if users exist
    echo "� Checking for existing users...\n";
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE status = 'aktif'");
    $stmt->execute();
    $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($userCount > 0) {
        echo "✅ Found {$userCount} active users in system\n";
        
        // Get first user for sample data
        $stmt = $db->prepare("SELECT id FROM users WHERE status = 'aktif' LIMIT 1");
        $stmt->execute();
        $firstUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($firstUser) {
            $userId = $firstUser['id'];
            
            // Create sample notifications
            echo "📝 Creating sample notifications...\n";
            
            $notifications = [
                ['type' => 'system', 'title' => 'Selamat Datang di Sistem Pesan', 'content' => 'Selamat datang di sistem pesan internal SIMFONI. Klik icon pesan di header untuk mulai berkomunikasi.'],
                ['type' => 'reminder', 'title' => 'Fitur Pesan Aktif', 'content' => 'Sistem pesan internal telah aktif. Anda dapat mengirim dan menerima pesan dari pengguna lain.'],
                ['type' => 'alert', 'title' => 'Update Sistem', 'content' => 'Sistem telah diperbarui dengan fitur messaging Phase 1.']
            ];
            
            foreach ($notifications as $notif) {
                $stmt = $db->prepare("
                    INSERT INTO notifications (user_id, type, title, content) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$userId, $notif['type'], $notif['title'], $notif['content']]);
            }
            
            echo "✅ Sample notifications created!\n";
            
            // Create sample message if there are multiple users
            $stmt = $db->prepare("SELECT id FROM users WHERE status = 'aktif' AND id != ? LIMIT 1");
            $stmt->execute([$userId]);
            $secondUser = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($secondUser) {
                echo "📨 Creating sample message...\n";
                
                $stmt = $db->prepare("
                    INSERT INTO messages (sender_id, recipient_id, subject, content) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([
                    $secondUser['id'], 
                    $userId, 
                    'Selamat Datang di SIMFONI Messaging',
                    'Halo! Selamat datang di sistem pesan SIMFONI. Fitur ini memungkinkan Anda untuk berkomunikasi dengan pengguna lain dalam sistem. Selamat menggunakan!'
                ]);
                
                echo "✅ Sample message created!\n";
            }
        }
    } else {
        echo "⚠️  No active users found. Sample data will be created when users are available.\n";
    }
    
    echo "\n🎉 SIMFONI Messaging System setup completed!\n";
    echo "🔗 You can now access the system through the header icons.\n\n";
    
    echo "📋 Features included:\n";
    echo "   - ✅ Internal messaging system\n";
    echo "   - ✅ Real-time notifications\n";
    echo "   - ✅ Message & notification counters\n";
    echo "   - ✅ Simple & clean UI\n";
    echo "   - ✅ Auto-refresh every 30 seconds\n";
    echo "   - ✅ Compose new messages\n";
    echo "   - ✅ Mark as read functionality\n\n";
    
    echo "🚀 Next steps:\n";
    echo "   1. Login to SIMFONI\n";
    echo "   2. Look for message (✉️) and notification (🔔) icons in header\n";
    echo "   3. Click icons to view dropdown menus\n";
    echo "   4. Click 'Lihat Semua Pesan' for full messaging interface\n\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Please check your database configuration and try again.\n";
    
    // Additional debug info
    if (isset($db)) {
        echo "\n🔧 Database connection: ✅ OK\n";
    } else {
        echo "\n🔧 Database connection: ❌ Failed\n";
    }
}
?>
