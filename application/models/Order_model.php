<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Create a new order
    public function create_order($data, $items) {
        $this->db->trans_start();
        
        // Insert Order
        $this->db->insert('orders', $data);
        $order_id = $this->db->insert_id();

        // Insert Items
        foreach ($items as $item) {
            $item['order_id'] = $order_id;
            $this->db->insert('order_items', $item);
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? $order_id : FALSE;
    }

    // Get order by ID
    public function get_order($id) {
        $this->db->select('orders.*, users.name as buyer_name, stores.name as store_name');
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.user_id');
        $this->db->join('stores', 'stores.id = orders.store_id');
        $this->db->where('orders.id', $id);
        return $this->db->get()->row();
    }

    // Get order items
    public function get_order_items($order_id) {
        $this->db->select('order_items.*, products.name as product_name');
        $this->db->from('order_items');
        $this->db->join('products', 'products.id = order_items.product_id');
        $this->db->where('order_items.order_id', $order_id);
        return $this->db->get()->result();
    }

    // Get orders by user
    public function get_user_orders($user_id) {
        $this->db->select('orders.*, stores.name as store_name');
        $this->db->from('orders');
        $this->db->join('stores', 'stores.id = orders.store_id');
        $this->db->where('orders.user_id', $user_id);
        $this->db->order_by('orders.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
