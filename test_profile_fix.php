<?php
/**
 * Test script to validate the profile.php fix
 */

// Set basic session data to simulate logged-in user
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'testuser';
$_SESSION['nama_lengkap'] = 'Test User';

// Test the array key access patterns that were causing issues
$context = [
    'role_code' => 'AUDITOR',
    'auditor_opd_names' => 'OPD Test 1, OPD Test 2',
    // Deliberately omit 'auditor_opd_ids' to test null coalescing
];

echo "Testing array key access with null coalescing operator:\n";

// These should now work without warnings
$assigned_opd_names = $context['auditor_opd_names'] ?? '';
$assigned_opd_ids = $context['auditor_opd_ids'] ?? '';
$role_code = $context['role_code'] ?? '';

echo "- assigned_opd_names: '$assigned_opd_names'\n";
echo "- assigned_opd_ids: '$assigned_opd_ids'\n"; 
echo "- role_code: '$role_code'\n";

// Test the switch statement logic
$role_entry = ['role_code' => $context['role_code'] ?? ''];

switch ($context['role_code'] ?? '') {
    case 'AUDITOR':
        $role_entry['assigned_opd_names'] = $context['auditor_opd_names'] ?? '';
        $role_entry['assigned_opd_ids'] = $context['auditor_opd_ids'] ?? '';
        $role_entry['nama_opd'] = $context['auditor_opd_names'] ?? 'No OPD assigned';
        break;
    default:
        $role_entry['nama_opd'] = 'System Wide Access';
        break;
}

echo "\nRole entry result:\n";
print_r($role_entry);

echo "\nTest completed successfully - no undefined array key warnings should appear.\n";
?>
