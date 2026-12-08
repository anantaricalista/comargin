<div class="cm-card cm-narrow-card">
    <h1><?= html_escape($info['label']) ?></h1>
    <p>Isi nama <?= html_escape(strtolower($info['label'])) ?> yang akan digunakan dalam proyek.</p>
    <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
    <?= form_open() ?>
        <div class="form-group">
            <label for="name">Nama</label>
            <input id="name" name="name" class="form-control" maxlength="150" required value="<?= html_escape(set_value('name', $item['name'])) ?>">
        </div>
        <div class="cm-actions cm-form-actions"><button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-default" href="<?= site_url('master/index/'.$type) ?>">Batal</a></div>
    <?= form_close() ?>
</div>
