    <?php $deal = money_cents($row['deal_amount']); $cost = money_cents($row['total_expenses']); ?>
    <table cellpadding="6" bgcolor="#28666c"><tr><td style="color:#ffffff;font-size:12pt;"><b><?= $index + 1 ?>. <?= html_escape($row['name']) ?></b></td></tr></table>
    <table cellpadding="5" border="0" bgcolor="#f4f8fa">
        <tr>
            <td width="33%"><b>Klien:</b> <?= html_escape($row['client_name']) ?></td>
            <td width="33%"><b>Status:</b> <?= html_escape(ucfirst($row['status'])) ?></td>
            <td width="34%"><b>Progres:</b> <?= (float) $row['progress'] ?>%</td>
        </tr>
        <tr>
            <td width="33%"><b>Mulai:</b> <?= html_escape(tanggal_indonesia($row['start_date'])) ?></td>
            <td width="33%"><b>Target:</b> <?= html_escape(tanggal_indonesia($row['target_date'])) ?></td>
            <td width="34%"><b>Deal:</b> <?= rupiah_cents($deal) ?></td>
        </tr>
        <tr>
            <td width="33%"><b>Total beban:</b> <?= rupiah_cents($cost) ?></td>
            <?php if ($can_profit): ?>
                <td width="33%"><b>Laba kotor:</b> <?= rupiah_cents($deal - $cost) ?></td>
                <td width="34%"><b>Margin:</b> <?= $deal ? number_format(($deal - $cost) / $deal * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?></td>
            <?php else: ?><td width="67%"></td><?php endif; ?>
        </tr>
    </table>
    <h3 style="color:#243b5a;">Tahapan proyek</h3>
    <table border="1" bordercolor="#dce5ed" cellpadding="4">
        <thead><tr bgcolor="#edf3f7">
            <th width="23%"><b>Tahapan</b></th><th width="8%"><b>Bobot</b></th><th width="14%"><b>Status</b></th>
            <th width="11%"><b>Aktual</b></th><th width="34%"><b>Catatan</b></th><th width="10%"><b>Bukti</b></th>
        </tr></thead>
        <tbody>
        <?php if (!$row['stages']): ?><tr><td colspan="6">Belum ada tahapan.</td></tr><?php endif; ?>
        <?php foreach ($row['stages'] as $stage): ?>
            <tr>
                <td width="23%"><?= html_escape($stage['name']) ?></td><td width="8%"><?= html_escape($stage['weight']) ?>%</td>
                <td width="14%"><?= html_escape(ucfirst(str_replace('_', ' ', $stage['status']))) ?></td>
                <td width="11%"><?= html_escape(tanggal_indonesia($stage['actual_date'])) ?></td>
                <td width="34%"><?= nl2br(html_escape($stage['notes'] ?: '-')) ?></td>
                <td width="10%"><?php if ($stage['media_id']): ?><a href="<?= html_escape(site_url('projects/attachment/milestone/'.$stage['id'])) ?>">Unduh</a><?php else: ?>-<?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <h3 style="color:#243b5a;">Rincian beban</h3>
    <table border="1" bordercolor="#dce5ed" cellpadding="4">
        <thead><tr bgcolor="#edf3f7">
            <th width="10%"><b>Tanggal</b></th><th width="13%"><b>Kategori</b></th><th width="26%"><b>Keterangan</b></th>
            <th width="15%"><b>Nominal</b></th><th width="26%"><b>Pencatat / pengubah</b></th><th width="10%"><b>Bukti</b></th>
        </tr></thead>
        <tbody>
        <?php if (!$row['expenses']): ?><tr><td colspan="6">Belum ada beban.</td></tr><?php endif; ?>
        <?php foreach ($row['expenses'] as $expense): ?>
            <tr>
                <td width="10%"><?= html_escape(tanggal_indonesia($expense['expense_date'])) ?></td>
                <td width="13%"><?= html_escape($expense['category_name']) ?></td><td width="26%"><?= html_escape($expense['description']) ?></td>
                <td width="15%"><?= rupiah($expense['amount']) ?></td>
                <td width="26%"><?= html_escape($expense['author_name']) ?> (@<?= html_escape($expense['author_username']) ?>)
                    <?php if ($expense['updated_by']): ?><br>Diubah: <?= html_escape($expense['editor_name']) ?> (@<?= html_escape($expense['editor_username']) ?>)<br><?= html_escape(waktu_indonesia($expense['updated_at'], $timezone)) ?><?php endif; ?>
                </td>
                <td width="10%"><?php if ($expense['media_id']): ?><a href="<?= html_escape(site_url('projects/attachment/expense/'.$expense['id'])) ?>">Unduh</a><?php else: ?>-<?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php
    $image_attachments = array();
    foreach ($row['stages'] as $stage) {
        if (!empty($stage['image_data_uri'])) {
            $image_attachments[] = array(
                'type' => 'Tahapan',
                'name' => $stage['name'],
                'date' => $stage['actual_date'],
                'image' => $stage['image_data_uri']
            );
        }
    }
    foreach ($row['expenses'] as $expense) {
        if (!empty($expense['image_data_uri'])) {
            $image_attachments[] = array(
                'type' => 'Beban',
                'name' => $expense['description'],
                'date' => $expense['expense_date'],
                'image' => $expense['image_data_uri']
            );
        }
    }
    ?>
    <?php if ($image_attachments): ?>
        <h3 style="color:#243b5a;">Lampiran foto</h3>
        <?php foreach ($image_attachments as $attachment): ?>
            <table cellpadding="5" border="0" bgcolor="#f4f8fa">
                <tr><td><b><?= html_escape($attachment['type']) ?>:</b> <?= html_escape($attachment['name']) ?> &middot; <?= html_escape(tanggal_indonesia($attachment['date'])) ?></td></tr>
                <tr><td><img src="<?= $attachment['image'] ?>" width="260"></td></tr>
            </table>
            <br>
        <?php endforeach; ?>
    <?php endif; ?>
<p style="color:#718198;font-size:7pt;">Waktu perubahan ditampilkan dalam zona waktu <?= html_escape($timezone) ?>. Lampiran gambar JPG/PNG disertakan langsung; lampiran PDF tersedia melalui tautan yang memerlukan akses ke aplikasi.</p>
