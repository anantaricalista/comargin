<div class="cm-card cm-narrow-card">
    <h1>Ubah password</h1>
    <p>Masukkan password saat ini dan tentukan password baru untuk akun Anda.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
    <?= form_open('account/password') ?>
        <div class="form-group"><label>Password saat ini <input name="old_password" type="password" class="form-control" autocomplete="current-password" required></label></div>
        <div class="form-group"><label>Password baru (12–72 karakter) <input name="new_password" type="password" class="form-control" minlength="12" maxlength="72" autocomplete="new-password" required></label></div>
        <div class="form-group"><label>Konfirmasi password <input name="confirm_password" type="password" class="form-control" minlength="12" maxlength="72" autocomplete="new-password" required></label></div>
        <div class="cm-actions cm-form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-default" href="<?= site_url('dashboard') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
