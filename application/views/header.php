<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Co-Margin</title>
    <link rel="icon" href="<?= base_url('assets/img/favicon-32.png') ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
    <style>
        body { background:#f4f6f9; color:#243349; }
        .cm-header { background:#243349; color:#fff; padding:14px 0; margin-bottom:24px; }
        .cm-header a { color:#fff; margin-right:20px; }
        .cm-header form { display:inline; }
        .cm-logo { width:32px; height:32px; object-fit:contain; margin-right:8px; }
        .cm-card { background:#fff; border-radius:8px; padding:20px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .cm-header .btn { color:#243349; }
        @media print { .cm-header, .no-print { display:none !important; } .cm-card { box-shadow:none; } }
    </style>
</head>
<body>
<header class="cm-header">
    <div class="container">
        <a href="<?= site_url('dashboard') ?>"><img class="cm-logo" src="<?= base_url('assets/img/cobalance-logo.png') ?>" alt=""> <strong>Co-Margin</strong></a>
        <?php if ($current_user['role'] !== 'pegawai'): ?>
            <a href="<?= site_url('projects/edit') ?>">Proyek baru</a>
            <a href="<?= site_url('master/index/klien') ?>">Klien</a>
            <a href="<?= site_url('master/index/kategori') ?>">Kategori beban</a>
            <a href="<?= site_url('users') ?>">Pegawai</a>
            <a href="<?= site_url('reports') ?>">Laporan</a>
        <?php endif; ?>
        <span><?= html_escape($current_user['name']) ?> (<?= html_escape($current_user['role']) ?>)</span>
        <a href="<?= site_url('account/password') ?>">Ubah password</a>
        <?= form_open('auth/logout', array('class' => 'pull-right')) ?>
            <button type="submit" class="btn btn-default btn-xs">Keluar</button>
        <?= form_close() ?>
    </div>
</header>
<main class="container">
    <?php foreach (array('success' => 'success', 'error' => 'danger') as $key => $style): ?>
        <?php if ($message = $this->session->flashdata($key)): ?>
            <div class="alert alert-<?= $style ?>"><?= html_escape($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>
