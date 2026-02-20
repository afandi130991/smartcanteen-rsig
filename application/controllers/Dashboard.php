<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $this->data['title'] = 'Dashboard';

        if ($this->role_id == 1) {
            // Admin Dashboard Data
            $this->data['stats'] = [
                'total_users' => $this->db->count_all('users'),
                'total_orders' => $this->db->count_all('orders'),
                'total_products' => $this->db->count_all('products')
            ];
            $this->render('dashboard/index', $this->data);
        } elseif ($this->role_id == 2) {
            // Seller Dashboard Data
            $store = $this->db->get_where('stores', ['user_id' => $this->user_id])->row();
            if ($store) {
                $this->data['stats'] = [
                    'total_products' => $this->db->where('store_id', $store->id)->count_all_results('products'),
                    'total_orders' => $this->db->where('store_id', $store->id)->count_all_results('orders')
                ];
            } else {
                $this->data['stats'] = [];
            }
            $this->render('dashboard/index', $this->data);
        } else {
            // Buyer/Employee Dashboard Data
            $this->data['stats'] = [
                'my_orders' => $this->db->where('user_id', $this->user_id)->count_all_results('orders')
            ];
            $this->render('dashboard/index', $this->data);
        }
    }
}
