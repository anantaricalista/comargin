<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf
{
    public function render($html)
    {
        $autoload = FCPATH.'vendor/autoload.php';
        if (!is_file($autoload)) {
            log_message('error', 'Dependensi TCPDF tidak ditemukan; jalankan composer install --no-dev --no-scripts.');
            show_error('Ekspor PDF belum tersedia. Administrator perlu memasang dependensi Composer.', 503);
        }
        require_once $autoload;
        if (!class_exists('TCPDF')) {
            log_message('error', 'Kelas TCPDF tidak ditemukan dalam dependensi Composer.');
            show_error('Ekspor PDF belum tersedia. Administrator perlu memasang TCPDF.', 503);
        }

        $pdf = new TCPDF('L', 'mm', 'A4', TRUE, 'UTF-8', FALSE);
        $pdf->SetCreator('Co-Margin');
        $pdf->SetTitle('Laporan proyek Co-Margin');
        $pdf->setPrintHeader(FALSE);
        $pdf->setPrintFooter(TRUE);
        $pdf->setFooterFont(array('dejavusans', '', 8));
        $pdf->SetFooterMargin(10);
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetFont('dejavusans', '', 8);
        $pdf->AddPage();
        $pdf->writeHTML($html, TRUE, FALSE, TRUE, FALSE, '');
        return $pdf->Output('laporan-comargin.pdf', 'S');
    }
}
