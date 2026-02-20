<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Marketplace extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
    }

    public function index() {
        $this->data['products'] = $this->Product_model->get_marketplace_products();
        $this->data['title'] = 'Internal Community Marketplace';

        $this->render('marketplace/index', $this->data);
    }
}
