<div class="cm-card no-print">
    <h1>Laporan proyek</h1>
    <p>Susun laporan proyek berdasarkan proyek atau periode tanggal mulai.</p>
    <form method="get" class="cm-filter">
        <div class="form-group"><label for="report-project">Proyek</label><select id="report-project" name="project_id" class="form-control"><option value="">Semua proyek</option><?php foreach ($all_projects as $option): ?><option value="<?= (int) $option['id'] ?>" <?= $filters['project_id'] === (string) $option['id'] ? 'selected' : '' ?>><?= html_escape($option['name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label for="report-from">Mulai dari</label><input id="report-from" type="date" name="from" class="form-control" value="<?= html_escape($filters['from']) ?>"></div>
        <div class="form-group"><label for="report-to">Sampai</label><input id="report-to" type="date" name="to" class="form-control" value="<?= html_escape($filters['to']) ?>"></div>
        <div class="cm-filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-default" href="<?= site_url('reports') ?>">Reset</a></div>
    </form>
    <p>Rentang tanggal menyaring tanggal mulai proyek.</p>
    <?php $query = http_build_query($filters); ?>
    <div class="cm-actions">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#report-preview-modal" data-preview-url="<?= site_url('reports/index/pdf').'?'.html_escape($query) ?>"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Ekspor PDF</button>
    </div>
</div>
<?php if (!$print): ?>
<div class="modal fade no-print" id="report-preview-modal" tabindex="-1" role="dialog" aria-labelledby="report-preview-title">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                <h2 class="modal-title" id="report-preview-title">Pratinjau laporan PDF</h2>
                <p>Menampilkan laporan berdasarkan filter yang telah diterapkan.</p>
            </div>
            <div class="modal-body">
                <?php $this->load->view('expense_preview'); ?>
            </div>
            <div class="modal-footer">
                <a class="btn btn-primary" href="<?= site_url('reports/index/pdf').'?'.html_escape($query) ?>" data-pdf-download>Unduh PDF</a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url('assets/js/expense-preview.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = $('#report-preview-modal');
    var preview = createExpensePreview(modal.find('.cm-attachment-preview')[0]);
    modal.on('show.bs.modal', function (event) {
        var timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';
        var previewUrl = new URL(event.relatedTarget.getAttribute('data-preview-url'), window.location.href);
        var download = modal.find('[data-pdf-download]')[0];
        var downloadUrl = new URL(download.href, window.location.href);
        previewUrl.searchParams.set('timezone', timezone);
        downloadUrl.searchParams.set('timezone', timezone);
        download.href = downloadUrl.toString();
        preview.load(previewUrl.toString());
    });
    modal.on('hidden.bs.modal', preview.clear);
});
</script>
<?php endif; ?>
<div class="cm-print-heading">
    <h1>Laporan proyek</h1>
    <p>Periode tanggal mulai: <?= html_escape($filters['from'] ? tanggal_indonesia($filters['from']) : 'Semua') ?> &ndash; <?= html_escape($filters['to'] ? tanggal_indonesia($filters['to']) : 'Semua') ?></p>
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
        <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Tahapan</th><th>Bobot</th><th>Status</th><th>Aktual</th><th>Catatan</th><th>Bukti</th></tr></thead><tbody>
        <?php foreach ($row['stages'] as $stage): ?><tr><td><?= html_escape($stage['name']) ?></td><td><?= html_escape($stage['weight']) ?>%</td><td><?= html_escape($stage['status']) ?></td><td><?= html_escape(tanggal_indonesia($stage['actual_date'])) ?></td><td><?= html_escape($stage['notes'] ?: '') ?></td><td><?php if ($stage['media_id']): ?><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>">Unduh</a><?php endif; ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
        <h3>Beban</h3>
        <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Dicatat oleh</th><th>Bukti</th></tr></thead><tbody>
        <?php foreach ($row['expenses'] as $expense): ?><tr><td><?= html_escape(tanggal_indonesia($expense['expense_date'])) ?></td><td><?= html_escape($expense['category_name']) ?></td><td><?= html_escape($expense['description']) ?></td><td><?= rupiah($expense['amount']) ?></td><td><?= html_escape($expense['author_name']) ?> (@<?= html_escape($expense['author_username']) ?>)<?php if ($expense['updated_by']): ?><br><small>Diubah oleh <?= html_escape($expense['editor_name']) ?> (@<?= html_escape($expense['editor_username']) ?>)<br><time class="cm-local-time" datetime="<?= html_escape(str_replace(' ', 'T', $expense['updated_at']).'Z') ?>"><?= html_escape(tanggal_indonesia(substr($expense['updated_at'], 0, 10)).' '.substr($expense['updated_at'], 11)) ?> UTC</time></small><?php endif; ?></td><td><?php if ($expense['media_id']): ?><a href="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>">Unduh</a><?php endif; ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="cm-card">Tidak ada proyek yang cocok.</div><?php endif; ?>
<?php if ($print): ?><script>window.addEventListener('load', function () { window.print(); });</script><?php endif; ?>
