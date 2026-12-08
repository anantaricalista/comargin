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
        <div><h1><?= html_escape($project['name']) ?></h1><p><?= html_escape($project['client_name']) ?> &middot; <?= html_escape($project['start_date']) ?> sampai <?= html_escape($project['target_date']) ?></p></div>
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
                    <span>Bobot <?= html_escape($stage['weight']) ?>%<?php if ($stage['actual_date']): ?> &middot; Selesai <?= html_escape($stage['actual_date']) ?><?php endif; ?></span>
                </span>
                <span class="cm-status <?= $stage['status'] === 'selesai' ? 'is-done' : ($stage['status'] === 'sedang_berjalan' ? 'is-running' : '') ?>"><?= html_escape(isset($stage_labels[$stage['status']]) ? $stage_labels[$stage['status']] : $stage['status']) ?></span>
                <span class="cm-stage-chevron glyphicon glyphicon-chevron-down" aria-hidden="true"></span>
            </summary>
            <div class="cm-stage-content">
            <p>Perbarui status, catatan, atau bukti untuk tahapan ini.</p>
            <?php if ($stage['media_id']): ?><p><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>"><span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span> Unduh bukti progres saat ini</a></p><?php endif; ?>
            <?= form_open_multipart('projects/stage/'.$project['id'].'/'.$stage['id'], array('class' => 'stage-form')) ?>
                <div class="cm-form-grid">
                <div class="form-group"><label>Status <select name="status" class="form-control">
                    <?php foreach ($stage_labels as $status => $label): ?><option value="<?= $status ?>" <?= $stage['status'] === $status ? 'selected' : '' ?>><?= html_escape($label) ?></option><?php endforeach; ?>
                </select></label></div>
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
        status.addEventListener('change', updateDate);
        updateDate();
    });
    document.querySelectorAll('input[type=file]').forEach(function (input) {
        input.addEventListener('change', function () {
            input.setCustomValidity(input.files.length && input.files[0].size > 2 * 1024 * 1024 ? 'Ukuran maksimum 2 MB.' : '');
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
        <div class="form-group"><label>Kategori <select name="category_id" class="form-control" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= html_escape($category['name']) ?></option><?php endforeach; ?></select></label></div>
        <div class="form-group"><label>Keterangan <input name="description" class="form-control" maxlength="255" required></label></div>
        <div class="form-group"><label>Nominal (Rp) <input name="amount" type="number" min="0.01" max="9999999999999.99" step="0.01" class="form-control" required></label></div>
        <div class="form-group"><label>Bukti (JPG, PNG, PDF; maks. 2 MB) <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf"></label></div>
        </div>
        <button class="btn btn-primary">Simpan beban</button>
    <?= form_close() ?>
    </div>
    </details>
    <div class="cm-section-heading"><h2>Riwayat beban</h2><p><?= count($expenses) ?> transaksi tercatat.</p></div>
    <div class="table-responsive">
    <table class="table table-striped datatable"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Dicatat oleh</th><th>Bukti</th><?php if ($current_user['role'] !== 'pegawai'): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody>
        <?php foreach ($expenses as $expense): ?><tr>
            <td><?= html_escape($expense['expense_date']) ?></td><td><?= html_escape($expense['category_name']) ?></td><td><?= html_escape($expense['description']) ?></td><td><?= rupiah($expense['amount']) ?></td><td><?= html_escape($expense['author_name']) ?></td>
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
                    <p class="cm-preview-message" role="status">Memuat pratinjau...</p>
                    <img class="cm-preview-image" alt="Bukti beban" hidden>
                    <div class="cm-preview-document" hidden>
                        <div class="cm-preview-pages">
                            <button type="button" class="btn btn-default btn-sm cm-preview-previous">Sebelumnya</button>
                            <span class="cm-preview-page-number" aria-live="polite"></span>
                            <button type="button" class="btn btn-default btn-sm cm-preview-next">Berikutnya</button>
                        </div>
                        <canvas class="cm-preview-canvas" role="img" aria-label="Halaman dokumen PDF"></canvas>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-primary cm-preview-download" href="#">Unduh bukti</a>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = $('#expense-preview-modal');
        var request, objectUrl, pdfDocument, renderTask, pageNumber;
        var image = modal.find('.cm-preview-image')[0];
        var documentPreview = modal.find('.cm-preview-document')[0];
        var canvas = modal.find('.cm-preview-canvas')[0];
        var previous = modal.find('.cm-preview-previous')[0];
        var next = modal.find('.cm-preview-next')[0];
        var pageLabel = modal.find('.cm-preview-page-number')[0];
        var message = modal.find('.cm-preview-message')[0];
        image.addEventListener('error', function () {
            image.hidden = true;
            message.textContent = 'Gambar tidak dapat ditampilkan. Coba unduh bukti.';
            message.hidden = false;
        });
        function clearPreview() {
            if (request) request.abort();
            request = null;
            if (renderTask) renderTask.cancel();
            renderTask = null;
            if (pdfDocument) pdfDocument.destroy();
            pdfDocument = null;
            image.hidden = true;
            image.removeAttribute('src');
            documentPreview.hidden = true;
            canvas.width = canvas.height = 0;
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
        function renderPage(number, currentRequest) {
            previous.disabled = next.disabled = true;
            pdfDocument.getPage(number).then(function (page) {
                if (request !== currentRequest) return;
                var base = page.getViewport({ scale: 1 });
                var scale = Math.min(1.5, 1200 / base.width, 4000 / base.height);
                var viewport = page.getViewport({ scale: scale });
                canvas.width = Math.ceil(viewport.width);
                canvas.height = Math.ceil(viewport.height);
                renderTask = page.render({ canvasContext: canvas.getContext('2d'), viewport: viewport });
                return renderTask.promise.then(function () {
                    if (request !== currentRequest) return;
                    renderTask = null;
                    pageNumber = number;
                    pageLabel.textContent = 'Halaman ' + number + ' dari ' + pdfDocument.numPages;
                    previous.disabled = number <= 1;
                    next.disabled = number >= pdfDocument.numPages;
                    message.hidden = true;
                    documentPreview.hidden = false;
                });
            }).catch(function (error) {
                if (request !== currentRequest || error.name === 'RenderingCancelledException') return;
                documentPreview.hidden = true;
                message.textContent = 'Dokumen tidak dapat ditampilkan. Coba unduh bukti.';
                message.hidden = false;
            });
        }
        previous.addEventListener('click', function () { if (pdfDocument && pageNumber > 1) renderPage(pageNumber - 1, request); });
        next.addEventListener('click', function () { if (pdfDocument && pageNumber < pdfDocument.numPages) renderPage(pageNumber + 1, request); });
        modal.on('show.bs.modal', function (event) {
            var link = event.relatedTarget;
            clearPreview();
            modal.find('.cm-preview-description').text(link.getAttribute('data-description'));
            modal.find('.cm-preview-download').attr('href', link.getAttribute('data-download-url'));
            message.textContent = 'Memuat pratinjau...';
            message.hidden = false;
            request = new AbortController();
            var currentRequest = request;
            fetch(link.getAttribute('data-preview-url'), { credentials: 'same-origin', signal: currentRequest.signal })
                .then(function (response) {
                    var type = (response.headers.get('content-type') || '').split(';')[0].trim();
                    if (!response.ok || ['image/jpeg', 'image/png', 'application/pdf'].indexOf(type) === -1) {
                        throw new Error('Pratinjau tidak tersedia.');
                    }
                    return response.blob().then(function (blob) { return { blob: blob, type: type }; });
                })
                .then(function (result) {
                    if (request !== currentRequest) return;
                    if (result.type === 'application/pdf') {
                        return Promise.all([
                            import('https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.min.mjs'),
                            result.blob.arrayBuffer()
                        ]).then(function (values) {
                            if (request !== currentRequest) return;
                            var pdfjs = values[0];
                            pdfjs.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.worker.min.mjs';
                            return pdfjs.getDocument({ data: values[1], isEvalSupported: false }).promise.then(function (document) {
                                if (request !== currentRequest) { document.destroy(); return; }
                                pdfDocument = document;
                                renderPage(1, currentRequest);
                            });
                        });
                    } else {
                        objectUrl = URL.createObjectURL(result.blob);
                        message.hidden = true;
                        image.src = objectUrl;
                        image.hidden = false;
                    }
                })
                .catch(function (error) {
                    if (error.name === 'AbortError' || request !== currentRequest) return;
                    message.textContent = 'Pratinjau gagal dimuat. Coba unduh bukti atau ulangi kembali.';
                });
        });
        modal.on('hidden.bs.modal', clearPreview);
    });
    </script>
</div>
