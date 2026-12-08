<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends MY_Controller
{
    private $types = array(
        'klien' => array('table' => 'clients', 'label' => 'Klien'),
        'kategori' => array('table' => 'expense_categories', 'label' => 'Kategori Beban')
    );

    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('owner', 'admin'));
    }

    private function type($type)
    {
        if (!isset($this->types[$type])) {
            show_404();
        }
        return $this->types[$type];
    }

    public function index($type = 'klien')
    {
        $info = $this->type($type);
        $this->render('comargin/master_list', array(
            'type' => $type, 'info' => $info,
            'items' => $this->db->order_by('name')->get($info['table'])->result_array()
        ));
    }

    public function edit($type, $id = 0)
    {
        $info = $this->type($type);
        if (!ctype_digit((string) $id)) {
            show_404();
        }
        $item = $id ? $this->db->where('id', $id)->get($info['table'])->row_array() : array('name' => '');
        if (!$item) {
            show_404();
        }
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama', 'trim|required|max_length[150]');
            if ($this->form_validation->run()) {
                $name = $this->input->post('name');
                $duplicate = $this->db->where('name', $name)->where('id !=', $id)
                    ->get($info['table'])->row_array();
                if ($duplicate) {
                    $this->session->set_flashdata('error', 'Nama sudah digunakan.');
                } else {
                    if ($id) {
                        $saved = $this->db->where('id', $id)->update($info['table'], array('name' => $name));
                    } else {
                        $saved = $this->db->insert($info['table'], array('name' => $name));
                    }
                    $this->session->set_flashdata($saved ? 'success' : 'error',
                        $saved ? 'Data berhasil disimpan.' : 'Data gagal disimpan. Periksa nama dan coba lagi.');
                    redirect('master/index/'.$type);
                }
            }
        }
        $this->render('comargin/master_form', array('type' => $type, 'info' => $info, 'item' => $item));
    }

    public function delete($type, $id)
    {
        $info = $this->type($type);
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }
        if (!ctype_digit((string) $id) || !$this->db->where('id', $id)->get($info['table'])->row_array()) {
            show_404();
        }
        $deleted = $this->db->where('id', $id)->delete($info['table']);
        $this->session->set_flashdata($deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Data gagal dihapus.');
        redirect('master/index/'.$type);
    }
}
