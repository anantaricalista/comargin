<div class="cm-card cm-narrow-card">
    <h1>Edit beban</h1>
    <p>Perbarui pengeluaran untuk proyek <strong><?= html_escape($project['name']) ?></strong>. Pencatat awal tetap tercatat.</p>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= html_escape($error) ?> Jika Anda memilih bukti baru, pilih kembali filenya.</div><?php endif; ?>
    <?= form_open_multipart('projects/edit_expense/'.$project['id'].'/'.$expense['id']) ?>
        <div class="cm-form-grid">
            <div class="form-group"><label>Tanggal <input type="date" name="expense_date" class="form-control" value="<?= html_escape($expense['expense_date']) ?>" required></label></div>
            <div class="form-group"><label for="expense-category">Kategori</label><select id="expense-category" name="category_id" class="form-control" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) $expense['category_id'] === (string) $category['id'] ? 'selected' : '' ?>><?= html_escape($category['name']) ?></option><?php endforeach; ?>
            </select></div>
            <div class="form-group"><label>Keterangan <input name="description" class="form-control" maxlength="255" value="<?= html_escape($expense['description']) ?>" required></label></div>
            <div class="form-group"><label>Nominal (Rp) <input name="amount" type="number" min="<?= money_cents($original_amount) % 100 !== 0 ? '0.01' : '1' ?>" max="9999999999999.99" step="<?= money_cents($original_amount) % 100 !== 0 ? 'any' : '1' ?>" class="form-control" data-money-field data-money-whole="1" data-money-original="<?= html_escape($original_amount) ?>" aria-describedby="expense-format" value="<?= html_escape($expense['amount']) ?>" required></label><span id="expense-format" class="help-block">Masukkan rupiah bulat, misalnya 1.000.000.<?= money_cents($original_amount) % 100 !== 0 ? ' Nilai lama berdesimal boleh dipertahankan jika tidak diubah.' : '' ?></span></div>
        </div>
        <div class="form-group">
            <label>Bukti saat ini</label>
            <?php if ($expense['media_id']): ?>
                <p class="help-block">Lampiran sudah tersedia. Pratinjau ditampilkan di bawah.</p>
                <div id="current-expense-preview" data-preview-url="<?= site_url('projects/attachment/expense/'.$expense['id'].'/preview') ?>">
                    <?php $this->load->view('expense_preview'); ?>
                </div>
                <p class="help-block">Jika pratinjau tidak tampil, <a href="<?= site_url('projects/attachment/expense/'.$expense['id']) ?>">unduh bukti saat ini</a>.</p>
            <?php else: ?>
                <p class="help-block">Belum ada lampiran.</p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="expense-attachment">Bukti baru (JPG, PNG; maks. 2 MB)</label>
            <input id="expense-attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png">
            <p class="help-block"><?= $expense['media_id'] ? 'Kosongkan untuk mempertahankan bukti saat ini. File baru akan menggantikannya.' : 'Opsional: pilih file untuk menambahkan bukti.' ?></p>
        </div>
        <div class="cm-actions cm-form-actions">
            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            <a class="btn btn-default" href="<?= site_url('projects/detail/'.$project['id']) ?>#beban-proyek">Batal</a>
        </div>
    <?= form_close() ?>
</div>
<?php if ($expense['media_id']): ?>
<script src="<?= base_url('assets/js/expense-preview.js') ?>"></script>
<?php endif; ?>
<script>
<?php if ($expense['media_id']): ?>
var currentPreview = document.getElementById('current-expense-preview');
createExpensePreview(currentPreview).load(currentPreview.getAttribute('data-preview-url'));
<?php endif; ?>
document.getElementById('expense-attachment').addEventListener('change', function () {
    var file = this.files[0];
    var error = file && file.size > 2 * 1024 * 1024 ? 'Ukuran maksimum 2 MB.' : '';
    if (!error && file && !/\.(jpe?g|png)$/i.test(file.name)) {
        error = 'Bukti beban harus berupa gambar JPG atau PNG.';
    }
    this.setCustomValidity(error);
});
</script>
