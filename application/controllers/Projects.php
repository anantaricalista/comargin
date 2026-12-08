<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Project_model', 'projects');
        $this->load->model('Media_model', 'media');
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
        $original_deal = $id ? $project['deal_amount'] : NULL;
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
                || !valid_input_money($project['deal_amount'], $original_deal)) {
                $error = 'Data proyek tidak valid. Periksa nama, klien, tanggal, status, dan nominal. Nominal baru harus dalam rupiah bulat.';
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
        $this->render('project_form', compact('id', 'project', 'stages', 'selected', 'clients', 'employees', 'error', 'original_deal'));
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
        $open_panel = $this->session->flashdata('project_detail_panel');
        $this->render('project_detail', compact('project', 'stages', 'expenses', 'categories', 'pics', 'can_profit', 'open_panel'));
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
                if (!$this->db->trans_begin()) {
                    throw new RuntimeException('Transaksi tidak dapat dimulai.');
                }
                $media_id = $this->media->from_upload('attachment');
                $old = $this->db->select('media_id')->where('id', $stage_id)->where('project_id', $id)->get('milestones')->row_array();
                $data = array('status' => $status, 'actual_date' => $date ?: NULL, 'notes' => $notes);
                if ($media_id !== NULL) {
                    $data['media_id'] = $media_id;
                }
                if (!$this->db->where('id', $stage_id)->where('project_id', $id)->update('milestones', $data)
                    || $this->db->trans_status() === FALSE) {
                    throw new RuntimeException('Tahapan gagal disimpan.');
                }
                if ($media_id !== NULL && $old) {
                    $this->media->delete($old['media_id']);
                }
                if (!$this->db->trans_commit()) {
                    throw new RuntimeException('Tahapan gagal disimpan.');
                }
            } catch (RuntimeException $e) {
                $this->db->trans_rollback();
                $error = $e->getMessage();
            }
        }
        $this->session->set_flashdata($error ? 'error' : 'success', $error ?: 'Tahapan diperbarui.');
        $this->session->set_flashdata('project_detail_panel', 'stage-'.(int) $stage_id);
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
        if (!$this->valid_expense($date, $category, $description, $amount)) {
            $error = 'Tanggal, kategori, keterangan, atau nominal beban tidak valid. Nominal baru harus dalam rupiah bulat.';
        } else {
            try {
                if (!$this->db->trans_begin()) {
                    throw new RuntimeException('Transaksi tidak dapat dimulai.');
                }
                $media_id = $this->media->from_upload('attachment', TRUE);
                $saved = $this->db->insert('expenses', array(
                    'project_id' => $id, 'category_id' => $category, 'created_by' => $this->user['id'],
                    'expense_date' => $date, 'description' => $description, 'amount' => $amount, 'media_id' => $media_id
                ));
                if (!$saved || $this->db->trans_status() === FALSE) {
                    throw new RuntimeException('Beban gagal disimpan.');
                }
                if (!$this->db->trans_commit()) {
                    throw new RuntimeException('Beban gagal disimpan.');
                }
            } catch (RuntimeException $e) {
                $this->db->trans_rollback();
                $error = $e->getMessage();
            }
        }
        $this->session->set_flashdata($error ? 'error' : 'success', $error ?: 'Beban berhasil dicatat.');
        if ($error) {
            $this->session->set_flashdata('project_detail_panel', 'expense-form');
        }
        redirect('projects/detail/'.$id);
    }

    public function edit_expense($id, $expense_id)
    {
        $this->require_roles(array('owner', 'admin'));
        $project = $this->project($id);
        if (!ctype_digit((string) $expense_id) || (int) $expense_id < 1) {
            show_404();
        }
        $expense = $this->db->where('id', $expense_id)->where('project_id', $id)->get('expenses')->row_array();
        if (!$expense) {
            show_404();
        }
        $original_amount = $expense['amount'];
        $categories = $this->db->order_by('name')->get('expense_categories')->result_array();
        $error = '';
        if ($this->input->method() === 'post') {
            $expense['expense_date'] = (string) $this->input->post('expense_date');
            $expense['category_id'] = (string) $this->input->post('category_id');
            $expense['description'] = trim((string) $this->input->post('description'));
            $expense['amount'] = (string) $this->input->post('amount');
            if (!$this->valid_expense($expense['expense_date'], $expense['category_id'], $expense['description'], $expense['amount'], $original_amount)) {
                $error = 'Tanggal, kategori, keterangan, atau nominal beban tidak valid. Nominal baru harus dalam rupiah bulat.';
            } else {
                try {
                    if (!$this->db->trans_begin()) {
                        throw new RuntimeException('Transaksi tidak dapat dimulai.');
                    }
                    $media_id = $this->media->from_upload('attachment', TRUE);
                    $old = $this->db->select('media_id')->where('id', $expense_id)->where('project_id', $id)->get('expenses')->row_array();
                    $data = array(
                        'expense_date' => $expense['expense_date'],
                        'category_id' => $expense['category_id'],
                        'description' => $expense['description'],
                        'amount' => $expense['amount'],
                        'updated_by' => $this->user['id']
                    );
                    if ($media_id !== NULL) {
                        $data['media_id'] = $media_id;
                    }
                    if (!$this->db->set('updated_at', 'UTC_TIMESTAMP()', FALSE)
                        ->where('id', $expense_id)->where('project_id', $id)->update('expenses', $data)
                        || $this->db->trans_status() === FALSE) {
                        throw new RuntimeException('Beban gagal diperbarui.');
                    }
                    if ($media_id !== NULL && $old) {
                        $this->media->delete($old['media_id']);
                    }
                    if (!$this->db->trans_commit()) {
                        throw new RuntimeException('Beban gagal diperbarui.');
                    }
                    $this->session->set_flashdata('success', 'Beban berhasil diperbarui.');
                    redirect('projects/detail/'.$id.'#beban-proyek');
                } catch (RuntimeException $e) {
                    $this->db->trans_rollback();
                    $error = $e->getMessage();
                }
            }
        }
        $this->render('expense_form', compact('project', 'expense', 'categories', 'error', 'original_amount'));
    }

    private function valid_expense($date, $category, $description, $amount, $original_amount = NULL)
    {
        return valid_date($date) && ctype_digit($category)
            && (bool) $this->db->where('id', $category)->get('expense_categories')->row_array()
            && $description !== '' && mb_strlen($description) <= 255 && valid_input_money($amount, $original_amount)
            && money_cents($amount) > 0;
    }

    public function attachment($kind, $id, $mode = 'download')
    {
        if (!in_array($kind, array('milestone', 'expense'), TRUE) || !ctype_digit((string) $id)
            || !in_array($mode, array('download', 'preview'), TRUE)) {
            show_404();
        }
        $table = $kind === 'milestone' ? 'milestones' : 'expenses';
        $row = $this->db->where('id', $id)->get($table)->row_array();
        if (!$row || !$row['media_id']) {
            show_404();
        }
        $this->project($row['project_id']);
        $media = $this->media->find($row['media_id']);
        if (!$media || !preg_match('/^[a-f0-9]{48}\.(?:jpg|png|pdf)$/D', $media['filename'])) {
            log_message('error', 'Media tidak ditemukan atau nama tidak valid: '.$row['media_id']);
            show_404();
        }
        $type = 'application/octet-stream';
        if ($mode === 'preview') {
            $types = array('jpg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf');
            $extension = pathinfo($media['filename'], PATHINFO_EXTENSION);
            if (!isset($types[$extension]) || $media['mime_type'] !== $types[$extension]) {
                log_message('error', 'Jenis media tidak valid untuk pratinjau: '.$row['media_id']);
                show_404();
            }
            $type = $types[$extension];
        }
        $this->output->parse_exec_vars = FALSE;
        $this->output->set_header('X-Content-Type-Options: nosniff')
            ->set_header('Cache-Control: private, no-store')
            ->set_header('Content-Disposition: '.($mode === 'preview' ? 'inline' : 'attachment').'; filename="'.$media['filename'].'"')
            ->set_content_type($type)->set_output($media['content']);
    }
}
