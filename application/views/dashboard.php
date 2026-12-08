<div class="cm-card">
    <h1>Monitoring proyek</h1>
    <form method="get" class="form-inline">
        <label for="from">Mulai dari</label>
        <input id="from" type="date" name="from" class="form-control" value="<?= html_escape($filters['from']) ?>">
        <label for="to">Sampai</label>
        <input id="to" type="date" name="to" class="form-control" value="<?= html_escape($filters['to']) ?>">
        <select name="status" class="form-control" aria-label="Status">
            <option value="">Semua status</option>
            <?php foreach (array('berjalan', 'selesai', 'dibatalkan') as $status): ?>
                <option value="<?= $status ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-default">Filter</button>
    </form>
</div>
<div class="row">
    <div class="col-sm-3"><div class="cm-card">Proyek aktif<br><strong><?= $summary['active'] ?></strong></div></div>
    <?php if ($current_user['role'] !== 'pegawai'): ?>
        <div class="col-sm-3"><div class="cm-card">Total deal<br><strong><?= rupiah_cents($summary['deal']) ?></strong></div></div>
        <div class="col-sm-3"><div class="cm-card">Total beban<br><strong><?= rupiah_cents($summary['expense']) ?></strong></div></div>
    <?php endif; ?>
    <?php if ($can_profit): ?>
        <div class="col-sm-3"><div class="cm-card">Laba kotor<br><strong><?= rupiah_cents($summary['profit']) ?></strong><br>Rata-rata margin: <?= number_format($summary['margin_count'] ? $summary['margin_total'] / $summary['margin_count'] : 0, 2, ',', '.') ?>%</div></div>
    <?php endif; ?>
</div>
<div class="cm-card table-responsive">
    <table class="table table-striped datatable">
        <thead><tr><th>Proyek</th><th>Klien</th><th>Status</th><th>Target</th><th>Jadwal</th><th>Progres</th><?php if ($current_user['role'] !== 'pegawai'): ?><th>Deal</th><th>Beban</th><?php endif; ?><?php if ($can_profit): ?><th>Laba</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><a href="<?= site_url('projects/detail/'.$row['id']) ?>"><?= html_escape($row['name']) ?></a></td>
                <td><?= html_escape($row['client_name']) ?></td>
                <td><?= html_escape($row['status']) ?></td>
                <td><?= html_escape($row['target_date']) ?></td>
                <td><?= $row['status'] !== 'berjalan' ? '-' : ($row['target_date'] < date('Y-m-d') ? '<span class="label label-danger">Terlambat</span>' : '<span class="label label-success">On-track</span>') ?></td>
                <td><div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="<?= (float) $row['progress'] ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?= (float) $row['progress'] ?>%"><?= (float) $row['progress'] ?>%</div></div></td>
                <?php if ($current_user['role'] !== 'pegawai'): ?><td><?= rupiah($row['deal_amount']) ?></td><td><?= rupiah($row['total_expenses']) ?></td><?php endif; ?>
                <?php if ($can_profit): ?><td><?= rupiah_cents(money_cents($row['deal_amount']) - money_cents($row['total_expenses'])) ?></td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
