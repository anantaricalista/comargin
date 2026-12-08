<div class="cm-dashboard-heading">
    <div><h1>Monitoring proyek</h1><p>Pantau progres dan kondisi proyek dalam satu tempat.</p></div>
    <?php if ($current_user['role'] !== 'pegawai'): ?><a class="btn btn-primary" href="<?= site_url('projects/edit') ?>"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Proyek baru</a><?php endif; ?>
</div>
<div class="cm-card">
    <div class="cm-card-heading"><div><h2>Filter proyek</h2><p>Pilih periode tanggal mulai dan status proyek.</p></div></div>
    <form method="get" class="cm-filter">
        <div class="form-group"><label for="from">Mulai dari</label><input id="from" type="date" name="from" class="form-control" value="<?= html_escape($filters['from']) ?>"></div>
        <div class="form-group"><label for="to">Sampai</label><input id="to" type="date" name="to" class="form-control" value="<?= html_escape($filters['to']) ?>"></div>
        <div class="form-group"><label for="filter-status">Status</label><select id="filter-status" name="status" class="form-control">
            <option value="">Semua status</option>
            <?php foreach (array('berjalan', 'selesai', 'dibatalkan') as $status): ?>
                <option value="<?= $status ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
            <?php endforeach; ?>
        </select></div>
        <div class="cm-filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-default" href="<?= site_url('dashboard') ?>">Reset</a></div>
    </form>
</div>
<div class="row">
    <div class="col-sm-6 col-lg-3"><div class="cm-card cm-stat"><span class="cm-stat-label">Proyek aktif</span><strong class="cm-stat-value"><?= $summary['active'] ?></strong><span class="cm-stat-note">Proyek berstatus berjalan</span></div></div>
    <?php if ($current_user['role'] !== 'pegawai'): ?>
        <div class="col-sm-6 col-lg-3"><div class="cm-card cm-stat is-green"><span class="cm-stat-label">Total nilai deal</span><strong class="cm-stat-value"><?= rupiah_cents($summary['deal']) ?></strong><span class="cm-stat-note">Nilai proyek terpilih</span></div></div>
        <div class="col-sm-6 col-lg-3"><div class="cm-card cm-stat is-orange"><span class="cm-stat-label">Total beban</span><strong class="cm-stat-value"><?= rupiah_cents($summary['expense']) ?></strong><span class="cm-stat-note">Pengeluaran proyek terpilih</span></div></div>
    <?php endif; ?>
    <?php if ($can_profit): ?>
        <div class="col-sm-6 col-lg-3"><div class="cm-card cm-stat is-purple"><span class="cm-stat-label">Laba kotor</span><strong class="cm-stat-value"><?= rupiah_cents($summary['profit']) ?></strong><span class="cm-stat-note">Rata-rata margin: <?= number_format($summary['margin_count'] ? $summary['margin_total'] / $summary['margin_count'] : 0, 2, ',', '.') ?>%</span></div></div>
    <?php endif; ?>
</div>
<div class="cm-card">
    <div class="cm-card-heading"><div><h2>Daftar proyek</h2><p>Progres, jadwal, dan ringkasan proyek.</p></div></div>
    <div class="table-responsive">
    <table class="table table-striped datatable">
        <thead><tr><th>Proyek</th><th>Klien</th><th>Status</th><th>Target</th><th>Jadwal</th><th>Progres</th><?php if ($current_user['role'] !== 'pegawai'): ?><th>Deal</th><th>Beban</th><?php endif; ?><?php if ($can_profit): ?><th>Laba</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><a href="<?= site_url('projects/detail/'.$row['id']) ?>"><?= html_escape($row['name']) ?></a></td>
                <td><?= html_escape($row['client_name']) ?></td>
                <td><span class="cm-status <?= $row['status'] === 'berjalan' ? 'is-running' : ($row['status'] === 'selesai' ? 'is-done' : 'is-cancelled') ?>"><?= html_escape(ucfirst($row['status'])) ?></span></td>
                <td><?= html_escape($row['target_date']) ?></td>
                <td><?= $row['status'] !== 'berjalan' ? '-' : ($row['target_date'] < date('Y-m-d') ? '<span class="label label-danger">Terlambat</span>' : '<span class="label label-success">On-track</span>') ?></td>
                <td><div class="cm-progress"><div class="progress"><div class="progress-bar" role="progressbar" aria-label="Progres proyek" aria-valuenow="<?= (float) $row['progress'] ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?= (float) $row['progress'] ?>%"></div></div><span><?= (float) $row['progress'] ?>%</span></div></td>
                <?php if ($current_user['role'] !== 'pegawai'): ?><td><?= rupiah($row['deal_amount']) ?></td><td><?= rupiah($row['total_expenses']) ?></td><?php endif; ?>
                <?php if ($can_profit): ?><td><?= rupiah_cents(money_cents($row['deal_amount']) - money_cents($row['total_expenses'])) ?></td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
