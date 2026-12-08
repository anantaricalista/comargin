<div class="cm-card">
    <h1>Pegawai</h1>
    <p><a class="btn btn-primary" href="<?= site_url('users/create') ?>">Tambah pegawai</a></p>
    <table class="table table-striped datatable"><thead><tr><th>Nama</th><th>Username</th></tr></thead><tbody>
        <?php foreach ($employees as $employee): ?><tr><td><?= html_escape($employee['name']) ?></td><td><?= html_escape($employee['username']) ?></td></tr><?php endforeach; ?>
    </tbody></table>
</div>
