<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get all canteen products (category type = 'canteen')
    public function get_canteen_products() {
        $this->db->select('products.*, stores.name as store_name, categories.name as category_name');
        $this->db->from('products');
        $this->db->join('stores', 'stores.id = products.store_id');
        $this->db->join('categories', 'categories.id = products.category_id');
        $this->db->where('categories.type', 'canteen');
        $this->db->where('products.is_preorder', 1); // Canteen assumes preorder for now or mixed
        $this->db->order_by('products.id', 'DESC');
        return $this->db->get()->result();
    }
    
    // Get all marketplace products (category type = 'marketplace')
    public function get_marketplace_products() {
        $this->db->select('products.*, stores.name as store_name, categories.name as category_name');
        $this->db->from('products');
        $this->db->join('stores', 'stores.id = products.store_id');
        $this->db->join('categories', 'categories.id = products.category_id');
        $this->db->where('categories.type', 'marketplace');
        $this->db->order_by('products.id', 'DESC');
        return $this->db->get()->result();
    }

    // Get product by ID
    public function get_by_id($id) {
        $this->db->select('products.*, stores.name as store_name, categories.name as category_name, categories.type as category_type');
        $this->db->from('products');
        $this->db->join('stores', 'stores.id = products.store_id');
        $this->db->join('categories', 'categories.id = products.category_id');
        $this->db->where('products.id', $id);
        return $this->db->get()->row();
    }

    // Update stock
    public function decrease_stock($id, $qty) {
        $this->db->set('stock', 'stock - ' . (int)$qty, FALSE);
        $this->db->where('id', $id);
        $this->db->where('stock >=', $qty); // Prevent negative stock
        return $this->db->update('products');
    }
}
