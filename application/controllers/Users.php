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
        $this->render('users', compact('employees'));
    }

    public function create()
    {
        $this->form(array('id' => NULL, 'name' => '', 'username' => ''));
    }

    public function edit($id)
    {
        $this->form($this->employee($id));
    }

    private function employee($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            show_404();
        }
        $employee = $this->db->where('id', $id)->where('role', 'pegawai')->get('users')->row_array();
        if (!$employee) {
            show_404();
        }
        return $employee;
    }

    private function form($employee)
    {
        $editing = $employee['id'] !== NULL;
        $error = '';
        if ($this->input->method() === 'post') {
            $name = trim((string) $this->input->post('name'));
            $username = trim((string) $this->input->post('username'));
            $password = $editing ? '' : (string) $this->input->post('password');
            $employee['name'] = $name;
            $employee['username'] = $username;
            if ($name === '' || mb_strlen($name) > 150 || !preg_match('/^[a-zA-Z0-9_.-]{3,100}$/D', $username)
                || (!$editing && (strlen($password) < 12 || strlen($password) > 72))) {
                $error = $editing ? 'Nama atau username tidak valid.'
                    : 'Nama, username, atau password tidak valid. Password harus 12–72 karakter.';
            } elseif ($this->db->where('username', $username)
                ->where('id !=', $employee['id'] ?: 0)->get('users')->row_array()) {
                $error = 'Username sudah digunakan.';
            } else {
                $data = array('name' => $name, 'username' => $username);
                if ($editing) {
                    $saved = $this->db->where('id', $employee['id'])->where('role', 'pegawai')->update('users', $data);
                } else {
                    $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
                    $data['role'] = 'pegawai';
                    $saved = $this->db->insert('users', $data);
                }
                if (!$saved) {
                    $error = 'Pegawai gagal disimpan. Periksa data dan coba lagi.';
                } else {
                    $this->session->set_flashdata('success', $editing ? 'Pegawai berhasil diperbarui.' : 'Pegawai berhasil ditambahkan.');
                    redirect('users');
                }
            }
        }
        $this->render('user_form', compact('error', 'employee', 'editing'));
    }

    public function password($id)
    {
        $employee = $this->employee($id);
        $error = '';
        if ($this->input->method() === 'post') {
            $new = (string) $this->input->post('new_password');
            if (strlen($new) < 12 || strlen($new) > 72) {
                $error = 'Password harus 12–72 karakter.';
            } elseif (!hash_equals($new, (string) $this->input->post('confirm_password'))) {
                $error = 'Konfirmasi password tidak sama.';
            } else {
                $this->db->where('id', $employee['id'])->where('role', 'pegawai')
                    ->update('users', array('password_hash' => password_hash($new, PASSWORD_DEFAULT)));
                $this->session->set_flashdata('success', 'Password pegawai berhasil diubah.');
                redirect('users');
            }
        }
        $this->render('user_password', compact('error', 'employee'));
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }
        $employee = $this->employee($id);
        $assigned = $this->db->where('user_id', $employee['id'])->count_all_results('project_pics');
        $expenses = $this->db->where('created_by', $employee['id'])->count_all_results('expenses');
        $edited_expenses = $this->db->where('updated_by', $employee['id'])->count_all_results('expenses');
        if ($assigned || $expenses || $edited_expenses) {
            $this->session->set_flashdata('error', 'Pegawai tidak dapat dihapus karena masih terhubung dengan proyek atau riwayat beban.');
        } elseif ($this->db->where('id', $employee['id'])->where('role', 'pegawai')->delete('users')) {
            $this->session->set_flashdata('success', 'Pegawai berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Pegawai gagal dihapus. Pastikan pegawai tidak terhubung dengan data lain.');
        }
        redirect('users');
    }
}
