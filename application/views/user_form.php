<div class="cm-card cm-narrow-card">
    <h1>Tambah pegawai</h1>
    <p>Buat akun pegawai yang dapat ditugaskan sebagai PIC proyek.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
    <?= form_open('users/create') ?>
        <div class="form-group"><label>Nama <input name="name" class="form-control" maxlength="150" value="<?= html_escape(set_value('name')) ?>" required></label></div>
        <div class="form-group"><label>Username <input name="username" class="form-control" pattern="[a-zA-Z0-9_.-]{3,100}" maxlength="100" value="<?= html_escape(set_value('username')) ?>" required></label></div>
        <div class="form-group"><label>Password awal (12–72 karakter) <input name="password" type="password" class="form-control" minlength="12" maxlength="72" autocomplete="new-password" required></label></div>
        <div class="cm-actions cm-form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-default" href="<?= site_url('users') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
