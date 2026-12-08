<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function index()
    {
        $this->load->model('Project_model', 'projects');
        $filters = array(
            'from' => (string) $this->input->get('from'),
            'to' => (string) $this->input->get('to'),
            'status' => (string) $this->input->get('status')
        );
        if (($filters['from'] && !valid_date($filters['from'])) || ($filters['to'] && !valid_date($filters['to']))
            || ($filters['from'] && $filters['to'] && $filters['from'] > $filters['to'])
            || ($filters['status'] && !in_array($filters['status'], array('berjalan', 'selesai', 'dibatalkan'), TRUE))) {
            show_error('Filter tidak valid.', 400);
        }
        $rows = $this->projects->listing($this->user, $filters);
        $summary = array('active' => 0, 'deal' => 0, 'expense' => 0, 'profit' => 0, 'margin_total' => 0, 'margin_count' => 0);
        foreach ($rows as $row) {
            $deal = money_cents($row['deal_amount']);
            $expense = money_cents($row['total_expenses']);
            $summary['active'] += $row['status'] === 'berjalan' ? 1 : 0;
            $summary['deal'] += $deal;
            $summary['expense'] += $expense;
            $summary['profit'] += $deal - $expense;
            if ($deal > 0) {
                $summary['margin_total'] += ($deal - $expense) / $deal * 100;
                $summary['margin_count']++;
            }
        }
        $can_profit = $this->can_profit();
        $this->render('comargin/dashboard', compact('rows', 'summary', 'filters', 'can_profit'));
    }
}
