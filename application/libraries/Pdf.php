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
        $pdf->SetCreator('Co-Margin');
        $pdf->SetTitle('Laporan proyek Co-Margin');
        $pdf->setPrintHeader(FALSE);
        $pdf->setPrintFooter(TRUE);
        $pdf->setFooterFont(array('dejavusans', '', 8));
        $pdf->SetFooterMargin(10);
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetFont('dejavusans', '', 8);
        foreach ($sections as $html) {
            $pdf->AddPage();
            $pdf->writeHTML($html, TRUE, FALSE, TRUE, FALSE, '');
        }
        return $pdf->Output('laporan-comargin.pdf', 'S');
    }
}
