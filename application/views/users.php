<div class="cm-card">
    <div class="cm-card-heading">
        <div><h1>Pegawai</h1><p>Kelola pegawai yang dapat ditugaskan sebagai PIC proyek.</p></div>
        <a class="btn btn-primary" href="<?= site_url('users/create') ?>"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Tambah pegawai</a>
    </div>
    <div class="table-responsive"><table class="table table-striped datatable"><thead><tr><th>Nama</th><th>Username</th></tr></thead><tbody>
        <?php foreach ($employees as $employee): ?><tr><td><?= html_escape($employee['name']) ?></td><td><?= html_escape($employee['username']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
</div>
