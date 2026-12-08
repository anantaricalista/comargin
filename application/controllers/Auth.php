<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function index()
    {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('password', 'Password', 'required|max_length[255]');
            if ($this->form_validation->run()) {
                $user = $this->db->where('username', $this->input->post('username', TRUE))->get('users')->row_array();
                if ($user && in_array($user['role'], array('owner', 'admin', 'pegawai'), TRUE)
                    && password_verify($this->input->post('password'), $user['password_hash'])) {
                    $this->session->sess_regenerate(TRUE);
                    $this->session->set_userdata('user_id', $user['id']);
                    redirect('dashboard');
                }
                $this->session->set_flashdata('error', 'Username atau password salah.');
                redirect('auth');
            }
        }
        $this->load->view('comargin/login');
    }

    public function logout()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }
        $this->session->sess_destroy();
        redirect('auth');
    }
}
