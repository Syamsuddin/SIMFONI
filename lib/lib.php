<?php
/* ------------------------------------------------------------------
 * Filename   : lib.php
 * Description: A set of functions for the SIMFONI ARSIP application
 * Author     : Syams Ideris
 * Created    : 2025-07-12
 * Version    : 1.0.1
 * ------------------------------------------------------------------ */

require_once './lib/config.php'; // Include database connection (harus $conn = PDO ...)

/**
 * Ambil path file PHP berdasarkan token menu (dari database menus)
 * @param string $token
 * @return string|null Path file PHP, atau null jika tidak ada/invalid
 */

function show($token) {
    
    global $conn;
    if (empty($token)) return null;

    $sql = "SELECT url FROM menus WHERE token = :token LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':token' => $token]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['url'])) {
        $file = $row['url'];
    } else {
        $file = null;
    }
    return $file;
}

function q($sql, $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function q1($sql, $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Render seluruh menu dinamis (sementara tanpa hak akses)
 * @param PDO $conn Koneksi database aktif
 * @param string $side "left"=menu utama, "right"=menu kanan
 * @return string HTML menu siap pakai
 */

function renderMenu($conn, $side = 'left', $level = 1) {
    // Indentasi untuk keperluan debugging HTML output
    $indent = str_repeat("    ", $level);

    // Query menu utama/kanan
    if ($side === 'left' && $level === 1) {
        $query = "SELECT * FROM menus WHERE parent_id IS NULL AND urutan BETWEEN 1 AND 8 ORDER BY urutan ASC";
        $stmt = $conn->query($query);
    } elseif ($side !== 'left' && $level === 1) {
        $query = "SELECT * FROM menus WHERE parent_id IS NULL AND urutan >= 98 ORDER BY urutan ASC";
        $stmt = $conn->query($query);
    } else {
        // Untuk submenu, parent_id pasti ada
        $query = "SELECT * FROM menus WHERE parent_id = :parent_id ORDER BY urutan ASC";
        $stmt = $conn->prepare($query);
        $stmt->execute([':parent_id' => $side]);
    }

    $html = "";

    while ($menu = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Cek apakah ada submenu
        $submenuQ = "SELECT * FROM menus WHERE parent_id = :parent_id ORDER BY urutan ASC";
        $submenuStmt = $conn->prepare($submenuQ);
        $submenuStmt->execute([':parent_id' => $menu['id']]);

        if ($submenuStmt->rowCount() > 0) {
            // Jika ada submenu, gunakan dropdown
            $html .= "{$indent}<li class=\"nav-item dropdown\">\n";
            $html .= "{$indent}    <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"menu".htmlspecialchars($menu['id'])."\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">"
                  . htmlspecialchars($menu['label']) . "</a>\n";
            $html .= "{$indent}    <ul class=\"dropdown-menu\" aria-labelledby=\"menu".htmlspecialchars($menu['id'])."\">\n";
            // Render submenu, kirim $menu['id'] sebagai parent_id
            $html .= renderMenu($conn, $menu['id'], $level + 1);
            $html .= "{$indent}    </ul>\n";
            $html .= "{$indent}</li>\n";
        } else {
            // Menu tanpa submenu
            if ($level === 1) {
                // Menu utama (navbar)
                $html .= "{$indent}<li class=\"nav-item\">\n";
                $html .= "{$indent}    <a class=\"nav-link\" href=\"index.php?page=" . htmlspecialchars($menu['token']) . "\">" . htmlspecialchars($menu['label']) . "</a>\n";
                $html .= "{$indent}</li>\n";
            } else {
                // Submenu/dropdown item
                $html .= "{$indent}<li>\n";
                $html .= "{$indent}    <a class=\"dropdown-item\" href=\"index.php?page=" . htmlspecialchars($menu['token']) . "\">" . htmlspecialchars($menu['label']) . "</a>\n";
                $html .= "{$indent}</li>\n";
            }
        }
    }
    return $html;
}


?>
