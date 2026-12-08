<?php
$deal = money_cents($project['deal_amount']);
$cost = money_cents($project['total_expenses']);
?>
<div class="cm-card">
    <h1><?= html_escape($project['name']) ?></h1>
    <p><?= html_escape($project['client_name']) ?> &middot; <?= html_escape($project['status']) ?> &middot; <?= html_escape($project['start_date']) ?> sampai <?= html_escape($project['target_date']) ?></p>
    <p>PIC: <?= html_escape(implode(', ', array_column($pics, 'name'))) ?></p>
    <p>Progres <?= (float) $project['progress'] ?>%</p>
    <div class="progress"><div class="progress-bar" style="width:<?= (float) $project['progress'] ?>%"></div></div>
    <?php if ($current_user['role'] !== 'pegawai'): ?>
        <p>Deal: <strong><?= rupiah_cents($deal) ?></strong> &middot; Beban: <strong><?= rupiah_cents($cost) ?></strong></p>
        <?php if (($deal > 0 && $cost >= $deal * .8) || ($deal === 0 && $cost > 0)): ?><div class="alert alert-<?= $cost >= $deal ? 'danger' : 'warning' ?>"><?= $cost >= $deal ? 'Beban mencapai atau melebihi deal.' : 'Beban mendekati deal (80% atau lebih).' ?></div><?php endif; ?>
        <a class="btn btn-default" href="<?= site_url('projects/edit/'.$project['id']) ?>">Edit proyek</a>
    <?php endif; ?>
    <?php if ($can_profit): ?><p>Laba kotor: <strong><?= rupiah_cents($deal - $cost) ?></strong> &middot; Margin: <?= $deal ? number_format(($deal - $cost) / $deal * 100, 2, ',', '.').'%' : 'Tidak tersedia' ?></p><?php endif; ?>
</div>
<div class="cm-card">
    <div class="cm-card-heading"><div><h2>Tahapan proyek</h2><p>Perbarui status, catatan, dan bukti progres setiap tahapan.</p></div></div>
    <?php foreach ($stages as $stage): ?>
        <div class="panel panel-default"><div class="panel-body">
            <h3><?= html_escape($stage['name']) ?> <small><?= html_escape($stage['weight']) ?>%</small></h3>
            <?php if ($stage['attachment']): ?><p><a href="<?= site_url('projects/attachment/milestone/'.$stage['id']) ?>">Unduh bukti progres</a></p><?php endif; ?>
            <?= form_open_multipart('projects/stage/'.$project['id'].'/'.$stage['id'], array('class' => 'stage-form')) ?>
                <div class="form-group"><label>Status <select name="status" class="form-control">
                    <?php foreach (array('belum_mulai', 'sedang_berjalan', 'selesai') as $status): ?><option value="<?= $status ?>" <?= $stage['status'] === $status ? 'selected' : '' ?>><?= html_escape(str_replace('_', ' ', $status)) ?></option><?php endforeach; ?>
                </select></label></div>
                <div class="form-group"><label>Tanggal selesai aktual <input type="date" name="actual_date" class="form-control" value="<?= html_escape($stage['actual_date'] ?: '') ?>"></label></div>
                <div class="form-group"><label>Catatan <textarea name="notes" class="form-control" maxlength="5000"><?= html_escape($stage['notes'] ?: '') ?></textarea></label></div>
                <div class="form-group"><label>Bukti progres (JPG, PNG, PDF; maks. 2 MB) <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf"></label></div>
                <button class="btn btn-primary">Perbarui tahapan</button>
            <?= form_close() ?>
        </div></div>
    <?php endforeach; ?>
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
<div class="cm-card">
    <div class="cm-card-heading"><div><h2>Catat beban</h2><p>Tambahkan pengeluaran beserta bukti transaksi.</p></div></div>
    <?= form_open_multipart('projects/expense/'.$project['id']) ?>
        <div class="form-group"><label>Tanggal <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required></label></div>
        <div class="form-group"><label>Kategori <select name="category_id" class="form-control" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= html_escape($category['name']) ?></option><?php endforeach; ?></select></label></div>
        <div class="form-group"><label>Keterangan <input name="description" class="form-control" maxlength="255" required></label></div>
        <div class="form-group"><label>Nominal (Rp) <input name="amount" type="number" min="0.01" max="9999999999999.99" step="0.01" class="form-control" required></label></div>
        <div class="form-group"><label>Bukti (JPG, PNG, PDF; maks. 2 MB) <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf"></label></div>
        <button class="btn btn-primary">Simpan beban</button>
    <?= form_close() ?>
</div>
<div class="cm-card table-responsive">
    <div class="cm-card-heading"><div><h2>Rincian beban</h2><p>Riwayat pengeluaran proyek.</p></div></div>
    <table class="table table-striped datatable"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Dicatat oleh</th><th>Bukti</th></tr></thead><tbody>
        <?php foreach ($expenses as $expense): ?><tr>
            <td><?= html_escape($expense['expense_date']) ?></td><td><?= html_escape($expense['category_name']) ?></td><td><?= html_escape($expense['description']) ?></td><td><?= rupiah($expense['amount']) ?></td><td><?= html_escape($expense['author_name']) ?></td>
            <td><?php if ($expense['attachment']): ?><a href="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>">Unduh</a><?php endif; ?></td>
        </tr><?php endforeach; ?>
    </tbody></table>
</div>
