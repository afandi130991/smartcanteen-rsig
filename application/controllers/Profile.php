<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        
        // Temporary Migration: Check if photo column exists
        if (!$this->db->field_exists('photo', 'users')) {
            $this->load->dbforge();
            $fields = [
                'photo' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'default' => NULL,
                    'null' => TRUE,
                ]
            ];
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function index() {
        $data['user'] = $this->User_model->get_user_with_role($this->user_id);
        $data['title'] = 'Profil Saya';
        $this->render('profile/index', $data);
    }

    public function update_photo() {
        // Handle Image Upload
        $config['upload_path']   = './assets/uploads/profiles/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('photo')) {
            $upload_data = $this->upload->data();
            $photo_path = 'assets/uploads/profiles/' . $upload_data['file_name'];
            
            // Get old photo to delete if exists
            $user = $this->User_model->get_by_id($this->user_id);
            if (!empty($user->photo) && file_exists('./' . $user->photo)) {
                unlink('./' . $user->photo);
            }

            $this->User_model->update_profile($this->user_id, ['photo' => $photo_path]);
            $this->session->set_flashdata('success', 'Foto profil berhasil diperbarui');
        } else {
            $error = $this->upload->display_errors('', '');
            $this->session->set_flashdata('error', $error);
        }
        redirect('profile');
    }

    public function change_password() {
        $this->form_validation->set_rules('new_password', 'Password Baru', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[new_password]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('profile');
        } else {
            $new_password = $this->input->post('new_password');
            $this->User_model->change_password($this->user_id, $new_password);
            
            $this->session->set_flashdata('success', 'Password berhasil diubah. Silakan login kembali.');
            redirect('auth/logout');
        }
    }
}
