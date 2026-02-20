<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seller extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->role_id != 2) { // 2 = Seller
            redirect('dashboard');
        }
    }

    private function get_my_store() {
        return $this->db->get_where('stores', ['user_id' => $this->user_id])->row();
    }

    public function products() {
        $store = $this->get_my_store();
        if (!$store) {
            $this->session->set_flashdata('warning', 'Anda belum memiliki toko aktif.');
            redirect('dashboard');
        }

        $this->data['title'] = 'Kelola Produk';
        $this->db->select('products.*, categories.name as category_name');
        $this->db->join('categories', 'categories.id = products.category_id');
        $this->db->where('products.store_id', $store->id);
        $this->data['products'] = $this->db->get('products')->result();
        
        $this->render('seller/products', $this->data);
    }

    public function orders() {
        $store = $this->get_my_store();
        if (!$store) {
            redirect('dashboard');
        }

        $this->data['title'] = 'Pesanan Masuk';
        $this->db->select('orders.*, users.name as buyer_name');
        $this->db->join('users', 'users.id = orders.user_id');
        $this->db->where('orders.store_id', $store->id);
        $this->db->order_by('orders.created_at', 'DESC');
        $this->data['orders'] = $this->db->get('orders')->result();
        
        $this->render('seller/orders', $this->data);
    }
    
    public function add_product() {
        $store = $this->get_my_store();
        if (!$store) {
            $this->session->set_flashdata('error', 'Toko tidak ditemukan.');
            redirect('seller/products');
        }

        if ($this->input->post()) {
            $data = [
                'store_id' => $store->id,
                'category_id' => $this->input->post('category_id'),
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
                'stock' => $this->input->post('stock'),
                'is_preorder' => $this->input->post('is_preorder') ? 1 : 0,
                'preorder_time' => $this->input->post('preorder_time')
            ];

            // Handle image upload if exists
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('image')) {
                    $upload_data = $this->upload->data();
                    $data['image'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('seller/add_product');
                }
            }

            $this->db->insert('products', $data);
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            redirect('seller/products');
        }

        $this->data['categories'] = $this->db->get('categories')->result();
        $this->data['title'] = 'Tambah Produk';
        $this->render('seller/product_form', $this->data);
    }

    public function edit_product($id) {
        $store = $this->get_my_store();
        $product = $this->db->get_where('products', ['id' => $id, 'store_id' => $store->id])->row();

        if (!$product) {
            $this->session->set_flashdata('error', 'Produk tidak ditemukan.');
            redirect('seller/products');
        }

        if ($this->input->post()) {
            $data = [
                'category_id' => $this->input->post('category_id'),
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
                'stock' => $this->input->post('stock'),
                'is_preorder' => $this->input->post('is_preorder') ? 1 : 0,
                'preorder_time' => $this->input->post('preorder_time')
            ];

            if (!empty($_FILES['image']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('image')) {
                    $upload_data = $this->upload->data();
                    $data['image'] = $upload_data['file_name'];
                    
                    // delete old image if exists
                    if ($product->image && file_exists('./uploads/' . $product->image)) {
                        unlink('./uploads/' . $product->image);
                    }
                }
            }

            $this->db->where('id', $id);
            $this->db->update('products', $data);
            $this->session->set_flashdata('success', 'Produk berhasil diubah.');
            redirect('seller/products');
        }

        $this->data['product'] = $product;
        $this->data['categories'] = $this->db->get('categories')->result();
        $this->data['title'] = 'Edit Produk';
        $this->render('seller/product_form', $this->data);
    }

    public function delete_product($id) {
        $store = $this->get_my_store();
        $product = $this->db->get_where('products', ['id' => $id, 'store_id' => $store->id])->row();

        if ($product) {
            if ($product->image && file_exists('./uploads/' . $product->image)) {
                unlink('./uploads/' . $product->image);
            }
            $this->db->where('id', $id);
            $this->db->delete('products');
            $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        }
        redirect('seller/products');
    }

    public function process_order($id) {
        $store = $this->get_my_store();
        $order = $this->db->get_where('orders', ['id' => $id, 'store_id' => $store->id])->row();
        
        if ($order) {
            // Very simple demo status flow: pending -> processing -> ready -> completed
            $new_status = 'pending';
            if ($order->order_status == 'pending') $new_status = 'processing';
            elseif ($order->order_status == 'processing') $new_status = 'ready';
            elseif ($order->order_status == 'ready') {
                $new_status = 'completed';
                if ($order->payment_method == 'Cash/COD' && $order->payment_status == 'unpaid') {
                    // Automatically mark as paid if completed for Cash/COD
                    $this->db->where('id', $id)->update('orders', ['payment_status' => 'paid']);
                }
            }

            $this->db->where('id', $id);
            $this->db->update('orders', ['order_status' => $new_status]);
            $this->session->set_flashdata('success', 'Status pesanan berhasil diupdate menjadi: ' . $new_status);
        }
        redirect('seller/orders');
    }

    public function store() {
        $store = $this->get_my_store();
        if (!$store) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki toko. Hubungi admin.');
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $data = [
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description')
            ];
            
            $this->db->where('id', $store->id);
            $this->db->update('stores', $data);
            $this->session->set_flashdata('success', 'Profil toko berhasil diperbarui.');
            redirect('seller/store');
        }

        $this->data['title'] = 'Info Toko';
        $this->data['store'] = $store;
        $this->render('seller/store_info', $this->data);
    }
}
