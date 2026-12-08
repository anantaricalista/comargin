<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('owner', 'admin'));
    }

    public function index()
    {
        $employees = $this->db->where('role', 'pegawai')->order_by('name')->get('users')->result_array();
        $this->render('comargin/users', compact('employees'));
    }

    public function create()
    {
        $error = '';
        if ($this->input->method() === 'post') {
            $name = trim((string) $this->input->post('name'));
            $username = trim((string) $this->input->post('username'));
            $password = (string) $this->input->post('password');
            if ($name === '' || mb_strlen($name) > 150 || !preg_match('/^[a-zA-Z0-9_.-]{3,100}$/D', $username)
                || strlen($password) < 12 || strlen($password) > 72) {
                $error = 'Nama, username, atau password tidak valid. Password harus 12–72 karakter.';
            } elseif ($this->db->where('username', $username)->get('users')->row_array()) {
                $error = 'Username sudah digunakan.';
            } elseif (!$this->db->insert('users', array('name' => $name, 'username' => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'pegawai'))) {
                $error = 'Pegawai gagal disimpan.';
            } else {
                $this->session->set_flashdata('success', 'Pegawai berhasil ditambahkan.');
                redirect('users');
            }
        }
        $this->render('comargin/user_form', compact('error'));
    }
}
