<?php
/**
 * Setup Announcements System
 * Run this script once to setup the announcements feature
 */

require_once __DIR__ . '/lib/config.php';

try {
    // Read and execute the migration
    $migration = file_get_contents(__DIR__ . '/db/migrations/create_announcements_table.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $migration)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            $db->exec($statement);
            echo "✓ Executed: " . substr($statement, 0, 50) . "...\n";
        }
    }
    
    echo "\n✅ Announcements system setup completed successfully!\n";
    echo "📋 You can now access Master Pengumuman from the admin menu.\n";
    echo "🎯 Announcements will automatically display in the footer marquee.\n\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
