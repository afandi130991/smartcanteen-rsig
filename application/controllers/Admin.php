<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->role_id != 1) { // 1 = Admin
            redirect('dashboard');
        }
    }

    public function users() {
        $this->data['title'] = 'Kelola User';
        $this->data['users'] = $this->db->get('users')->result();
        $this->render('admin/users', $this->data);
    }
    
    public function stores() {
        $this->data['title'] = 'Kelola Toko / Kantin';
        $this->db->select('stores.*, users.name as owner_name');
        $this->db->join('users', 'users.id = stores.user_id');
        $this->data['stores'] = $this->db->get('stores')->result();
        $this->render('admin/stores', $this->data);
    }

    public function orders() {
        $this->data['title'] = 'Semua Pesanan';
        $this->db->select('orders.*, users.name as buyer_name, stores.name as store_name');
        $this->db->join('users', 'users.id = orders.user_id');
        $this->db->join('stores', 'stores.id = orders.store_id');
        $this->db->order_by('orders.created_at', 'DESC');
        $this->data['orders'] = $this->db->get('orders')->result();
        $this->render('admin/orders', $this->data);
    }

    public function add_user() {
        if ($this->input->post()) {
            $name = $this->input->post('name');
            $username = $this->input->post('username');
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $role = $this->input->post('role');

            // Check if username/email already exists
            $exists = $this->db->group_start()
                        ->where('username', $username)
                        ->or_where('email', $email)
                        ->group_end()
                        ->get('users')->num_rows();

            if ($exists > 0) {
                $this->session->set_flashdata('error', 'Username atau Email sudah terdaftar.');
                redirect('admin/add_user');
            }

            $data = [
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => $role,
                'balance' => 0,
                'is_active' => 1
            ];

            $this->db->insert('users', $data);
            $new_user_id = $this->db->insert_id();

            // If role is Seller (2), automatically create an empty store
            if ($role == 2) {
                $this->db->insert('stores', [
                    'user_id' => $new_user_id,
                    'name' => 'Toko ' . $name,
                    'description' => 'Toko Baru by ' . $name,
                    'status' => 'active'
                ]);
            }

            $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
            redirect('admin/users');
        }

        $this->data['title'] = 'Tambah User Baru';
        $this->render('admin/add_user', $this->data);
    }

    public function toggle_user_status($id) {
        $user = $this->db->get_where('users', ['id' => $id])->row();
        if ($user && $user->id != $this->user_id) { // Prevent self-deactivation
            $new_status = $user->is_active ? 0 : 1;
            $this->db->where('id', $id)->update('users', ['is_active' => $new_status]);
            $this->session->set_flashdata('success', 'Status user berhasil diubah.');
        } else {
            $this->session->set_flashdata('error', 'Tidak dapat mengubah status user.');
        }
        redirect('admin/users');
    }

    public function toggle_store_status($id) {
        $store = $this->db->get_where('stores', ['id' => $id])->row();
        if ($store) {
            $new_status = $store->status == 'active' ? 'inactive' : 'active';
            $this->db->where('id', $id)->update('stores', ['status' => $new_status]);
            $this->session->set_flashdata('success', 'Status toko berhasil diubah.');
        }
        redirect('admin/stores');
    }
}
