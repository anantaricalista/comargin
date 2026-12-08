<div class="cm-card no-print">
    <h1>Laporan proyek</h1>
    <p>Susun laporan proyek berdasarkan proyek atau periode tanggal mulai.</p>
    <form method="get" class="form-inline">
        <label>Proyek <select name="project_id" class="form-control"><option value="">Semua proyek</option><?php foreach ($all_projects as $option): ?><option value="<?= (int) $option['id'] ?>" <?= $filters['project_id'] === (string) $option['id'] ? 'selected' : '' ?>><?= html_escape($option['name']) ?></option><?php endforeach; ?></select></label>
        <label>Mulai dari <input type="date" name="from" class="form-control" value="<?= html_escape($filters['from']) ?>"></label>
        <label>Sampai <input type="date" name="to" class="form-control" value="<?= html_escape($filters['to']) ?>"></label>
        <button class="btn btn-default">Filter</button>
    </form>
    <p>Rentang tanggal menyaring tanggal mulai proyek.</p>
    <?php $query = http_build_query($filters); ?>
    <a class="btn btn-primary" href="<?= site_url('reports/index/csv').'?'.html_escape($query) ?>">Ekspor CSV / Excel</a>
    <a class="btn btn-default" href="<?= site_url('reports/index/print').'?'.html_escape($query) ?>">Cetak / Simpan PDF</a>
</div>
<?php foreach ($rows as $row): ?>
    <div class="cm-card">
        <h2><?= html_escape($row['name']) ?></h2>
        <p><?= html_escape($row['client_name']) ?> &middot; <?= html_escape($row['status']) ?> &middot; Progres <?= (float) $row['progress'] ?>%</p>
        <p>Deal <?= rupiah($row['deal_amount']) ?> &middot; Beban <?= rupiah($row['total_expenses']) ?>
        <?php if ($can_profit): $deal = money_cents($row['deal_amount']); $cost = money_cents($row['total_expenses']); ?>
            &middot; Laba <?= rupiah_cents($deal - $cost) ?> &middot; Margin <?= $deal ? number_format(($deal - $cost) / $deal * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?>
        <?php endif; ?></p>
        <h3>Tahapan</h3>
        <table class="table table-bordered"><thead><tr><th>Tahapan</th><th>Bobot</th><th>Status</th><th>Aktual</th><th>Catatan</th><th>Bukti</th></tr></thead><tbody>
        <?php foreach ($row['stages'] as $stage): ?><tr><td><?= html_escape($stage['name']) ?></td><td><?= html_escape($stage['weight']) ?>%</td><td><?= html_escape($stage['status']) ?></td><td><?= html_escape($stage['actual_date'] ?: '') ?></td><td><?= html_escape($stage['notes'] ?: '') ?></td><td><?php if ($stage['attachment']): ?><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>">Unduh</a><?php endif; ?></td></tr><?php endforeach; ?>
        </tbody></table>
        <h3>Beban</h3>
        <table class="table table-bordered"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Bukti</th></tr></thead><tbody>
        <?php foreach ($row['expenses'] as $expense): ?><tr><td><?= html_escape($expense['expense_date']) ?></td><td><?= html_escape($expense['category_name']) ?></td><td><?= html_escape($expense['description']) ?></td><td><?= rupiah($expense['amount']) ?></td><td><?php if ($expense['attachment']): ?><a href="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>">Unduh</a><?php endif; ?></td></tr><?php endforeach; ?>
        </tbody></table>
    </div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="cm-card">Tidak ada proyek yang cocok.</div><?php endif; ?>
<?php if ($print): ?><script>window.addEventListener('load', function () { window.print(); });</script><?php endif; ?>
