<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->model('Order_model');
    }

    public function index() {
        $this->data['title'] = 'Keranjang Belanja';
        $this->data['cart'] = $this->session->userdata('cart') ? $this->session->userdata('cart') : [];
        $this->render('cart/index', $this->data);
    }

    public function add() {
        $product_id = $this->input->post('product_id');
        $qty = (int)$this->input->post('qty');

        $product = $this->Product_model->get_by_id($product_id);
        
        if($product && $product->stock >= $qty) {
            $cart = $this->session->userdata('cart') ? $this->session->userdata('cart') : [];
            
            // Check if product already in cart
            $found = false;
            foreach($cart as &$item) {
                if($item['product_id'] == $product_id) {
                    $item['qty'] += $qty;
                    $found = true;
                    break;
                }
            }
            
            if(!$found) {
                $cart[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'qty' => $qty,
                    'store_id' => $product->store_id,
                    'store_name' => $product->store_name
                ];
            }

            $this->session->set_userdata('cart', $cart);
            $this->session->set_flashdata('success', 'Produk ditambahkan ke keranjang!');
        } else {
             $this->session->set_flashdata('error', 'Stok tidak mencukupi atau produk tidak ditemukan.');
        }
        
        // Redirect back to referring page or dashboard
        redirect($this->agent->referrer() ?? 'dashboard');
    }

    public function remove($index) {
        $cart = $this->session->userdata('cart');
        if(isset($cart[$index])) {
            unset($cart[$index]);
            // Re-index array
            $cart = array_values($cart);
            $this->session->set_userdata('cart', $cart);
            $this->session->set_flashdata('success', 'Item dihapus dari keranjang.');
        }
        redirect('cart');
    }

    public function checkout() {
        $cart = $this->session->userdata('cart');
        if(empty($cart)) {
            $this->session->set_flashdata('warning', 'Keranjang Anda kosong.');
            redirect('cart');
        }

        $this->data['title'] = 'Checkout Pesanan';
        $this->data['cart'] = $cart;
        
        // Calculate total
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $this->data['total'] = $total;
        
        $this->render('cart/checkout', $this->data);
    }

    public function process_checkout() {
        $cart = $this->session->userdata('cart');
        if(empty($cart)) {
            redirect('cart');
        }

        $payment_method = $this->input->post('payment_method');
        $pickup_time = $this->input->post('pickup_time'); // format: H:i
        
        // Basic grouping logic: create separate orders per store
        // To simplify, let's assume one order per checkout to the first store,
        // or loop and create multiple orders if items are from different stores.
        
        $orders_by_store = [];
        foreach($cart as $item) {
            $store_id = $item['store_id'];
            if(!isset($orders_by_store[$store_id])) {
                $orders_by_store[$store_id] = [
                    'total' => 0,
                    'items' => []
                ];
            }
            $orders_by_store[$store_id]['total'] += $item['price'] * $item['qty'];
            $orders_by_store[$store_id]['items'][] = [
                'product_id' => $item['product_id'],
                'quantity' => $item['qty'],
                'price' => $item['price']
            ];
        }

        $this->db->trans_start();
        $date_pickup = date('Y-m-d').' '.$pickup_time.':00';

        foreach($orders_by_store as $store_id => $store_order) {
            $order_data = [
                'invoice_number' => 'INV-'.time().'-'.$store_id, // simple unique invoice
                'user_id' => $this->user_id,
                'store_id' => $store_id,
                'total_amount' => $store_order['total'],
                'payment_method' => $payment_method,
                'payment_status' => ($payment_method == 'Balance') ? 'paid' : 'unpaid',
                'order_status' => 'pending',
                'pickup_time' => $date_pickup
            ];

            $order_id = $this->Order_model->create_order($order_data, $store_order['items']);
            
            // Decrease stock for each item
            foreach($store_order['items'] as $item) {
                $this->Product_model->decrease_stock($item['product_id'], $item['quantity']);
            }

            // Deduct balance if payroll/balance used
            if($payment_method == 'Balance' && $order_id) {
                $this->db->set('balance', 'balance - ' . $store_order['total'], FALSE);
                $this->db->where('id', $this->user_id);
                $this->db->update('users');
            }
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat checkout.');
            redirect('cart/checkout');
        } else {
            $this->session->unset_userdata('cart');
            $this->session->set_flashdata('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi.');
            redirect('buyer/orders');
        }
    }
}
