<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get user by username
    public function get_by_username($username) {
        $this->db->where('username', $username);
        return $this->db->get('users')->row();
    }

    // Get user by id
    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('users')->row();
    }

    // Verify login
    public function verify_login($username, $password) {
        $user = $this->get_by_username($username);
        if ($user && $user->is_active) {
             if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return FALSE;
    }

    // Get user details with role
    public function get_user_with_role($id) {
        $this->db->where('id', $id);
        $user = $this->db->get('users')->row();
        if ($user) {
            $roles = [1 => 'Admin', 2 => 'Seller', 3 => 'Buyer/Employee'];
            $user->role_name = isset($roles[$user->role]) ? $roles[$user->role] : 'Unknown';
        }
        return $user;
    }

    public function update_profile($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    public function change_password($id, $new_password) {
        $this->db->where('id', $id);
        return $this->db->update('users', ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);
    }
}
