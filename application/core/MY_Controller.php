<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public $data = array();
    public $user_id;
    public $role_id;

    public function __construct() {
        parent::__construct();

        // 1. Check Authentication
        if (!$this->session->userdata('is_logged_in')) {
            redirect('auth/login');
        }

        // 2. Load User Data
        $this->user_id = $this->session->userdata('user_id');
        $this->role_id = $this->session->userdata('role');
        
        $this->load->model('User_model');

        $this->data['user'] = $this->User_model->get_user_with_role($this->user_id);

        // 3. Load Static Sidebar Menus Based on Role
        $menus = [];
        if ($this->role_id == 1) { // Admin
            $menus[] = ['url' => 'dashboard', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'children' => []];
            $menus[] = ['url' => 'admin/users', 'title' => 'Kelola User', 'icon' => 'fas fa-users', 'children' => []];
            $menus[] = ['url' => 'admin/orders', 'title' => 'Semua Pesanan', 'icon' => 'fas fa-shopping-cart', 'children' => []];
            $menus[] = ['url' => 'admin/stores', 'title' => 'Toko / Kantin', 'icon' => 'fas fa-store', 'children' => []];
        } elseif ($this->role_id == 2) { // Seller
            $menus[] = ['url' => 'dashboard', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'children' => []];
            $menus[] = ['url' => 'seller/products', 'title' => 'Produk', 'icon' => 'fas fa-box', 'children' => []];
            $menus[] = ['url' => 'seller/orders', 'title' => 'Pesanan Masuk', 'icon' => 'fas fa-clipboard-list', 'children' => []];
            $menus[] = ['url' => 'seller/store', 'title' => 'Info Toko', 'icon' => 'fas fa-cog', 'children' => []];
        } else { // Buyer/Employee
            $menus[] = ['url' => 'dashboard', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'children' => []];
            $menus[] = ['url' => 'canteen', 'title' => 'Smart Canteen', 'icon' => 'fas fa-utensils', 'children' => []];
            $menus[] = ['url' => 'marketplace', 'title' => 'Marketplace', 'icon' => 'fas fa-store-alt', 'children' => []];
            $menus[] = ['url' => 'cart', 'title' => 'Keranjang', 'icon' => 'fas fa-shopping-cart', 'children' => []];
            $menus[] = ['url' => 'buyer/orders', 'title' => 'Pesanan Saya', 'icon' => 'fas fa-receipt', 'children' => []];
        }
        $this->data['sidebar_menus'] = $menus;
    }
    
    // Helper to render view with layout
    protected function render($view, $data = []) {
        $this->data = array_merge($this->data, $data);
        $this->load->view('layout/header', $this->data);
        $this->load->view('layout/sidebar', $this->data);
        $this->load->view($view, $this->data);
        $this->load->view('layout/footer', $this->data);
    }
}
