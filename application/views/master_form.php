<div class="cm-card">
    <h1><?= html_escape($info['label']) ?></h1>
    <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
    <?= form_open() ?>
        <div class="form-group">
            <label for="name">Nama</label>
            <input id="name" name="name" class="form-control" maxlength="150" required value="<?= html_escape(set_value('name', $item['name'])) ?>">
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-default" href="<?= site_url('master/index/'.$type) ?>">Batal</a>
    <?= form_close() ?>
</div>
