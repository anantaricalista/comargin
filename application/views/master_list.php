<div class="cm-card">
    <div class="cm-card-heading">
        <div><h1><?= html_escape($info['label']) ?></h1><p>Kelola data <?= html_escape(strtolower($info['label'])) ?> yang digunakan dalam proyek.</p></div>
        <a class="btn btn-primary" href="<?= site_url('master/edit/'.$type) ?>"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped datatable">
            <thead><tr><th>Nama</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= html_escape($item['name']) ?></td>
                    <td class="cm-table-actions">
                        <a class="btn btn-default btn-sm" href="<?= site_url('master/edit/'.$type.'/'.$item['id']) ?>">Edit</a>
                        <?= form_open('master/delete/'.$type.'/'.$item['id'], array('style' => 'display:inline', 'onsubmit' => "return confirm('Hapus data ini?')")) ?>
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        <?= form_close() ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
