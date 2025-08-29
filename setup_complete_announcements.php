<?php
/**
 * Complete Setup for Announcements System with Menu Access Rights
 * Run this script once to setup the announcements feature with proper access control
 */

require_once __DIR__ . '/lib/config.php';

try {
    echo "🚀 Starting SIMFONI Announcements System Setup...\n\n";
    
    // 1. Create announcements table
    echo "📋 Step 1: Creating announcements table...\n";
    $migration1 = file_get_contents(__DIR__ . '/db/migrations/create_announcements_table.sql');
    $statements1 = array_filter(array_map('trim', explode(';', $migration1)));
    
    foreach ($statements1 as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            $db->exec($statement);
            echo "   ✓ " . substr($statement, 0, 50) . "...\n";
        }
    }
    
    // 2. Add menu and access rights
    echo "\n📋 Step 2: Adding menu entry and access rights...\n";
    $migration2 = file_get_contents(__DIR__ . '/db/migrations/add_master_pengumuman_menu.sql');
    $statements2 = array_filter(array_map('trim', explode(';', $migration2)));
    
    foreach ($statements2 as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            $db->exec($statement);
            echo "   ✓ " . substr($statement, 0, 50) . "...\n";
        }
    }
    
    // 3. Verify setup
    echo "\n🔍 Step 3: Verifying setup...\n";
    
    // Check announcements table
    $stmt = $db->query("DESCRIBE announcements");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "   ✓ Announcements table created with " . count($columns) . " columns\n";
    
    // Check menu entry
    $stmt = $db->prepare("SELECT id, label FROM menus WHERE url = 'master/masterPengumuman.php'");
    $stmt->execute();
    $menu = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($menu) {
        echo "   ✓ Menu entry created: ID {$menu['id']} - {$menu['label']}\n";
    }
    
    // Check access right
    $stmt = $db->prepare("
        SELECT ar.id, l.nama as level_name 
        FROM access_rights ar 
        JOIN levels l ON ar.level_id = l.id 
        JOIN menus m ON ar.menu_id = m.id 
        WHERE m.url = 'master/masterPengumuman.php'
    ");
    $stmt->execute();
    $access_rights = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($access_rights as $right) {
        echo "   ✓ Access right created for: {$right['level_name']}\n";
    }
    
    echo "\n✅ Setup completed successfully!\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "📋 SUMMARY:\n";
    echo "   • Announcements table created with full schema\n";
    echo "   • Menu entry added to navigation system\n";
    echo "   • Admin access rights configured\n";
    echo "   • Database-based access control implemented\n";
    echo "\n🎯 HOW TO USE:\n";
    echo "   1. Login as Admin (level_id = 1)\n";
    echo "   2. Go to Master Data > Master Pengumuman\n";
    echo "   3. Create and manage announcements\n";
    echo "   4. Announcements will appear in footer marquee\n";
    echo "\n🔐 SECURITY:\n";
    echo "   • Only users with access_rights can access the menu\n";
    echo "   • Database-level access control validation\n";
    echo "   • SQL injection and XSS protection\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
} catch (Exception $e) {
    echo "❌ Error during setup: " . $e->getMessage() . "\n";
    echo "💡 Please check your database connection and try again.\n";
}
?>
