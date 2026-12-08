<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Project_model', 'projects');
    }

    public function index()
    {
        redirect('dashboard');
    }

    public function edit($id = 0)
    {
        $this->require_roles(array('owner', 'admin'));
        if (!ctype_digit((string) $id)) {
            show_404();
        }
        $project = $id ? $this->project($id) : array(
            'name' => '', 'client_id' => '', 'start_date' => '', 'target_date' => '',
            'status' => 'berjalan', 'deal_amount' => ''
        );
        $stages = $id ? $this->projects->milestones($id) : array();
        $selected = $id ? $this->projects->pic_ids($id) : array();
        $clients = $this->db->order_by('name')->get('clients')->result_array();
        $employees = $this->db->where('role', 'pegawai')->order_by('name')->get('users')->result_array();
        $error = '';
        if ($this->input->method() === 'post') {
            $project = array(
                'name' => trim((string) $this->input->post('name')),
                'client_id' => (string) $this->input->post('client_id'),
                'start_date' => (string) $this->input->post('start_date'),
                'target_date' => (string) $this->input->post('target_date'),
                'status' => (string) $this->input->post('status'),
                'deal_amount' => (string) $this->input->post('deal_amount')
            );
            $selected = $this->input->post('pics');
            $names = $this->input->post('stage_name');
            $weights = $this->input->post('stage_weight');
            $stage_ids = $this->input->post('stage_id');
            $valid_clients = array_map('strval', array_column($clients, 'id'));
            $valid_employees = array_map('strval', array_column($employees, 'id'));
            $existing = $id ? $this->projects->milestones($id) : array();
            $existing_ids = array_map('strval', array_column($existing, 'id'));
            if ($project['name'] === '' || mb_strlen($project['name']) > 150
                || !in_array($project['client_id'], $valid_clients, TRUE)
                || !valid_date($project['start_date']) || !valid_date($project['target_date'])
                || $project['target_date'] < $project['start_date']
                || !in_array($project['status'], array('berjalan', 'selesai', 'dibatalkan'), TRUE)
                || !valid_money($project['deal_amount'])) {
                $error = 'Data proyek tidak valid. Periksa nama, klien, tanggal, status, dan nominal.';
            } elseif (!is_array($selected) || !$selected || count(array_filter($selected, 'is_string')) !== count($selected)
                || count($selected) !== count(array_unique($selected))
                || array_diff($selected, $valid_employees)) {
                $error = 'Pilih setidaknya satu pegawai yang valid sebagai PIC.';
            } elseif (!is_array($names) || !is_array($weights) || !is_array($stage_ids)
                || !$names || count($names) !== count($weights) || count($names) !== count($stage_ids)
                || count($names) > 100) {
                $error = 'Tahapan tidak valid.';
            } else {
                $stages = array();
                $seen = array();
                $total = 0;
                foreach ($names as $i => $name) {
                    if (!is_string($name) || !isset($weights[$i], $stage_ids[$i])
                        || !is_string($weights[$i]) || !is_string($stage_ids[$i])) {
                        $error = 'Data tahapan tidak valid.';
                        break;
                    }
                    $name = trim((string) $name);
                    $weight = isset($weights[$i]) ? (string) $weights[$i] : '';
                    $stage_id = isset($stage_ids[$i]) ? (string) $stage_ids[$i] : '';
                    if ($name === '' || mb_strlen($name) > 150
                        || !preg_match('/^(?:[0-9]{1,2}|100)(?:\.[0-9]{1,2})?$/D', $weight)
                        || (float) $weight <= 0 || (float) $weight > 100
                        || ($stage_id !== '' && (!in_array($stage_id, $existing_ids, TRUE) || in_array($stage_id, $seen, TRUE)))) {
                        $error = 'Nama, bobot, atau identitas tahapan tidak valid.';
                        break;
                    }
                    if ($stage_id !== '') {
                        $seen[] = $stage_id;
                    }
                    $total += money_cents($weight);
                    $stages[] = array('id' => $stage_id, 'name' => $name, 'weight' => $weight);
                }
                if (!$error && (array_diff($existing_ids, $seen) || $total !== 10000)) {
                    $error = 'Bobot tahapan harus berjumlah 100%. Tahapan yang sudah ada tidak dapat dihapus.';
                }
            }
            if (!$error) {
                $this->db->trans_begin();
                if ($id) {
                    $this->db->where('id', $id)->update('projects', $project);
                    $this->db->where('project_id', $id)->delete('project_pics');
                } else {
                    $this->db->insert('projects', $project);
                    $id = $this->db->insert_id();
                }
                foreach ($selected as $employee_id) {
                    $this->db->insert('project_pics', array('project_id' => $id, 'user_id' => $employee_id));
                }
                foreach ($stages as $stage) {
                    $stage_data = array('name' => $stage['name'], 'weight' => $stage['weight']);
                    if ($stage['id'] !== '') {
                        $this->db->where('id', $stage['id'])->where('project_id', $id)->update('milestones', $stage_data);
                    } else {
                        $stage_data['project_id'] = $id;
                        $this->db->insert('milestones', $stage_data);
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $error = 'Proyek gagal disimpan.';
                } else {
                    $this->db->trans_commit();
                    $this->session->set_flashdata('success', 'Proyek berhasil disimpan.');
                    redirect('projects/detail/'.$id);
                }
            }
        }
        $this->render('comargin/project_form', compact('id', 'project', 'stages', 'selected', 'clients', 'employees', 'error'));
    }

    public function detail($id)
    {
        $project = $this->project($id);
        $stages = $this->projects->milestones($id);
        $expenses = $this->projects->expenses($id);
        $categories = $this->db->order_by('name')->get('expense_categories')->result_array();
        $pics = $this->db->select('users.name')->from('users')->join('project_pics', 'project_pics.user_id = users.id')
            ->where('project_pics.project_id', $id)->order_by('users.name')->get()->result_array();
        $can_profit = $this->can_profit();
        $this->render('comargin/project_detail', compact('project', 'stages', 'expenses', 'categories', 'pics', 'can_profit'));
    }

    private function upload()
    {
        if (empty($_FILES['attachment']['name'])) {
            return NULL;
        }
        if (!isset($_FILES['attachment']['error']) || $_FILES['attachment']['error'] !== UPLOAD_ERR_OK
            || $_FILES['attachment']['size'] > 2 * 1024 * 1024 || $_FILES['attachment']['size'] < 1) {
            throw new RuntimeException('Berkas gagal diunggah atau melebihi 2 MB.');
        }
        $tmp = $_FILES['attachment']['tmp_name'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $extensions = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf');
        if (!isset($extensions[$mime]) || (strpos($mime, 'image/') === 0 && !getimagesize($tmp))) {
            throw new RuntimeException('Bukti harus berupa gambar JPG/PNG atau PDF.');
        }
        $directory = APPPATH.'uploads';
        if ((!is_dir($directory) && !mkdir($directory, 0700, TRUE)) || !is_writable($directory)) {
            throw new RuntimeException('Direktori unggahan tidak dapat ditulis.');
        }
        $name = bin2hex(random_bytes(24)).'.'.$extensions[$mime];
        if (!move_uploaded_file($tmp, $directory.'/'.$name)) {
            throw new RuntimeException('Berkas gagal disimpan.');
        }
        return $name;
    }

    public function stage($id, $stage_id)
    {
        $project = $this->project($id);
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }
        if (!ctype_digit((string) $stage_id)) {
            show_404();
        }
        $stage = $this->db->where('id', $stage_id)->where('project_id', $id)->get('milestones')->row_array();
        if (!$stage) {
            show_404();
        }
        $status = (string) $this->input->post('status');
        $date = (string) $this->input->post('actual_date');
        $notes = trim((string) $this->input->post('notes'));
        $error = '';
        if (!in_array($status, array('belum_mulai', 'sedang_berjalan', 'selesai'), TRUE)
            || ($date !== '' && !valid_date($date)) || ($status === 'selesai' && $date === '')
            || ($status !== 'selesai' && $date !== '') || mb_strlen($notes) > 5000) {
            $error = 'Status, tanggal aktual, atau catatan tidak valid. Tanggal aktual hanya untuk tahapan selesai.';
        } else {
            try {
                $file = $this->upload();
                $data = array('status' => $status, 'actual_date' => $date ?: NULL, 'notes' => $notes);
                if ($file !== NULL) {
                    $data['attachment'] = $file;
                }
                if (!$this->db->where('id', $stage_id)->where('project_id', $id)->update('milestones', $data)) {
                    if ($file) {
                        unlink(APPPATH.'uploads/'.$file);
                    }
                    $error = 'Tahapan gagal disimpan.';
                } elseif ($file && $stage['attachment']) {
                    $old = APPPATH.'uploads/'.$stage['attachment'];
                    if (is_file($old) && !unlink($old)) {
                        log_message('error', 'Gagal menghapus lampiran lama: '.$stage['attachment']);
                    }
                }
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }
        $this->session->set_flashdata($error ? 'error' : 'success', $error ?: 'Tahapan diperbarui.');
        redirect('projects/detail/'.$id);
    }

    public function expense($id)
    {
        $this->project($id);
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }
        $date = (string) $this->input->post('expense_date');
        $category = (string) $this->input->post('category_id');
        $description = trim((string) $this->input->post('description'));
        $amount = (string) $this->input->post('amount');
        $error = '';
        if (!valid_date($date) || !ctype_digit($category)
            || !$this->db->where('id', $category)->get('expense_categories')->row_array()
            || $description === '' || mb_strlen($description) > 255 || !valid_money($amount)
            || money_cents($amount) <= 0) {
            $error = 'Tanggal, kategori, keterangan, atau nominal beban tidak valid.';
        } else {
            try {
                $file = $this->upload();
                $saved = $this->db->insert('expenses', array(
                    'project_id' => $id, 'category_id' => $category, 'created_by' => $this->user['id'],
                    'expense_date' => $date, 'description' => $description, 'amount' => $amount, 'attachment' => $file
                ));
                if (!$saved) {
                    if ($file) {
                        unlink(APPPATH.'uploads/'.$file);
                    }
                    $error = 'Beban gagal disimpan.';
                }
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }
        $this->session->set_flashdata($error ? 'error' : 'success', $error ?: 'Beban berhasil dicatat.');
        redirect('projects/detail/'.$id);
    }

    public function attachment($kind, $id)
    {
        if (!in_array($kind, array('milestone', 'expense'), TRUE) || !ctype_digit((string) $id)) {
            show_404();
        }
        $table = $kind === 'milestone' ? 'milestones' : 'expenses';
        $row = $this->db->where('id', $id)->get($table)->row_array();
        if (!$row || !$row['attachment'] || !preg_match('/^[a-f0-9]{48}\.(?:jpg|png|pdf)$/D', $row['attachment'])) {
            show_404();
        }
        $this->project($row['project_id']);
        $file = APPPATH.'uploads/'.$row['attachment'];
        if (!is_file($file)) {
            show_404();
        }
        $this->output->set_header('X-Content-Type-Options: nosniff')
            ->set_header('Content-Disposition: attachment; filename="'.$row['attachment'].'"')
            ->set_content_type('application/octet-stream')->set_output(file_get_contents($file));
    }
}
