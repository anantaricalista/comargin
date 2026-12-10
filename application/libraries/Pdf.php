<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf
{
    public function render($sections)
    {
        $tcpdf = APPPATH.'third_party/tcpdf/tcpdf.php';
        if (!is_file($tcpdf)) {
            log_message('error', 'Pustaka TCPDF tidak ditemukan: '.$tcpdf);
            show_error('Ekspor PDF belum tersedia. Pustaka TCPDF tidak ditemukan.', 503);
        }
        require_once $tcpdf;

        $pdf = new TCPDF('L', 'mm', 'A4', TRUE, 'UTF-8', FALSE);
        $pdf->SetCreator('Co-Sentra');
        $pdf->SetTitle('Laporan proyek Co-Sentra');
        $pdf->setPrintHeader(FALSE);
        $pdf->setPrintFooter(TRUE);
        $pdf->setFooterFont(array('dejavusans', '', 8));
        $pdf->SetFooterMargin(10);
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetFont('dejavusans', '', 8);
        foreach ($sections as $section) {
            $pdf->AddPage();
            if (is_string($section)) {
                $pdf->writeHTML($section, TRUE, FALSE, TRUE, FALSE, '');
                continue;
            }

            $pdf->SetTextColor(36, 59, 90);
            $pdf->SetFont('dejavusans', 'B', 11);
            $heading = $section['title'].' - '.$section['project'].' ('.$section['page'].'/'.$section['pages'].')';
            $pdf->MultiCell(273, 14, $heading, 0, 'L', FALSE, 1, 12, 12, TRUE, 0, FALSE, TRUE, 14, 'M', TRUE);
            foreach ($section['images'] as $i => $image) {
                $x = 12 + ($i % 2) * 139;
                $y = 30 + intdiv($i, 2) * 79;
                $data = substr($image['image'], strpos($image['image'], ',') + 1);
                if ($pdf->Image('@'.base64_decode($data), $x, $y, 134, 55, '', $image['url'], '', FALSE, 300, '', FALSE, FALSE, 0, 'CM') === FALSE) {
                    log_message('error', 'Gambar lampiran tidak dapat disertakan dalam PDF: '.$image['url']);
                    $pdf->SetFont('dejavusans', '', 8);
                    $pdf->SetXY($x, $y + 22);
                    $pdf->Cell(134, 8, 'Gambar tidak dapat ditampilkan. Klik untuk mengunduh.', 0, 0, 'C', FALSE, $image['url']);
                }
                $pdf->SetFont('dejavusans', '', 8);
                $caption = $image['name']."\n".tanggal_indonesia($image['date']);
                $pdf->MultiCell(134, 18, $caption, 0, 'L', FALSE, 1, $x, $y + 57, TRUE, 0, FALSE, TRUE, 18, 'T', TRUE);
            }
            $pdf->SetTextColor(0, 0, 0);
            $pdf->SetFont('dejavusans', '', 8);
        }
        return $pdf->Output('laporan-co-sentra.pdf', 'S');
    }
}
