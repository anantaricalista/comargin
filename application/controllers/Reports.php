<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller
{
    public function index($format = '')
    {
        $this->require_roles(array('owner', 'admin'));
        if (!in_array($format, array('', 'csv', 'print', 'pdf'), TRUE)) {
            show_404();
        }
        $this->load->model('Project_model', 'projects');
        $filters = array(
            'from' => (string) $this->input->get('from'),
            'to' => (string) $this->input->get('to'),
            'project_id' => (string) $this->input->get('project_id')
        );
        if (($filters['from'] && !valid_date($filters['from'])) || ($filters['to'] && !valid_date($filters['to']))
            || ($filters['from'] && $filters['to'] && $filters['from'] > $filters['to'])
            || ($filters['project_id'] !== '' && (!ctype_digit($filters['project_id']) || (int) $filters['project_id'] < 1))) {
            show_error('Filter tidak valid.', 400);
        }
        $rows = $this->projects->listing($this->user, $filters);
        foreach ($rows as &$row) {
            $row['stages'] = $this->projects->milestones($row['id']);
            $row['expenses'] = $this->projects->expenses($row['id']);
        }
        unset($row);
        $can_profit = $this->can_profit();
        if ($format === 'csv') {
            $this->output->set_content_type('text/csv', 'utf-8')
                ->set_header('Content-Disposition: attachment; filename="laporan-co-sentra.csv"');
            $stream = fopen('php://temp', 'w+');
            fwrite($stream, "\xEF\xBB\xBF");
            $this->csv_row($stream, array('Jenis', 'Proyek', 'Tanggal', 'Kategori/Status', 'Keterangan', 'Nominal/Bobot', 'Lampiran', 'Dicatat oleh', 'Diubah terakhir oleh', 'Waktu perubahan (UTC)'));
            foreach ($rows as $row) {
                $this->csv_row($stream, array('Proyek', $row['name'], $row['start_date'], $row['status'],
                    $row['client_name'], 'Deal: '.$row['deal_amount'], ''));
                if ($can_profit) {
                    $deal = money_cents($row['deal_amount']);
                    $cost = money_cents($row['total_expenses']);
                    $this->csv_row($stream, array('Laba kotor', $row['name'], '', '', 'Margin: '.($deal ? number_format(($deal - $cost) / $deal * 100, 2, '.', '').'%' : 'Tidak tersedia'),
                        rupiah_cents($deal - $cost), ''));
                }
                foreach ($row['stages'] as $stage) {
                    $this->csv_row($stream, array('Tahapan', $row['name'], $stage['actual_date'], $stage['status'],
                        $stage['name'].' - '.$stage['notes'], $stage['weight'].'%',
                        $stage['media_id'] ? site_url('projects/attachment/milestone/'.$stage['id']) : ''));
                }
                foreach ($row['expenses'] as $expense) {
                    $this->csv_row($stream, array('Beban', $row['name'], $expense['expense_date'], $expense['category_name'],
                        $expense['description'], $expense['amount'],
                        $expense['media_id'] ? site_url('projects/attachment/expense/'.$expense['id']) : '',
                        $expense['author_name'].' (@'.$expense['author_username'].')',
                        $expense['updated_by'] ? $expense['editor_name'].' (@'.$expense['editor_username'].')' : '',
                        $expense['updated_at'] ?: ''));
                }
            }
            rewind($stream);
            $this->output->set_output(stream_get_contents($stream));
            fclose($stream);
            return;
        }
        if ($format === 'pdf') {
            $timezone = $this->input->get('timezone');
            if ($timezone !== NULL && !is_string($timezone)) {
                show_error('Zona waktu tidak valid.', 400);
            }
            $timezone = (string) $timezone;
            if ($timezone === '') {
                $timezone = 'UTC';
            }
            if (strlen($timezone) > 64) {
                show_error('Zona waktu tidak valid.', 400);
            }
            try {
                new DateTimeZone($timezone);
                if ($timezone !== 'UTC' && !in_array($timezone, DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), TRUE)) {
                    show_error('Zona waktu tidak valid.', 400);
                }
            } catch (Exception $e) {
                show_error('Zona waktu tidak valid.', 400);
            }
            $this->load->model('Media_model', 'media');
            foreach ($rows as &$row) {
                foreach ($row['stages'] as &$stage) {
                    $stage['image_data_uri'] = $stage['media_id']
                        ? $this->media->image_data_uri($stage['media_id']) : NULL;
                }
                unset($stage);
                foreach ($row['expenses'] as &$expense) {
                    $expense['image_data_uri'] = $expense['media_id']
                        ? $this->media->image_data_uri($expense['media_id']) : NULL;
                }
                unset($expense);
            }
            unset($row);
            $this->load->library('pdf');
            $sections = array($this->load->view('report_pdf_summary', compact('rows', 'filters', 'can_profit'), TRUE));
            foreach ($rows as $index => $row) {
                $sections[] = $this->load->view('report_pdf', compact('row', 'index', 'can_profit', 'timezone'), TRUE);
                foreach (array('stages' => 'Bukti progres', 'expenses' => 'Bukti beban') as $key => $title) {
                    $attachments = array();
                    foreach ($row[$key] as $item) {
                        if (!empty($item['image_data_uri'])) {
                            $attachments[] = array(
                                'name' => $key === 'stages' ? $item['name'] : $item['description'],
                                'date' => $key === 'stages' ? $item['actual_date'] : $item['expense_date'],
                                'image' => $item['image_data_uri'],
                                'url' => site_url('projects/attachment/'.($key === 'stages' ? 'milestone' : 'expense').'/'.$item['id'])
                            );
                        }
                    }
                    $pages = array_chunk($attachments, 4);
                    foreach ($pages as $page => $images) {
                        $sections[] = array(
                            'project' => $row['name'], 'title' => $title,
                            'page' => $page + 1, 'pages' => count($pages), 'images' => $images
                        );
                    }
                }
            }
            $content = $this->pdf->render($sections);
            $this->output->parse_exec_vars = FALSE;
            $this->output->set_content_type('application/pdf')
                ->set_header('Content-Disposition: attachment; filename="laporan-co-sentra.pdf"')
                ->set_header('Cache-Control: private, no-store')
                ->set_header('X-Content-Type-Options: nosniff')
                ->set_output($content);
            return;
        }
        $all_projects = $this->projects->listing($this->user);
        $print = $format === 'print';
        $this->render('report', compact('rows', 'all_projects', 'filters', 'can_profit', 'print'));
    }

    private function csv_row($stream, $values)
    {
        $values = array_pad($values, 10, '');
        foreach ($values as &$value) {
            $value = (string) $value;
            if (preg_match('/^[\s]*[=+\-@\t\r]/u', $value)) {
                $value = "'".$value;
            }
        }
        fputcsv($stream, $values);
    }
}
