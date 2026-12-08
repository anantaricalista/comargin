<?php
$deal = money_cents($project['deal_amount']);
$cost = money_cents($project['total_expenses']);
$stage_counts = array('belum_mulai' => 0, 'sedang_berjalan' => 0, 'selesai' => 0);
$stage_labels = array('belum_mulai' => 'Belum mulai', 'sedang_berjalan' => 'Sedang berjalan', 'selesai' => 'Selesai');
foreach ($stages as $stage) {
    if (isset($stage_counts[$stage['status']])) {
        $stage_counts[$stage['status']]++;
    }
}
?>
<div class="cm-card" id="ringkasan-proyek">
    <div class="cm-card-heading">
        <div><h1><?= html_escape($project['name']) ?></h1><p><?= html_escape($project['client_name']) ?> &middot; <?= html_escape(tanggal_indonesia($project['start_date'])) ?> sampai <?= html_escape(tanggal_indonesia($project['target_date'])) ?></p></div>
        <span class="cm-status <?= $project['status'] === 'berjalan' ? 'is-running' : ($project['status'] === 'selesai' ? 'is-done' : 'is-cancelled') ?>"><?= html_escape(ucfirst($project['status'])) ?></span>
    </div>
    <div class="cm-project-summary">
        <div><span class="cm-summary-label">Penanggung jawab</span><strong><?= html_escape(implode(', ', array_column($pics, 'name'))) ?></strong></div>
        <div><span class="cm-summary-label">Progres proyek</span><div class="cm-progress"><div class="progress"><div class="progress-bar" role="progressbar" aria-label="Progres proyek" aria-valuenow="<?= (float) $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?= (float) $project['progress'] ?>%"></div></div><strong><?= (float) $project['progress'] ?>%</strong></div></div>
    </div>
    <?php if ($current_user['role'] !== 'pegawai'): ?>
        <div class="cm-project-summary cm-financial-summary">
            <div><span class="cm-summary-label">Nominal deal</span><strong><?= rupiah_cents($deal) ?></strong></div>
            <div><span class="cm-summary-label">Total beban</span><strong><?= rupiah_cents($cost) ?></strong></div>
            <?php if ($can_profit): ?><div><span class="cm-summary-label">Laba kotor</span><strong><?= rupiah_cents($deal - $cost) ?></strong></div><div><span class="cm-summary-label">Margin</span><strong><?= $deal ? number_format(($deal - $cost) / $deal * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?></strong></div><?php endif; ?>
        </div>
        <?php if (($deal > 0 && $cost >= $deal * .8) || ($deal === 0 && $cost > 0)): ?><div class="alert alert-<?= $cost >= $deal ? 'danger' : 'warning' ?>"><?= $cost >= $deal ? 'Beban mencapai atau melebihi deal.' : 'Beban mendekati deal (80% atau lebih).' ?></div><?php endif; ?>
        <div class="cm-actions"><a class="btn btn-default" href="<?= site_url('projects/edit/'.$project['id']) ?>">Edit proyek</a><a class="btn btn-default" href="<?= site_url('dashboard') ?>">Kembali</a></div>
    <?php else: ?>
        <a class="btn btn-default" href="<?= site_url('dashboard') ?>">Kembali</a>
    <?php endif; ?>
</div>
<nav class="cm-detail-nav" aria-label="Bagian detail proyek">
    <a href="#ringkasan-proyek">Ringkasan</a>
    <a href="#tahapan-proyek">Tahapan <span><?= count($stages) ?></span></a>
    <a href="#beban-proyek">Beban <span><?= count($expenses) ?></span></a>
</nav>
<div class="cm-card" id="tahapan-proyek">
    <div class="cm-card-heading"><div><h2>Tahapan proyek</h2><p>Pilih tahapan untuk melihat dan memperbarui progresnya.</p></div></div>
    <div class="cm-stage-overview" aria-label="Ringkasan status tahapan">
        <span><strong><?= $stage_counts['belum_mulai'] ?></strong> Belum mulai</span>
        <span><strong><?= $stage_counts['sedang_berjalan'] ?></strong> Sedang berjalan</span>
        <span><strong><?= $stage_counts['selesai'] ?></strong> Selesai</span>
    </div>
    <?php if (!$stages): ?><p class="cm-empty-state">Belum ada tahapan untuk proyek ini.</p><?php endif; ?>
    <div class="cm-stage-list">
    <?php foreach ($stages as $index => $stage): ?>
        <details class="cm-stage" id="stage-<?= (int) $stage['id'] ?>" <?= $open_panel === 'stage-'.(int) $stage['id'] ? 'open' : '' ?>>
            <summary class="cm-stage-toggle">
                <span class="cm-stage-number" aria-hidden="true"><?= $index + 1 ?></span>
                <span class="cm-stage-title">
                    <strong><?= html_escape($stage['name']) ?></strong>
                    <span>Bobot <?= html_escape($stage['weight']) ?>%<?php if ($stage['actual_date']): ?> &middot; Selesai <?= html_escape(tanggal_indonesia($stage['actual_date'])) ?><?php endif; ?></span>
                </span>
                <span class="cm-status <?= $stage['status'] === 'selesai' ? 'is-done' : ($stage['status'] === 'sedang_berjalan' ? 'is-running' : '') ?>"><?= html_escape(isset($stage_labels[$stage['status']]) ? $stage_labels[$stage['status']] : $stage['status']) ?></span>
                <span class="cm-stage-chevron glyphicon glyphicon-chevron-down" aria-hidden="true"></span>
            </summary>
            <div class="cm-stage-content">
            <p>Perbarui status, catatan, atau bukti untuk tahapan ini.</p>
            <?php if ($stage['media_id']): ?><p><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>"><span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span> Unduh bukti progres saat ini</a></p><?php endif; ?>
            <?= form_open_multipart('projects/stage/'.$project['id'].'/'.$stage['id'], array('class' => 'stage-form')) ?>
                <div class="cm-form-grid">
                <div class="form-group"><label for="stage-status-<?= (int) $stage['id'] ?>">Status</label><select id="stage-status-<?= (int) $stage['id'] ?>" name="status" class="form-control">
                    <?php foreach ($stage_labels as $status => $label): ?><option value="<?= $status ?>" <?= $stage['status'] === $status ? 'selected' : '' ?>><?= html_escape($label) ?></option><?php endforeach; ?>
                </select></div>
                <div class="form-group"><label>Tanggal selesai aktual <input type="date" name="actual_date" class="form-control" value="<?= html_escape($stage['actual_date'] ?: '') ?>"></label><span class="help-block">Diisi saat status selesai.</span></div>
                <div class="form-group"><label>Catatan <textarea name="notes" class="form-control" maxlength="5000"><?= html_escape($stage['notes'] ?: '') ?></textarea></label></div>
                <div class="form-group"><label>Bukti progres (JPG, PNG, PDF; maks. 2 MB) <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf"></label><span class="help-block">Opsional. File baru menggantikan bukti saat ini.</span></div>
                </div>
                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            <?= form_close() ?>
            </div>
        </details>
    <?php endforeach; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.stage-form').forEach(function (form) {
        var status = form.querySelector('[name=status]'), date = form.querySelector('[name=actual_date]');
        function updateDate() {
            var completed = status.value === 'selesai';
            date.required = completed;
            date.disabled = !completed;
            if (!completed) date.value = '';
        }
        if (window.jQuery) {
            window.jQuery(status).on('change', updateDate);
        } else {
            status.addEventListener('change', updateDate);
        }
        updateDate();
    });
    document.querySelectorAll('input[type=file]').forEach(function (input) {
        input.addEventListener('change', function () {
            var file = input.files[0];
            var error = file && file.size > 2 * 1024 * 1024 ? 'Ukuran maksimum 2 MB.' : '';
            if (!error && file && input.hasAttribute('data-expense-image') && !/\.(jpe?g|png)$/i.test(file.name)) {
                error = 'Bukti beban harus berupa gambar JPG atau PNG.';
            }
            input.setCustomValidity(error);
        });
    });
});
</script>
<div class="cm-card" id="beban-proyek">
    <div class="cm-card-heading"><div><h2>Beban proyek</h2><p>Catat dan tinjau pengeluaran beserta bukti transaksi.</p></div></div>
    <details class="cm-expense-entry" <?= $open_panel === 'expense-form' ? 'open' : '' ?>>
    <summary class="cm-expense-toggle"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Catat beban baru</summary>
    <div class="cm-expense-content">
    <?= form_open_multipart('projects/expense/'.$project['id']) ?>
        <div class="cm-form-grid">
        <div class="form-group"><label>Tanggal <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required></label></div>
        <div class="form-group"><label for="expense-category">Kategori</label><select id="expense-category" name="category_id" class="form-control" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= html_escape($category['name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Keterangan <input name="description" class="form-control" maxlength="255" required></label></div>
        <div class="form-group"><label>Nominal (Rp) <input name="amount" type="number" min="1" max="9999999999999" step="1" class="form-control" data-money-field data-money-whole="1" aria-describedby="expense-format" required></label><span id="expense-format" class="help-block">Masukkan rupiah bulat, misalnya 1.000.000.</span></div>
        <div class="form-group"><label>Bukti (JPG, PNG; maks. 2 MB) <input type="file" name="attachment" accept=".jpg,.jpeg,.png" data-expense-image></label></div>
        </div>
        <button class="btn btn-primary">Simpan beban</button>
    <?= form_close() ?>
    </div>
    </details>
    <div class="cm-section-heading"><h2>Riwayat beban</h2><p><?= count($expenses) ?> transaksi tercatat.</p></div>
    <div class="table-responsive">
    <table class="table table-striped datatable"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Dicatat oleh</th><th>Bukti</th><?php if ($current_user['role'] !== 'pegawai'): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody>
        <?php foreach ($expenses as $expense): ?><tr>
            <td data-order="<?= html_escape($expense['expense_date']) ?>"><?= html_escape(tanggal_indonesia($expense['expense_date'])) ?></td><td><?= html_escape($expense['category_name']) ?></td><td><?= html_escape($expense['description']) ?></td><td><?= rupiah($expense['amount']) ?></td>
            <td><?= html_escape($expense['author_name']) ?><br><small>@<?= html_escape($expense['author_username']) ?></small><?php if ($expense['updated_by']): ?><br><small>Diubah oleh <?= html_escape($expense['editor_name']) ?> (@<?= html_escape($expense['editor_username']) ?>)<br><time class="cm-local-time" datetime="<?= html_escape(str_replace(' ', 'T', $expense['updated_at']).'Z') ?>"><?= html_escape(tanggal_indonesia(substr($expense['updated_at'], 0, 10)).' '.substr($expense['updated_at'], 11)) ?> UTC</time></small><?php endif; ?></td>
            <td><?php if ($expense['media_id']): ?><button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#expense-preview-modal" data-preview-url="<?= site_url('projects/attachment/expense/'.$expense['id'].'/preview') ?>" data-download-url="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>" data-description="<?= html_escape($expense['description']) ?>" aria-label="Lihat bukti: <?= html_escape($expense['description']) ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Lihat</button><?php else: ?>–<?php endif; ?></td>
            <?php if ($current_user['role'] !== 'pegawai'): ?><td><a class="btn btn-default btn-sm" href="<?= site_url('projects/edit_expense/'.$project['id'].'/'.$expense['id']) ?>">Edit</a></td><?php endif; ?>
        </tr><?php endforeach; ?>
    </tbody></table>
    </div>
    <div class="modal fade" id="expense-preview-modal" tabindex="-1" role="dialog" aria-labelledby="expense-preview-title">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                    <h2 class="modal-title" id="expense-preview-title">Bukti beban</h2>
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
        var modal = $('#expense-preview-modal');
        var preview = createExpensePreview(modal.find('.cm-attachment-preview')[0]);
        modal.on('show.bs.modal', function (event) {
            var link = event.relatedTarget;
            modal.find('.cm-preview-description').text(link.getAttribute('data-description'));
            modal.find('.cm-preview-download').attr('href', link.getAttribute('data-download-url'));
            preview.load(link.getAttribute('data-preview-url'));
        });
        modal.on('hidden.bs.modal', preview.clear);
    });
    </script>
</div>
