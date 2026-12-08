<div class="cm-card cm-narrow-card">
    <h1>Ubah password pegawai</h1>
    <p>Tetapkan password baru untuk <strong><?= html_escape($employee['name']) ?></strong> (<?= html_escape($employee['username']) ?>).</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
    <?= form_open('users/password/'.$employee['id']) ?>
        <div class="form-group"><label>Password baru (12–72 karakter) <input name="new_password" type="password" class="form-control" minlength="12" maxlength="72" autocomplete="new-password" required></label></div>
        <div class="form-group"><label>Konfirmasi password <input name="confirm_password" type="password" class="form-control" minlength="12" maxlength="72" autocomplete="new-password" required></label></div>
        <div class="cm-actions cm-form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-default" href="<?= site_url('users') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
