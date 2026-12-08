<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends MY_Controller
{
    public function password()
    {
        $error = '';
        if ($this->input->method() === 'post') {
            $old = (string) $this->input->post('old_password');
            $new = (string) $this->input->post('new_password');
            $confirm = (string) $this->input->post('confirm_password');
            if (!password_verify($old, $this->user['password_hash'])) {
                $error = 'Password saat ini salah.';
            } elseif (strlen($new) < 12 || strlen($new) > 72 || $new !== $confirm) {
                $error = 'Password baru harus 12–72 karakter dan sesuai konfirmasi.';
            } elseif (!$this->db->where('id', $this->user['id'])
                ->update('users', array('password_hash' => password_hash($new, PASSWORD_DEFAULT)))) {
                $error = 'Password gagal diperbarui.';
            } else {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_flashdata('success', 'Password berhasil diperbarui.');
                redirect('dashboard');
            }
        }
        $this->render('comargin/password', compact('error'));
    }
}
