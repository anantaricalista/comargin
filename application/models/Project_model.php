<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model
{
    public function listing($user, $filters = array())
    {
        $this->db->select('projects.*, clients.name AS client_name')
            ->from('projects')->join('clients', 'clients.id = projects.client_id');
        if ($user['role'] === 'pegawai') {
            $this->db->join('project_pics', 'project_pics.project_id = projects.id')
                ->where('project_pics.user_id', $user['id']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('projects.status', $filters['status']);
        }
        if (!empty($filters['from'])) {
            $this->db->where('projects.start_date >=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $this->db->where('projects.start_date <=', $filters['to']);
        }
        if (!empty($filters['project_id'])) {
            $this->db->where('projects.id', $filters['project_id']);
        }
        $projects = $this->db->order_by('projects.id', 'DESC')->get()->result_array();
        if (!$projects) {
            return array();
        }
        $ids = array_column($projects, 'id');
        $expense_rows = $this->db->select('project_id, SUM(amount) AS total', FALSE)
            ->where_in('project_id', $ids)->group_by('project_id')->get('expenses')->result_array();
        $stage_rows = $this->db->select('project_id, SUM(weight) AS progress', FALSE)
            ->where_in('project_id', $ids)->where('status', 'selesai')
            ->group_by('project_id')->get('milestones')->result_array();
        $expenses = array_column($expense_rows, 'total', 'project_id');
        $progress = array_column($stage_rows, 'progress', 'project_id');
        foreach ($projects as &$project) {
            $project['total_expenses'] = isset($expenses[$project['id']]) ? $expenses[$project['id']] : '0.00';
            $project['progress'] = isset($progress[$project['id']]) ? $progress[$project['id']] : 0;
        }
        return $projects;
    }

    public function find($id, $user)
    {
        $rows = $this->listing($user, array('project_id' => $id));
        return $rows ? $rows[0] : NULL;
    }

    public function milestones($id)
    {
        return $this->db->where('project_id', $id)->order_by('id')->get('milestones')->result_array();
    }

    public function expenses($id)
    {
        return $this->db->select('expenses.*, expense_categories.name AS category_name, author.name AS author_name, author.username AS author_username, editor.name AS editor_name, editor.username AS editor_username')
            ->from('expenses')->join('expense_categories', 'expense_categories.id = expenses.category_id')
            ->join('users AS author', 'author.id = expenses.created_by')
            ->join('users AS editor', 'editor.id = expenses.updated_by', 'left')
            ->where('expenses.project_id', $id)
            ->order_by('expenses.expense_date', 'DESC')->order_by('expenses.id', 'DESC')->get()->result_array();
    }

    public function pic_ids($id)
    {
        return array_column($this->db->select('user_id')->where('project_id', $id)->get('project_pics')->result_array(), 'user_id');
    }
}
