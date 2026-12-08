<?php
$query = http_build_query($filters);
$total_deal = 0;
$total_expenses = 0;
foreach ($rows as $row) {
    $total_deal += money_cents($row['deal_amount']);
    $total_expenses += money_cents($row['total_expenses']);
}
$selected_project = $filters['project_id'] === '' ? 'Semua proyek' : 'Proyek tidak ditemukan';
foreach ($all_projects as $option) {
    if ((string) $option['id'] === $filters['project_id']) {
        $selected_project = $option['name'];
        break;
    }
}
?>
<div class="cm-dashboard-heading no-print">
    <div><h1>Laporan proyek</h1><p>Tinjau progres dan pengeluaran proyek, lalu ekspor laporan dalam PDF.</p></div>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#report-preview-modal" data-preview-url="<?= site_url('reports/index/pdf').'?'.html_escape($query) ?>"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Ekspor PDF</button>
</div>
<div class="cm-card no-print">
    <div class="cm-card-heading"><div><h2>Filter laporan</h2><p>Filter periode berdasarkan tanggal mulai proyek.</p></div></div>
    <form method="get" class="cm-filter">
        <div class="form-group"><label for="report-project">Proyek</label><select id="report-project" name="project_id" class="form-control"><option value="">Semua proyek</option><?php foreach ($all_projects as $option): ?><option value="<?= (int) $option['id'] ?>" <?= $filters['project_id'] === (string) $option['id'] ? 'selected' : '' ?>><?= html_escape($option['name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label for="report-from">Mulai dari</label><input id="report-from" type="date" name="from" class="form-control" value="<?= html_escape($filters['from']) ?>"></div>
        <div class="form-group"><label for="report-to">Sampai</label><input id="report-to" type="date" name="to" class="form-control" value="<?= html_escape($filters['to']) ?>"></div>
        <div class="cm-filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-default" href="<?= site_url('reports') ?>">Reset</a></div>
    </form>
    <p class="cm-report-filter-note">Laporan dan PDF menggunakan filter yang sudah diterapkan.</p>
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
<div class="modal fade no-print" id="report-attachment-modal" tabindex="-1" role="dialog" aria-labelledby="report-attachment-title">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                <h2 class="modal-title" id="report-attachment-title">Bukti proyek</h2>
                <p class="cm-preview-description"></p>
            </div>
            <div class="modal-body">
                <?php $this->load->view('expense_preview'); ?>
            </div>
            <div class="modal-footer">
                <a class="btn btn-primary cm-preview-download" href="#">Unduh bukti</a>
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

    var attachmentModal = $('#report-attachment-modal');
    var attachmentPreview = createExpensePreview(attachmentModal.find('.cm-attachment-preview')[0]);
    attachmentModal.on('show.bs.modal', function (event) {
        var link = event.relatedTarget;
        attachmentModal.find('#report-attachment-title').text(link.getAttribute('data-title'));
        attachmentModal.find('.cm-preview-description').text(link.getAttribute('data-description'));
        attachmentModal.find('.cm-preview-download').attr('href', link.getAttribute('data-download-url'));
        attachmentPreview.load(link.getAttribute('data-preview-url'));
    });
    attachmentModal.on('hidden.bs.modal', attachmentPreview.clear);
});
</script>
<?php endif; ?>
<div class="cm-print-heading">
    <h1>Laporan proyek</h1>
    <p>Proyek: <?= html_escape($selected_project) ?></p>
    <p>Periode tanggal mulai: <?= html_escape($filters['from'] ? tanggal_indonesia($filters['from']) : 'Semua') ?> &ndash; <?= html_escape($filters['to'] ? tanggal_indonesia($filters['to']) : 'Semua') ?></p>
</div>
<div class="cm-report-context">
    <div><h2>Ringkasan laporan</h2><p><?= html_escape($selected_project) ?> &middot; Tanggal mulai: <?= html_escape($filters['from'] ? tanggal_indonesia($filters['from']) : 'Semua') ?> &ndash; <?= html_escape($filters['to'] ? tanggal_indonesia($filters['to']) : 'Semua') ?></p></div>
    <span><?= count($rows) ?> proyek</span>
