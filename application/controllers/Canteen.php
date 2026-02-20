<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Canteen extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Redirect if not a buyer or admin/seller who wants to buy
        $this->load->model('Product_model');
    }

    public function index() {
        // Here we could add logic to restrict pre-order time. For example between 08:00 - 10:00
        $current_hour = (int)date('H');
        // Example check: $can_order = ($current_hour >= 8 && $current_hour < 10);
        $this->data['can_order'] = true; // For demonstration, we'll allow it anytime
        
        $this->data['products'] = $this->Product_model->get_canteen_products();
        $this->data['title'] = 'Smart Canteen Pre-Order';

        $this->render('canteen/index', $this->data);
    }
}
