<?php
$totals = array('berjalan' => 0, 'selesai' => 0, 'dibatalkan' => 0, 'deal' => 0, 'expense' => 0);
foreach ($rows as $row) {
    $totals[$row['status']]++;
    $totals['deal'] += money_cents($row['deal_amount']);
    $totals['expense'] += money_cents($row['total_expenses']);
}
?>
<table cellpadding="8" bgcolor="#eaf4f5"><tr><td>
    <span style="font-size:18pt;color:#183153;"><b>Co-Margin</b></span><br>
    <span style="font-size:12pt;color:#28666c;"><b>Rekap laporan monitoring proyek</b></span><br>
    <span style="color:#52647a;">Periode tanggal mulai:
    <?= html_escape($filters['from'] ? tanggal_indonesia($filters['from']) : 'Semua') ?> &ndash;
    <?= html_escape($filters['to'] ? tanggal_indonesia($filters['to']) : 'Semua') ?></span>
</td></tr></table>
<h3 style="color:#243b5a;">Ringkasan proyek</h3>
<table border="1" bordercolor="#dce5ed" cellpadding="8">
    <tr bgcolor="#edf3f7">
        <td width="25%"><b>Total proyek</b></td><td width="25%"><b>Berjalan</b></td>
        <td width="25%"><b>Selesai</b></td><td width="25%"><b>Dibatalkan</b></td>
    </tr>
    <tr>
        <td width="25%"><?= count($rows) ?></td><td width="25%"><?= $totals['berjalan'] ?></td>
        <td width="25%"><?= $totals['selesai'] ?></td><td width="25%"><?= $totals['dibatalkan'] ?></td>
    </tr>
</table>
<h3 style="color:#243b5a;">Ringkasan keuangan</h3>
<table border="1" bordercolor="#dce5ed" cellpadding="8">
    <tr bgcolor="#edf3f7">
        <td width="50%"><b>Total nilai deal</b></td><td width="50%"><b>Total beban</b></td>
    </tr>
    <tr>
        <td width="50%"><?= rupiah_cents($totals['deal']) ?></td><td width="50%"><?= rupiah_cents($totals['expense']) ?></td>
    </tr>
    <?php if ($can_profit): ?>
    <tr bgcolor="#edf3f7"><td width="50%"><b>Total laba kotor</b></td><td width="50%"><b>Margin gabungan</b></td></tr>
    <tr>
        <td width="50%"><?= rupiah_cents($totals['deal'] - $totals['expense']) ?></td>
        <td width="50%"><?= $totals['deal'] ? number_format(($totals['deal'] - $totals['expense']) / $totals['deal'] * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?></td>
    </tr>
    <?php endif; ?>
</table>
<p style="color:#718198;font-size:8pt;">Rekap mencakup proyek yang sesuai filter, termasuk proyek yang dibatalkan.<?php if ($can_profit): ?> Margin gabungan dihitung dari total laba dibagi total deal.<?php endif; ?></p>
<?php if (!$rows): ?><p>Tidak ada proyek yang cocok dengan filter.</p><?php endif; ?>
