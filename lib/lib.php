<?php
/**
 * SIMFONI - lib.php
 * 
 * Core library functions untuk aplikasi SIMFONI ARSIP.
 * Berisi fungsi-fungsi utility, database operations, dan helper functions.
 * 
 * @filename    lib.php
 * @description A set of functions for the SIMFONI ARSIP application
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/config.php'; // Include database connection (harus $conn = PDO ...)

/**
 * Ambil path file PHP berdasarkan token menu (dari database menus)
 * @param string $token
 * @return string|null Path file PHP, atau null jika tidak ada/invalid
 */

function show($token) {
    
    global $conn, $db;
    
    // Use $db if available, fallback to $conn for compatibility
    $database = $db ?? $conn;
    
    if (empty($token) || $database === null) {
        // Return default beranda.php if no database or token
        return ($token === 'w3z8rpqd') ? 'beranda.php' : null;
    }

    try {
        $sql = "SELECT url FROM menus WHERE token = :token LIMIT 1";
        $stmt = $database->prepare($sql);
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && !empty($row['url'])) {
            $file = $row['url'];
        } else {
            $file = null;
        }
        return $file;
    } catch (Exception $e) {
        // Fallback for database errors
        return ($token === 'w3z8rpqd') ? 'beranda.php' : null;
    }
}

