<?php
/**
 * SIMFONI - menu_renderer.php
 * 
 * Menu Renderer Class for SIMFONI.
 * Generates dynamic navigation based on user roles and permissions.
 * 
 * @filename    menu_renderer.php
 * @description Menu Renderer Class untuk dynamic navigation SIMFONI
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

class MenuRenderer {
    private $conn;
    private $user_context;
    
    public function __construct($db_connection, $user_context) {
        $this->conn = $db_connection;
        $this->user_context = $user_context;
    }
    
    /**
     * Generate complete navigation based on user role
     */
    public function generateNavigation() {
        if (!$this->user_context) {
            return '';
        }
        
        $role = $this->user_context['role'];
        
        // Get allowed menus for this role
        $allowed_menus = $this->getAllowedMenus($role);
        
        if (empty($allowed_menus)) {
            return '';
        }
        
        // Build hierarchical menu structure
        $menu_tree = $this->buildMenuTree($allowed_menus);
        
        // Render HTML navigation
        return $this->renderNavigationHTML($menu_tree);
    }
    
    /**
     * Get menus accessible by role
     */
    private function getAllowedMenus($role) {
        // For now, we'll use a simple role-based menu system
        // Later this can be moved to database-driven menu_permissions table
        
        $menu_config = [
            'ADMIN' => [
                ['id' => 1, 'parent_id' => null, 'menu_code' => 'dashboard', 'menu_name' => 'Dashboard', 'menu_url' => '/page/beranda.php', 'menu_icon' => 'dashboard', 'sort_order' => 1],
                ['id' => 2, 'parent_id' => null, 'menu_code' => 'master', 'menu_name' => 'Master Data', 'menu_url' => null, 'menu_icon' => 'settings', 'sort_order' => 2],
                ['id' => 21, 'parent_id' => 2, 'menu_code' => 'master_opd', 'menu_name' => 'Master OPD', 'menu_url' => '/page/master/masterOPD.php', 'menu_icon' => 'business', 'sort_order' => 1],
                ['id' => 22, 'parent_id' => 2, 'menu_code' => 'master_user', 'menu_name' => 'Master User', 'menu_url' => '/page/master/masterUser.php', 'menu_icon' => 'people', 'sort_order' => 2],
                ['id' => 23, 'parent_id' => 2, 'menu_code' => 'master_tahun', 'menu_name' => 'Master Tahun', 'menu_url' => '/page/master/masterTahun.php', 'menu_icon' => 'event', 'sort_order' => 3],
                ['id' => 24, 'parent_id' => 2, 'menu_code' => 'master_uk', 'menu_name' => 'Master Unit Kearsipan', 'menu_url' => '/page/master/masterUK.php', 'menu_icon' => 'folder', 'sort_order' => 4],
                ['id' => 25, 'parent_id' => 2, 'menu_code' => 'master_up', 'menu_name' => 'Master Unit Pengolah', 'menu_url' => '/page/master/masterUP.php', 'menu_icon' => 'inventory', 'sort_order' => 5],
                ['id' => 3, 'parent_id' => null, 'menu_code' => 'uk', 'menu_name' => 'Unit Kearsipan', 'menu_url' => null, 'menu_icon' => 'folder_special', 'sort_order' => 3],
                ['id' => 31, 'parent_id' => 3, 'menu_code' => 'uk_data_umum', 'menu_name' => 'Data Umum UK', 'menu_url' => '/page/UK/dataUmum.php', 'menu_icon' => 'info', 'sort_order' => 1],
                ['id' => 32, 'parent_id' => 3, 'menu_code' => 'uk_evaluasi', 'menu_name' => 'Evaluasi Mandiri UK', 'menu_url' => '/page/UK/evaluasiMandiri.php', 'menu_icon' => 'quiz', 'sort_order' => 2],
                ['id' => 4, 'parent_id' => null, 'menu_code' => 'up', 'menu_name' => 'Unit Pengolah', 'menu_url' => null, 'menu_icon' => 'inventory_2', 'sort_order' => 4],
                ['id' => 41, 'parent_id' => 4, 'menu_code' => 'up_data_umum', 'menu_name' => 'Data Umum UP', 'menu_url' => '/page/UP/dataUmum.php', 'menu_icon' => 'info', 'sort_order' => 1],
                ['id' => 42, 'parent_id' => 4, 'menu_code' => 'up_evaluasi', 'menu_name' => 'Evaluasi Mandiri UP', 'menu_url' => '/page/UP/evaluasiMandiri.php', 'menu_icon' => 'quiz', 'sort_order' => 2],
                ['id' => 5, 'parent_id' => null, 'menu_code' => 'auditor', 'menu_name' => 'Auditor', 'menu_url' => null, 'menu_icon' => 'fact_check', 'sort_order' => 5],
                ['id' => 51, 'parent_id' => 5, 'menu_code' => 'audit_uk', 'menu_name' => 'Audit Unit Kearsipan', 'menu_url' => '/page/auditor/auditUK.php', 'menu_icon' => 'fact_check', 'sort_order' => 1],
                ['id' => 52, 'parent_id' => 5, 'menu_code' => 'audit_up', 'menu_name' => 'Audit Unit Pengolah', 'menu_url' => '/page/auditor/auditUP.php', 'menu_icon' => 'verified', 'sort_order' => 2],
                ['id' => 53, 'parent_id' => 5, 'menu_code' => 'audit_rhas', 'menu_name' => 'RHAS', 'menu_url' => '/page/auditor/RHAS.php', 'menu_icon' => 'article', 'sort_order' => 3],
                ['id' => 6, 'parent_id' => null, 'menu_code' => 'laporan', 'menu_name' => 'Laporan', 'menu_url' => null, 'menu_icon' => 'assessment', 'sort_order' => 6],
                ['id' => 61, 'parent_id' => 6, 'menu_code' => 'lap_rhas', 'menu_name' => 'Laporan RHAS', 'menu_url' => '/page/laporan/RHAS.php', 'menu_icon' => 'summarize', 'sort_order' => 1],
                ['id' => 7, 'parent_id' => null, 'menu_code' => 'bantuan', 'menu_name' => 'Bantuan', 'menu_url' => '/page/bantuan/index.php', 'menu_icon' => 'help', 'sort_order' => 7],
            ],
            'PJ_UK' => [
                ['id' => 1, 'parent_id' => null, 'menu_code' => 'dashboard', 'menu_name' => 'Dashboard', 'menu_url' => '/page/beranda.php', 'menu_icon' => 'dashboard', 'sort_order' => 1],
                ['id' => 3, 'parent_id' => null, 'menu_code' => 'uk', 'menu_name' => 'Unit Kearsipan', 'menu_url' => null, 'menu_icon' => 'folder_special', 'sort_order' => 3],
                ['id' => 31, 'parent_id' => 3, 'menu_code' => 'uk_data_umum', 'menu_name' => 'Data Umum UK', 'menu_url' => '/page/UK/dataUmum.php', 'menu_icon' => 'info', 'sort_order' => 1],
                ['id' => 32, 'parent_id' => 3, 'menu_code' => 'uk_evaluasi', 'menu_name' => 'Evaluasi Mandiri UK', 'menu_url' => '/page/UK/evaluasiMandiri.php', 'menu_icon' => 'quiz', 'sort_order' => 2],
                ['id' => 33, 'parent_id' => 3, 'menu_code' => 'uk_rhas', 'menu_name' => 'RHAS UK', 'menu_url' => '/page/UK/RHAS.php', 'menu_icon' => 'description', 'sort_order' => 3],
                ['id' => 6, 'parent_id' => null, 'menu_code' => 'laporan', 'menu_name' => 'Laporan', 'menu_url' => null, 'menu_icon' => 'assessment', 'sort_order' => 6],
                ['id' => 61, 'parent_id' => 6, 'menu_code' => 'lap_rhas', 'menu_name' => 'Laporan RHAS', 'menu_url' => '/page/laporan/RHAS.php', 'menu_icon' => 'summarize', 'sort_order' => 1],
                ['id' => 7, 'parent_id' => null, 'menu_code' => 'bantuan', 'menu_name' => 'Bantuan', 'menu_url' => '/page/bantuan/index.php', 'menu_icon' => 'help', 'sort_order' => 7],
            ],
            'PJ_UP' => [
                ['id' => 1, 'parent_id' => null, 'menu_code' => 'dashboard', 'menu_name' => 'Dashboard', 'menu_url' => '/page/beranda.php', 'menu_icon' => 'dashboard', 'sort_order' => 1],
                ['id' => 4, 'parent_id' => null, 'menu_code' => 'up', 'menu_name' => 'Unit Pengolah', 'menu_url' => null, 'menu_icon' => 'inventory_2', 'sort_order' => 4],
                ['id' => 41, 'parent_id' => 4, 'menu_code' => 'up_data_umum', 'menu_name' => 'Data Umum UP', 'menu_url' => '/page/UP/dataUmum.php', 'menu_icon' => 'info', 'sort_order' => 1],
                ['id' => 42, 'parent_id' => 4, 'menu_code' => 'up_evaluasi', 'menu_name' => 'Evaluasi Mandiri UP', 'menu_url' => '/page/UP/evaluasiMandiri.php', 'menu_icon' => 'quiz', 'sort_order' => 2],
                ['id' => 43, 'parent_id' => 4, 'menu_code' => 'up_rhas', 'menu_name' => 'RHAS UP', 'menu_url' => '/page/UP/RHAS.php', 'menu_icon' => 'description', 'sort_order' => 3],
                ['id' => 6, 'parent_id' => null, 'menu_code' => 'laporan', 'menu_name' => 'Laporan', 'menu_url' => null, 'menu_icon' => 'assessment', 'sort_order' => 6],
                ['id' => 61, 'parent_id' => 6, 'menu_code' => 'lap_rhas', 'menu_name' => 'Laporan RHAS', 'menu_url' => '/page/laporan/RHAS.php', 'menu_icon' => 'summarize', 'sort_order' => 1],
                ['id' => 7, 'parent_id' => null, 'menu_code' => 'bantuan', 'menu_name' => 'Bantuan', 'menu_url' => '/page/bantuan/index.php', 'menu_icon' => 'help', 'sort_order' => 7],
            ],
            'AUDITOR' => [
                ['id' => 1, 'parent_id' => null, 'menu_code' => 'dashboard', 'menu_name' => 'Dashboard', 'menu_url' => '/page/beranda.php', 'menu_icon' => 'dashboard', 'sort_order' => 1],
                ['id' => 5, 'parent_id' => null, 'menu_code' => 'auditor', 'menu_name' => 'Auditor', 'menu_url' => null, 'menu_icon' => 'fact_check', 'sort_order' => 5],
                ['id' => 51, 'parent_id' => 5, 'menu_code' => 'audit_uk', 'menu_name' => 'Audit Unit Kearsipan', 'menu_url' => '/page/auditor/auditUK.php', 'menu_icon' => 'fact_check', 'sort_order' => 1],
                ['id' => 52, 'parent_id' => 5, 'menu_code' => 'audit_up', 'menu_name' => 'Audit Unit Pengolah', 'menu_url' => '/page/auditor/auditUP.php', 'menu_icon' => 'verified', 'sort_order' => 2],
                ['id' => 53, 'parent_id' => 5, 'menu_code' => 'audit_rhas', 'menu_name' => 'RHAS', 'menu_url' => '/page/auditor/RHAS.php', 'menu_icon' => 'article', 'sort_order' => 3],
                ['id' => 6, 'parent_id' => null, 'menu_code' => 'laporan', 'menu_name' => 'Laporan', 'menu_url' => null, 'menu_icon' => 'assessment', 'sort_order' => 6],
                ['id' => 61, 'parent_id' => 6, 'menu_code' => 'lap_rhas', 'menu_name' => 'Laporan RHAS', 'menu_url' => '/page/laporan/RHAS.php', 'menu_icon' => 'summarize', 'sort_order' => 1],
                ['id' => 7, 'parent_id' => null, 'menu_code' => 'bantuan', 'menu_name' => 'Bantuan', 'menu_url' => '/page/bantuan/index.php', 'menu_icon' => 'help', 'sort_order' => 7],
            ]
        ];
        
        return $menu_config[$role] ?? [];
    }
    
    /**
     * Build hierarchical menu tree
     */
    private function buildMenuTree($menus) {
        $tree = [];
        $lookup = [];
        
        // Create lookup array
        foreach ($menus as $menu) {
            $lookup[$menu['id']] = $menu;
            $lookup[$menu['id']]['children'] = [];
        }
        
        // Build tree structure
        foreach ($menus as $menu) {
            if ($menu['parent_id'] === null) {
                $tree[] = &$lookup[$menu['id']];
            } else {
                if (isset($lookup[$menu['parent_id']])) {
                    $lookup[$menu['parent_id']]['children'][] = &$lookup[$menu['id']];
                }
            }
        }
        
        return $tree;
    }
    
    /**
     * Render HTML navigation
     */
    private function renderNavigationHTML($menu_tree) {
        if (empty($menu_tree)) {
            return '';
        }
        
        $html = '<ul class="navbar-nav me-auto">';
        
        foreach ($menu_tree as $menu) {
            $html .= $this->renderMenuItem($menu);
        }
        
        $html .= '</ul>';
        return $html;
    }
    
    /**
     * Render individual menu item
     */
    private function renderMenuItem($menu) {
        $has_children = !empty($menu['children']);
        $is_active = $this->isCurrentPage($menu['menu_url']);
        
        if ($has_children) {
            // Parent menu with dropdown
            $html = '<li class="nav-item dropdown">';
            $html .= '<a class="nav-link dropdown-toggle' . ($is_active ? ' active' : '') . '" href="#" role="button" data-bs-toggle="dropdown">';
            $html .= '<i class="material-icons me-1">' . ($menu['menu_icon'] ?? 'circle') . '</i>';
            $html .= htmlspecialchars($menu['menu_name']);
            $html .= '</a>';
            
            // Render dropdown menu
            $html .= '<ul class="dropdown-menu">';
            foreach ($menu['children'] as $child) {
                $child_url = $child['menu_url'] ? '/simfoni' . $child['menu_url'] : '#';
                $child_active = $this->isCurrentPage($child['menu_url']);
                
                $html .= '<li><a class="dropdown-item' . ($child_active ? ' active' : '') . '" href="' . $child_url . '">';
                $html .= '<i class="material-icons me-2">' . ($child['menu_icon'] ?? 'circle') . '</i>';
                $html .= htmlspecialchars($child['menu_name']);
                $html .= '</a></li>';
            }
            $html .= '</ul>';
            
        } else {
            // Single menu item
            $url = $menu['menu_url'] ? '/simfoni' . $menu['menu_url'] : '#';
            $html = '<li class="nav-item">';
            $html .= '<a class="nav-link' . ($is_active ? ' active' : '') . '" href="' . $url . '">';
            $html .= '<i class="material-icons me-1">' . ($menu['menu_icon'] ?? 'circle') . '</i>';
            $html .= htmlspecialchars($menu['menu_name']);
            $html .= '</a>';
        }
        
        $html .= '</li>';
        return $html;
    }
    
    /**
     * Check if current page matches menu URL
     */
    private function isCurrentPage($menu_url) {
        if (!$menu_url) return false;
        
        $current_path = $_SERVER['REQUEST_URI'] ?? '';
        $menu_path = '/simfoni' . $menu_url;
        
        return strpos($current_path, $menu_path) !== false;
    }
    
    /**
     * Check if user has specific permission for menu
     */
    public function hasPermission($menu_code, $permission_type = 'view') {
        if (!$this->user_context) {
            return false;
        }
        
        $role = $this->user_context['role'];
        
        // For now, use simple role-based permissions
        // Later this can be moved to database-driven permission system
        
        $permission_map = [
            'ADMIN' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            'PJ_UK' => [
                'view' => true, 
                'create' => in_array($menu_code, ['uk_data_umum', 'uk_evaluasi', 'uk_rhas']),
                'edit' => in_array($menu_code, ['uk_data_umum', 'uk_evaluasi', 'uk_rhas']),
                'delete' => false
            ],
            'PJ_UP' => [
                'view' => true,
                'create' => in_array($menu_code, ['up_data_umum', 'up_evaluasi', 'up_rhas']),
                'edit' => in_array($menu_code, ['up_data_umum', 'up_evaluasi', 'up_rhas']),
                'delete' => false
            ],
            'AUDITOR' => [
                'view' => true,
                'create' => in_array($menu_code, ['audit_uk', 'audit_up', 'audit_rhas']),
                'edit' => in_array($menu_code, ['audit_uk', 'audit_up', 'audit_rhas']),
                'delete' => false
            ]
        ];
        
        return $permission_map[$role][$permission_type] ?? false;
    }
    
    /**
     * Generate breadcrumb navigation
     */
    public function generateBreadcrumb($current_menu_code) {
        $allowed_menus = $this->getAllowedMenus($this->user_context['role']);
        
        // Find current menu and its parents
        $current_menu = null;
        $parent_menu = null;
        
        foreach ($allowed_menus as $menu) {
            if ($menu['menu_code'] === $current_menu_code) {
                $current_menu = $menu;
                break;
            }
        }
        
        if (!$current_menu) {
            return '<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Unknown</li></ol></nav>';
        }
        
        // Find parent if exists
        if ($current_menu['parent_id']) {
            foreach ($allowed_menus as $menu) {
                if ($menu['id'] === $current_menu['parent_id']) {
                    $parent_menu = $menu;
                    break;
                }
            }
        }
        
        $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
        $html .= '<li class="breadcrumb-item"><a href="/simfoni/"><i class="material-icons">home</i></a></li>';
        
        if ($parent_menu) {
            $html .= '<li class="breadcrumb-item">' . htmlspecialchars($parent_menu['menu_name']) . '</li>';
        }
        
        $html .= '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars($current_menu['menu_name']) . '</li>';
        $html .= '</ol></nav>';
        
        return $html;
    }
    
    /**
     * Generate context switcher for multi-OPD users
     */
    public function generateContextSwitcher() {
        if (!$this->user_context || !$this->user_context['can_switch_context']) {
            return '';
        }
        
        $available_opd = $this->user_context['available_opd'];
        if (count($available_opd) <= 1) {
            return '';
        }
        
        $current_opd_id = $_SESSION['current_opd_id'] ?? null;
        
        $html = '<div class="context-switcher mb-3">';
        $html .= '<label class="form-label"><i class="material-icons me-1">business</i>OPD yang sedang diakses:</label>';
        $html .= '<select class="form-select" id="opdContextSwitcher">';
        
        foreach ($available_opd as $opd) {
            $selected = ($opd['opd_id'] == $current_opd_id) ? 'selected' : '';
            $html .= '<option value="' . $opd['opd_id'] . '" ' . $selected . '>';
            $html .= htmlspecialchars($opd['nama_opd']);
            $html .= '</option>';
        }
        
        $html .= '</select></div>';
        
        // JavaScript for context switching
        $html .= '<script>
        document.getElementById("opdContextSwitcher").addEventListener("change", function() {
            const opd_id = this.value;
            fetch("/simfoni/lib/switch_context.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({opd_id: opd_id})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("Terjadi kesalahan saat mengubah konteks");
            });
        });
        </script>';
        
        return $html;
    }
}
?>
