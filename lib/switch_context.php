<?php
/**
 * SIMFONI - switch_context.php
 * 
 * Context Switcher API for SIMFONI.
 * Handles context switching untuk tahun dan tahapan aktif.
 * Handles OPD context switching for auditors and admins.
 * 
 * @filename    switch_context.php
 * @description Context Switcher API untuk tahun dan tahapan management
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/role_auth.php';

header('Content-Type: application/json');

$auth = new RoleBasedAuth($conn);

// Check authentication
if (!$auth->isAuthenticated()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Tidak terautentikasi'
    ]);
    exit;
}

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['opd_id'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Parameter opd_id diperlukan'
    ]);
    exit;
}

$target_opd_id = (int)$input['opd_id'];

// Attempt to switch context
$success = $auth->switchOPDContext($target_opd_id);

if ($success) {
    // Get updated OPD name
    $stmt = $conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$target_opd_id]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'message' => 'Konteks berhasil dialihkan',
        'current_opd' => [
            'opd_id' => $target_opd_id,
            'nama_opd' => $opd['nama_opd'] ?? ''
        ]
    ]);
} else {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Anda tidak memiliki akses ke OPD tersebut atau tidak dapat mengubah konteks'
    ]);
}
?>