function q($sql, $params = []) {
    global $db;
    if ($db === null) return [];
    
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

function q1($sql, $params = []) {
    global $db;
    if ($db === null) return null;
    
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Render seluruh menu dinamis (sementara tanpa hak akses)
 * @param PDO $conn Koneksi database aktif
 * @param string $side "left"=menu utama, "right"=menu kanan
 * @return string HTML menu siap pakai
 */

function renderMenu($conn, $side = 'left', $level = 1, $is_authenticated = false) {
    // Check if database is available
    if ($conn === null) {
        // Return default public menu when database is not available
        if ($side === 'left') {
            return '
            <li class="nav-item">
                <a class="nav-link" href="?route=beranda">
                    <i class="material-icons">home</i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#bantuan">
                    <i class="material-icons">help</i> Bantuan
                </a>
            </li>';
        } else {
            // Right side menu - login button
            return '
            <li class="nav-item">
                <a class="nav-link btn btn-outline-light mx-2" href="?route=auth/login">
                    <i class="material-icons">login</i> Masuk Sistem
                </a>
            </li>';
        }
    }
    
    try {
        // Indentasi untuk keperluan debugging HTML output
        $indent = str_repeat("    ", $level);

        // Determine user level for access rights
        $user_level_id = 5; // Default: Publik (level 5)
        
        if ($is_authenticated && isset($_SESSION['user_context']['role'])) {
            // Map role to level_id based on sistem yang ada
            switch ($_SESSION['user_context']['role']) {
                case 'ADMIN':
                    $user_level_id = 1; // admin
                    break;
                case 'AUDITOR':
                    $user_level_id = 2; // auditor
                    break;
                case 'PJ_UK':
                    $user_level_id = 3; // Penanggungjawab UK
                    break;
                case 'PJ_UP':
                    $user_level_id = 4; // Penanggungjawab UP
                    break;
                default:
                    $user_level_id = 5; // Publik
            }
        }

        // Query menu based on access rights
        if ($side === 'left' && $level === 1) {
            // Left side main menu
            if ($is_authenticated) {
                // Show menus based on user's access rights, but show User menu specially
                $query = "SELECT DISTINCT m.* FROM menus m 
                         LEFT JOIN access_rights ar ON m.id = ar.menu_id 
                         WHERE m.parent_id IS NULL 
                         AND (ar.level_id = :level_id OR m.label IN ('User', 'Bantuan'))
                         AND m.label != 'Login'
                         AND m.urutan BETWEEN 1 AND 50
                         ORDER BY m.urutan ASC";
            } else {
                // Show public menus + User menu for non-authenticated users
                $query = "SELECT * FROM menus 
                         WHERE parent_id IS NULL 
                         AND label IN ('Beranda', 'Bantuan', 'User')
                         ORDER BY urutan ASC";
            }
        } elseif ($side !== 'left' && $level === 1) {
            // Right side menu - no main menu items for right side, User submenu handles auth
            return '';
        } else {
            // Submenu - use access_rights for all submenus including User submenu
            if ($is_authenticated) {
                $query = "SELECT DISTINCT m.* FROM menus m 
                         INNER JOIN access_rights ar ON m.id = ar.menu_id 
                         WHERE m.parent_id = :parent_id 
                         AND ar.level_id = :level_id
                         ORDER BY m.urutan ASC";
            } else {
                // Check if it's a public submenu (like Bantuan or Login)
                $query = "SELECT DISTINCT m.* FROM menus m 
                         INNER JOIN access_rights ar ON m.id = ar.menu_id 
                         WHERE m.parent_id = :parent_id 
                         AND ar.level_id = 5
                         ORDER BY m.urutan ASC";
            }
        }

        // Prepare and execute query
        $stmt = $conn->prepare($query);
        
        $params = [];
        if ($level > 1) {
            $params[':parent_id'] = $side;
        }
        
        // Add level_id parameter where needed
        if ($is_authenticated && ($side === 'left' || $level > 1)) {
            $params[':level_id'] = $user_level_id;
        }
        // NOTE: For public submenus, level_id = 5 is hard-coded in query, no parameter needed
        
        $stmt->execute($params);

    $html = "";

    while ($menu = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Check for submenus with access rights consideration
        if ($is_authenticated) {
            // For authenticated users, check access rights
            $submenuQ = "SELECT DISTINCT m.* FROM menus m 
                        INNER JOIN access_rights ar ON m.id = ar.menu_id 
                        WHERE m.parent_id = :parent_id 
                        AND ar.level_id = :level_id
                        ORDER BY m.urutan ASC";
            $submenuStmt = $conn->prepare($submenuQ);
            $submenuStmt->execute([':parent_id' => $menu['id'], ':level_id' => $user_level_id]);
        } else {
            // For public users, check access rights for level_id = 5
            $submenuQ = "SELECT DISTINCT m.* FROM menus m 
                        INNER JOIN access_rights ar ON m.id = ar.menu_id 
                        WHERE m.parent_id = :parent_id 
                        AND ar.level_id = 5
                        ORDER BY m.urutan ASC";
            $submenuStmt = $conn->prepare($submenuQ);
            $submenuStmt->execute([':parent_id' => $menu['id']]);
        }

        if ($submenuStmt->rowCount() > 0) {
            // Jika ada submenu, gunakan dropdown
            $icon = $menu['icon'] ? '<i class="bi bi-' . htmlspecialchars($menu['icon']) . ' me-2"></i>' : '';
            $html .= "{$indent}<li class=\"nav-item dropdown\">\n";
            $html .= "{$indent}    <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"menu".htmlspecialchars($menu['id'])."\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">"
                  . $icon . htmlspecialchars($menu['label']) . "</a>\n";
            $html .= "{$indent}    <ul class=\"dropdown-menu\" aria-labelledby=\"menu".htmlspecialchars($menu['id'])."\">\n";
            // Render submenu, kirim $menu['id'] sebagai parent_id
            $html .= renderMenu($conn, $menu['id'], $level + 1, $is_authenticated);
            $html .= "{$indent}    </ul>\n";
            $html .= "{$indent}</li>\n";
        } else {
            // Menu tanpa submenu
            $icon = $menu['icon'] ? '<i class="bi bi-' . htmlspecialchars($menu['icon']) . ' me-2"></i>' : '';
            
            if ($level === 1) {
                // Menu utama (navbar)
                $html .= "{$indent}<li class=\"nav-item\">\n";
                if ($menu['label'] === 'Login' || $menu['label'] === 'Logout') {
                    $href = '?route=' . htmlspecialchars(ltrim(preg_replace('#^(\\./)?page/#','', $menu['url'] ?? ''), '/'));
                    $btnClass = $menu['label'] === 'Logout' ? 'btn btn-outline-danger mx-2' : 'btn btn-outline-light mx-2';
                    $html .= "{$indent}    <a class=\"nav-link {$btnClass}\" href=\"{$href}\">" 
                          . $icon . htmlspecialchars($menu['label']) . "</a>\n";
                } else {
                    $href = '?route=' . htmlspecialchars(ltrim(preg_replace('#^(\\./)?page/#','', $menu['url'] ?? ''), '/'));
                    $html .= "{$indent}    <a class=\"nav-link\" href=\"{$href}\">" . $icon . htmlspecialchars($menu['label']) . "</a>\n";
                }
                $html .= "{$indent}</li>\n";
            } else {
                // Submenu/dropdown item
                $html .= "{$indent}<li>\n";
                $href = '?route=' . htmlspecialchars(ltrim(preg_replace('#^(\\./)?page/#','', $menu['url'] ?? ''), '/'));
                $html .= "{$indent}    <a class=\"dropdown-item\" href=\"{$href}\">" . $icon . htmlspecialchars($menu['label']) . "</a>\n";
                $html .= "{$indent}</li>\n";
            }
        }
    }
    return $html;
    
    } catch (Exception $e) {
        // Return empty string on database error
        return '';
    }
}

?>
