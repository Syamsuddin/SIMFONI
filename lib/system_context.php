<?php
/**
 * SIMFONI - system_context.php
 * 
 * System Context Helper untuk SIMFONI.
 * Manages tahun_aktif dan tahapan_aktif context untuk sistem.
 * 
 * @filename    system_context.php
 * @description System Context Helper untuk tahun_aktif dan tahapan_aktif management
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

class SystemContext {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Get currently active tahun (where aktif = 1)
     */
    public function getActiveTahun() {
        try {
            $stmt = $this->conn->prepare("SELECT id, nama_tahun FROM tahun WHERE aktif = 1 LIMIT 1");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (Exception $e) {
            error_log("Error getting active tahun: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Set a specific year as active
     */
    public function setActiveTahun($tahun_id) {
        try {
            // First, deactivate all years
            $stmt = $this->conn->prepare("UPDATE tahun SET aktif = 0");
            $stmt->execute();
            
            // Then activate the specified year
            $stmt = $this->conn->prepare("UPDATE tahun SET aktif = 1 WHERE id = ?");
            $stmt->execute([$tahun_id]);
            
            // Clear cached context to force refresh
            if (isset($_SESSION['system_context'])) {
                unset($_SESSION['system_context']);
            }
            
            return true;
        } catch (Exception $e) {
            error_log("Error setting active tahun: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all available years
     */
    public function getAllTahun() {
        try {
            $stmt = $this->conn->prepare("SELECT id, nama_tahun, aktif FROM tahun ORDER BY nama_tahun DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting all tahun: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get current active evaluation phase based on current date
     */
    public function getActiveTahapan($tahun_id = null) {
        try {
            if (!$tahun_id) {
                $activeTahun = $this->getActiveTahun();
                if (!$activeTahun) {
                    return null;
                }
                $tahun_id = $activeTahun['id'];
            }
            
            $stmt = $this->conn->prepare("
                SELECT id, tahapan as nama_tahapan, mulai, selesai
                FROM jadwal_evaluasi 
                WHERE tahun_id = ? 
                AND CURDATE() BETWEEN mulai AND selesai 
                AND aktif = 1
                ORDER BY mulai ASC
                LIMIT 1
            ");
            $stmt->execute([$tahun_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                return [
                    'id' => $result['id'],
                    'nama_tahapan' => $result['nama_tahapan'],
                    'mulai' => $result['mulai'],
                    'selesai' => $result['selesai'],
                    'is_active' => true
                ];
            }
            
            // If no active phase, get the nearest upcoming phase
            $stmt = $this->conn->prepare("
                SELECT id, tahapan as nama_tahapan, mulai, selesai
                FROM jadwal_evaluasi 
                WHERE tahun_id = ? 
                AND mulai > CURDATE()
                AND aktif = 1
                ORDER BY mulai ASC
                LIMIT 1
            ");
            $stmt->execute([$tahun_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                return [
                    'id' => $result['id'],
                    'nama_tahapan' => $result['nama_tahapan'],
                    'mulai' => $result['mulai'],
                    'selesai' => $result['selesai'],
                    'is_active' => false,
                    'status' => 'upcoming'
                ];
            }
            
            return null;
        } catch (Exception $e) {
            error_log("Error getting active tahapan: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get complete system context
     */
    public function getSystemContext() {
        $tahun_aktif = $this->getActiveTahun();
        $tahapan_aktif = null;
        
        if ($tahun_aktif) {
            $tahapan_aktif = $this->getActiveTahapan($tahun_aktif['id']);
        }
        
        return [
            'tahun_aktif' => $tahun_aktif,
            'tahapan_aktif' => $tahapan_aktif,
            'last_updated' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Check if system context needs refresh
     */
    public function needsRefresh($lastUpdated = null) {
        if (!$lastUpdated) {
            return true;
        }
        
        // Refresh every hour or if date changed
        $lastUpdate = strtotime($lastUpdated);
        $currentTime = time();
        $oneHour = 3600;
        
        // Check if it's been more than an hour or if the date has changed
        if (($currentTime - $lastUpdate) > $oneHour || 
            date('Y-m-d', $lastUpdate) !== date('Y-m-d', $currentTime)) {
            return true;
        }
        
        return false;
    }
}

/**
 * Global helper function to get system context
 * Uses session caching for performance
 */
function getSystemContext() {
    // Check if we have cached context in session
    if (isset($_SESSION['system_context']) && 
        isset($_SESSION['system_context']['last_updated'])) {
        
        // Check if we need to refresh
        $systemContext = new SystemContext($GLOBALS['conn'] ?? $GLOBALS['db']);
        if (!$systemContext->needsRefresh($_SESSION['system_context']['last_updated'])) {
            return $_SESSION['system_context'];
        }
    }
    
    // Get fresh context
    $systemContext = new SystemContext($GLOBALS['conn'] ?? $GLOBALS['db']);
    $context = $systemContext->getSystemContext();
    
    // Cache in session
    $_SESSION['system_context'] = $context;
    
    return $context;
}

/**
 * Helper function to get active tahun
 */
function getActiveTahun() {
    $context = getSystemContext();
    return $context['tahun_aktif'] ?? null;
}

/**
 * Helper function to get active tahapan
 */
function getActiveTahapan() {
    $context = getSystemContext();
    return $context['tahapan_aktif'] ?? null;
}

/**
 * Helper function to refresh system context
 */
function refreshSystemContext() {
    // Clear cached context
    unset($_SESSION['system_context']);
    
    // Get fresh context
    return getSystemContext();
}

/**
 * Helper function to get user selected year from session
 */
function getUserSelectedYear() {
    return $_SESSION['user_selected_year_id'] ?? null;
}

/**
 * Helper function to set user selected year in session
 */
function setUserSelectedYear($year_id) {
    $_SESSION['user_selected_year_id'] = $year_id;
}

/**
 * Check if current user has access to a specific tahapan
 */
function userHasAccessToTahapan($tahapan_id, $user_level = null) {
    if (!$user_level && isset($_SESSION['user_level'])) {
        $user_level = $_SESSION['user_level'];
    }
    
    // Define access rules based on user level and tahapan
    // This can be customized based on business rules
    $accessRules = [
        'ADMIN' => true, // Admin has access to all phases
        'PJ_UK' => ['Pengisian data umum', 'Evaluasi Mandiri', 'Perbaikan Evaluasi Mandiri'],
        'PJ_UP' => ['Penyampaian RHAS', 'Evaluasi Final'],
        'AUDITOR' => ['Penyampaian RHAS', 'Evaluasi Final', 'Penyampaian LAKI']
    ];
    
    if (!isset($accessRules[$user_level])) {
        return false;
    }
    
    if ($accessRules[$user_level] === true) {
        return true; // Admin access
    }
    
    // Get tahapan name
    $tahapan = getActiveTahapan();
    if (!$tahapan || $tahapan['id'] != $tahapan_id) {
        return false;
    }
    
    return in_array($tahapan['nama_tahapan'], $accessRules[$user_level]);
}
