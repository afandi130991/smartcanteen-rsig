<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get all active menus for a specific role
    public function get_menus_by_role($role_id) {
        // Select menus that are active AND allowed for this role
        $this->db->select('menus.*');
        $this->db->from('menus');
        $this->db->join('role_access', 'role_access.menu_id = menus.id');
        $this->db->where('role_access.role_id', $role_id);
        $this->db->where('menus.is_active', 1);
        $this->db->order_by('menus.order_no', 'ASC');
        $query = $this->db->get();
        return $this->build_tree($query->result_array());
    }

    // Helper to get flat list of allowed URLs for permission checking
    public function get_allowed_urls($role_id) {
        $this->db->select('menus.url');
        $this->db->from('menus');
        $this->db->join('role_access', 'role_access.menu_id = menus.id');
        $this->db->where('role_access.role_id', $role_id);
        $this->db->where('menus.is_active', 1);
        $query = $this->db->get();
        return array_column($query->result_array(), 'url');
    }

    // Helper to build recursive tree
    private function build_tree(array $elements, $parentId = NULL) {
        $branch = array();
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->build_tree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }
        return $branch;
    }
}