</div>
<div class="cm-report-stats">
    <div class="cm-card cm-report-stat"><span class="cm-summary-label">Total proyek</span><strong><?= count($rows) ?></strong></div>
    <div class="cm-card cm-report-stat"><span class="cm-summary-label">Total nilai deal</span><strong><?= rupiah_cents($total_deal) ?></strong></div>
    <div class="cm-card cm-report-stat"><span class="cm-summary-label">Total beban</span><strong><?= rupiah_cents($total_expenses) ?></strong></div>
    <?php if ($can_profit): ?><div class="cm-card cm-report-stat"><span class="cm-summary-label">Laba kotor</span><strong><?= rupiah_cents($total_deal - $total_expenses) ?></strong><span class="cm-report-stat-note">Margin gabungan: <?= $total_deal ? number_format(($total_deal - $total_expenses) / $total_deal * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?></span></div><?php endif; ?>
</div>
<div class="cm-report-list-heading"><h2>Rincian per proyek</h2><p>Pilih proyek untuk melihat tahapan, beban, dan bukti.</p></div>
<?php foreach ($rows as $row): $deal = money_cents($row['deal_amount']); $cost = money_cents($row['total_expenses']); ?>
    <details class="cm-card cm-report-project"<?= $print ? ' open' : '' ?>>
        <summary class="cm-report-project-toggle">
            <span class="cm-report-project-title"><strong><?= html_escape($row['name']) ?></strong><span><?= html_escape($row['client_name']) ?> &middot; Target <?= html_escape(tanggal_indonesia($row['target_date'])) ?></span></span>
            <span class="cm-status <?= $row['status'] === 'berjalan' ? 'is-running' : ($row['status'] === 'selesai' ? 'is-done' : 'is-cancelled') ?>"><?= html_escape(ucfirst($row['status'])) ?></span>
            <span class="cm-report-progress"><span>Progres <strong><?= (float) $row['progress'] ?>%</strong></span><span class="progress"><span class="progress-bar" role="progressbar" aria-label="Progres proyek" aria-valuenow="<?= (float) $row['progress'] ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?= (float) $row['progress'] ?>%"></span></span></span>
            <span class="cm-report-toggle-label"><span class="cm-report-show">Lihat rincian</span><span class="cm-report-hide">Tutup rincian</span> <span class="glyphicon glyphicon-chevron-down" aria-hidden="true"></span></span>
        </summary>
        <div class="cm-report-project-content">
            <div class="cm-project-summary cm-financial-summary">
                <div><span class="cm-summary-label">Nilai deal</span><strong><?= rupiah_cents($deal) ?></strong></div>
                <div><span class="cm-summary-label">Total beban</span><strong><?= rupiah_cents($cost) ?></strong></div>
                <?php if ($can_profit): ?><div><span class="cm-summary-label">Laba kotor</span><strong><?= rupiah_cents($deal - $cost) ?></strong></div><div><span class="cm-summary-label">Margin</span><strong><?= $deal ? number_format(($deal - $cost) / $deal * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?></strong></div><?php endif; ?>
            </div>
            <div class="cm-report-section-heading"><h3>Tahapan proyek <span><?= count($row['stages']) ?></span></h3></div>
            <?php if (!$row['stages']): ?><p class="cm-report-empty">Belum ada tahapan untuk proyek ini.</p><?php else: ?>
            <div class="table-responsive cm-report-table"><table class="table table-striped"><thead><tr><th>Tahapan</th><th>Bobot</th><th>Status</th><th>Aktual</th><th>Catatan</th><th>Bukti</th></tr></thead><tbody>
            <?php foreach ($row['stages'] as $stage): ?>
                <tr>
                    <td><?= html_escape($stage['name']) ?></td><td><?= html_escape($stage['weight']) ?>%</td>
                    <td><?= html_escape(ucfirst(str_replace('_', ' ', $stage['status']))) ?></td>
                    <td><?= html_escape(tanggal_indonesia($stage['actual_date'])) ?></td><td><?= nl2br(html_escape($stage['notes'] ?: '-')) ?></td>
                    <td>
                        <?php if (!$stage['media_id']): ?>-
                        <?php elseif ($print): ?><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>">Unduh</a>
                        <?php else: ?>
                            <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#report-attachment-modal"
                                data-preview-url="<?= site_url('projects/attachment/milestone/'.$stage['id'].'/preview') ?>"
                                data-download-url="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>"
                                data-title="Bukti progres" data-description="<?= html_escape($stage['name']) ?>" aria-label="Lihat bukti progres: <?= html_escape($stage['name']) ?>">Lihat</button>
                            <noscript><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>">Unduh</a></noscript>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
            <div class="cm-report-section-heading"><h3>Beban proyek <span><?= count($row['expenses']) ?></span></h3></div>
            <?php if (!$row['expenses']): ?><p class="cm-report-empty">Belum ada beban untuk proyek ini.</p><?php else: ?>
            <div class="table-responsive cm-report-table"><table class="table table-striped"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Pencatat / pengubah</th><th>Bukti</th></tr></thead><tbody>
            <?php foreach ($row['expenses'] as $expense): ?>
                <tr>
                    <td><?= html_escape(tanggal_indonesia($expense['expense_date'])) ?></td><td><?= html_escape($expense['category_name']) ?></td>
                    <td><?= html_escape($expense['description']) ?></td><td><?= rupiah($expense['amount']) ?></td>
                    <td><?= html_escape($expense['author_name']) ?> (@<?= html_escape($expense['author_username']) ?>)
                        <?php if ($expense['updated_by']): ?><br><small>Diubah oleh <?= html_escape($expense['editor_name']) ?> (@<?= html_escape($expense['editor_username']) ?>)<br><time class="cm-local-time" datetime="<?= html_escape(str_replace(' ', 'T', $expense['updated_at']).'Z') ?>"><?= html_escape(tanggal_indonesia(substr($expense['updated_at'], 0, 10)).' '.substr($expense['updated_at'], 11)) ?> UTC</time></small><?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$expense['media_id']): ?>-
                        <?php elseif ($print): ?><a href="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>">Unduh</a>
                        <?php else: ?>
                            <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#report-attachment-modal"
                                data-preview-url="<?= site_url('projects/attachment/expense/'.$expense['id'].'/preview') ?>"
                                data-download-url="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>"
                                data-title="Bukti beban" data-description="<?= html_escape($expense['description']) ?>" aria-label="Lihat bukti beban: <?= html_escape($expense['description']) ?>">Lihat</button>
                            <noscript><a href="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>">Unduh</a></noscript>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
            <div class="cm-report-project-action no-print"><a href="<?= site_url('projects/detail/'.$row['id']) ?>">Buka detail proyek <span aria-hidden="true">&rarr;</span></a></div>
        </div>
    </details>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="cm-card cm-empty-state"><strong>Tidak ada proyek yang sesuai filter.</strong><p>Coba ubah proyek atau rentang tanggal untuk melihat laporan.</p><a class="btn btn-default no-print" href="<?= site_url('reports') ?>">Reset filter</a></div><?php endif; ?>
<script>
(function () {
    var projects = document.querySelectorAll('.cm-report-project');
    var previouslyOpen = [];
    window.addEventListener('beforeprint', function () {
        previouslyOpen = Array.prototype.map.call(projects, function (project) {
            var open = project.open;
            project.open = true;
            return open;
        });
    });
    window.addEventListener('afterprint', function () {
        projects.forEach(function (project, index) { project.open = previouslyOpen[index]; });
    });
})();
</script>
<?php if ($print): ?><script>window.addEventListener('load', function () { window.print(); });</script><?php endif; ?>
