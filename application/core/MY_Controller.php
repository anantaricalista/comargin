<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $user;

    public function __construct()
    {
        parent::__construct();
        $id = $this->session->userdata('user_id');
        if (!$id) {
            redirect('auth');
        }
        $this->user = $this->db->where('id', $id)->get('users')->row_array();
        if (!$this->user || !in_array($this->user['role'], array('owner', 'admin', 'pegawai'), TRUE)) {
            $this->session->sess_destroy();
            redirect('auth');
        }
    }

    protected function require_roles($roles)
    {
        if (!in_array($this->user['role'], $roles, TRUE)) {
            show_error('Anda tidak memiliki akses.', 403);
        }
    }

    protected function render($view, $data = array())
    {
        $data['current_user'] = $this->user;
        $this->load->view('comargin/header', $data);
        $this->load->view($view, $data);
        $this->load->view('comargin/footer');
    }

    protected function project($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            show_404();
        }
        $this->load->model('Project_model', 'projects');
        $project = $this->projects->find($id, $this->user);
        if (!$project) {
            show_404();
        }
        return $project;
    }

    protected function can_profit()
    {
        return $this->user['role'] === 'owner'
            || ($this->user['role'] === 'admin' && $this->config->item('admin_can_view_profit') === TRUE);
    }
}
