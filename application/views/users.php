<div class="cm-card">
    <div class="cm-card-heading">
        <div><h1>Pegawai</h1><p>Kelola pegawai yang dapat ditugaskan sebagai PIC proyek.</p></div>
        <a class="btn btn-primary" href="<?= site_url('users/create') ?>"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Tambah pegawai</a>
    </div>
    <div class="table-responsive"><table class="table table-striped datatable"><thead><tr><th>Nama</th><th>Username</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($employees as $employee): ?><tr>
            <td><?= html_escape($employee['name']) ?></td><td><?= html_escape($employee['username']) ?></td>
            <td class="cm-table-actions">
                <a class="btn btn-default btn-sm" href="<?= site_url('users/edit/'.$employee['id']) ?>">Edit</a>
                <a class="btn btn-warning btn-sm" href="<?= site_url('users/password/'.$employee['id']) ?>">Password</a>
                <?= form_open('users/delete/'.$employee['id'], array('onsubmit' => "return confirm('Hapus pegawai ini?')")) ?>
                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                <?= form_close() ?>
            </td>
        </tr><?php endforeach; ?>
    </tbody></table></div>
</div>
