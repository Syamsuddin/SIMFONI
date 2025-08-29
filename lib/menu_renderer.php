<?php
/**
 * SIMFONI - menu_renderer.php
 *
 * Menu Renderer Class for SIMFONI.
 * Generates dynamic navigation based on user roles and permissions from the database.
 *
 * @filename    menu_renderer.php
 * @description Menu Renderer Class untuk dynamic navigation SIMFONI
 * @author      Syams (diperbaiki oleh Gemini)
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.3 (Database-driven)
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

class MenuRenderer {
    private $conn;
    private $user_context;

    public function __construct($db_connection, $user_context) {
        $this->conn = $db_connection;
        $this->user_context = $user_context;
    }

    public function generateNavigation() {
        if (!$this->user_context || !isset($this->user_context['level_id'])) {
            return '';
        }

        $level_id = $this->user_context['level_id'];
        $allowed_menus = $this->getAllowedMenus($level_id);

        if (empty($allowed_menus)) {
            return '';
        }

        $menu_tree = $this->buildMenuTree($allowed_menus);
        return $this->renderNavigationHTML($menu_tree);
    }

    private function getAllowedMenus($level_id) {
        // Fetches menus from the database based on user's level_id and ishow flag.
        $sql = "SELECT m.id, m.label as menu_name, m.url, m.token, m.icon as menu_icon, m.parent_id, m.urutan
                FROM menus m
                JOIN access_rights ar ON m.id = ar.menu_id
                WHERE ar.level_id = ? 
                AND m.ishow = 'y'
                ORDER BY m.parent_id, m.urutan";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$level_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function buildMenuTree(array &$elements, $parentId = 0) {
        $branch = array();
        // parent_id di db bisa null, jadi kita handle itu. 0 biasanya untuk root jika tidak null.
        // Kita akan asumsikan null adalah root.
        $parentId = $parentId == 0 ? null : $parentId;

        foreach ($elements as &$element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildMenuTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[$element['id']] = $element;
                unset($element);
            }
        }
        return $branch;
    }

    private function renderNavigationHTML($menu_tree) {
        if (empty($menu_tree)) {
            return '';
        }
        $html = '<ul class="navbar-nav me-auto mb-2 mb-lg-0">';
        foreach ($menu_tree as $menu) {
            $html .= $this->renderMenuItem($menu);
        }
        $html .= '</ul>';
        return $html;
    }

    private function renderMenuItem($menu) {
        $has_children = !empty($menu['children']);
        
        $url = $menu['token'] ? '?page=' . $menu['token'] : '#';
        $is_active = $this->isCurrentPage($menu['token']);

        $html = '<li class="nav-item' . ($has_children ? ' dropdown' : '') . '">';

        if ($has_children) {
            $active_class = $this->isParentActive($menu) ? ' active' : '';
            $html .= '<a class="nav-link dropdown-toggle' . $active_class . '" href="#" id="navbarDropdown' . $menu['id'] . '" role="button" data-bs-toggle="dropdown" aria-expanded="false">';
            $html .= '<i class="bi ' . ($menu['menu_icon'] ?? 'bi-record-circle') . ' me-2"></i>';
            $html .= htmlspecialchars($menu['menu_name']);
            $html .= '</a>';
            $html .= '<ul class="dropdown-menu" aria-labelledby="navbarDropdown' . $menu['id'] . '">';
            foreach ($menu['children'] as $child) {
                 $html .= $this->renderSubMenuItem($child);
            }
            $html .= '</ul>';
        } else {
            $html .= '<a class="nav-link' . ($is_active ? ' active' : '') . '" href="' . $url . '">';
            $html .= '<i class="bi ' . ($menu['menu_icon'] ?? 'bi-record-circle') . ' me-2"></i>';
            $html .= htmlspecialchars($menu['menu_name']);
            $html .= '</a>';
        }

        $html .= '</li>';
        return $html;
    }
    
    private function renderSubMenuItem($item) {
        $url = $item['token'] ? '?page=' . $item['token'] : '#';
        $is_active = $this->isCurrentPage($item['token']);
        $html = '<li><a class="dropdown-item' . ($is_active ? ' active' : '') . '" href="' . $url . '">';
        $html .= '<i class="bi ' . ($item['menu_icon'] ?? 'bi-record-circle') . ' me-2"></i>';
        $html .= htmlspecialchars($item['menu_name']);
        $html .= '</a></li>';
        return $html;
    }

    private function isCurrentPage($menu_token) {
        if (!$menu_token) return false;
        $current_token = $_GET['page'] ?? 'w3z8rpqd'; // Default token for beranda
        return $current_token === $menu_token;
    }
    
    private function isParentActive($parent_menu) {
        if ($this->isCurrentPage($parent_menu['token'])) {
            return true;
        }
        foreach ($parent_menu['children'] as $child) {
            if ($this->isCurrentPage($child['token'])) {
                return true;
            }
        }
        return false;
    }
}
?>