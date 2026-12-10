<?php
$controller = $this->router->fetch_class();
$method = $this->router->fetch_method();
$master_type = $this->uri->segment(3);
$new_project = $controller === 'projects' && $method === 'edit' && !$this->uri->segment(3);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Co-Sentra</title>
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/img/favicon-32.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/select2/css/select2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cobalance-layout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cobalance-buttons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cobalance-master.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cosentra.css') ?>">
</head>
<body class="cb-layout">
<script>document.body.classList.add('cb-sidebar-collapsed');</script>
<header class="cb-topbar">
    <button type="button" class="cb-menu-toggle" aria-label="Buka menu navigasi" aria-controls="cb-sidebar" aria-expanded="false">
        <span class="glyphicon glyphicon-menu-hamburger" aria-hidden="true"></span>
    </button>
    <div class="cb-topbar-title">Ruang Kerja <strong>Co-Sentra</strong></div>
    <div class="cb-topbar-company cm-topbar-user">
        <span class="cm-user-icon glyphicon glyphicon-user" aria-hidden="true"></span>
        <span><strong><?= html_escape($current_user['name']) ?></strong><small><?= html_escape(ucfirst($current_user['role'])) ?></small></span>
    </div>
    <?= form_open('auth/logout', array('class' => 'cm-logout')) ?>
        <button type="submit" title="Keluar"><span class="glyphicon glyphicon-log-out" aria-hidden="true"></span><span class="cm-logout-label"> Keluar</span></button>
    <?= form_close() ?>
</header>
<div class="cb-sidebar-backdrop" hidden></div>
<nav id="cb-sidebar" class="navbar navbar-default cb-sidebar" aria-label="Navigasi utama">
    <div class="container-fluid">
    <div class="navbar-header">
    <a class="navbar-brand" href="<?= site_url('dashboard') ?>">
        <span class="cb-brand-icon"><img src="<?= base_url('assets/img/cobalance-logo.png') ?>" alt=""></span>
        <span>Co-Sentra<small>Monitoring proyek</small></span>
    </a>
    </div>
    <div id="navbar-menu">
    <div class="cm-nav-heading">MENU UTAMA</div>
    <ul class="nav navbar-nav">
        <li class="<?= $controller === 'dashboard' || ($controller === 'projects' && !$new_project) ? 'active' : '' ?>"><a href="<?= site_url('dashboard') ?>"><span class="glyphicon glyphicon-home cb-nav-icon" aria-hidden="true"></span>Beranda</a></li>
        <?php if ($current_user['role'] !== 'pegawai'): ?>
            <li class="<?= $new_project ? 'active' : '' ?>"><a href="<?= site_url('projects/edit') ?>"><span class="glyphicon glyphicon-plus-sign cb-nav-icon" aria-hidden="true"></span>Proyek baru</a></li>
            <li class="<?= $controller === 'reports' ? 'active' : '' ?>"><a href="<?= site_url('reports') ?>"><span class="glyphicon glyphicon-file cb-nav-icon" aria-hidden="true"></span>Laporan</a></li>
        <?php endif; ?>
    </ul>
    <?php if ($current_user['role'] !== 'pegawai'): ?>
        <div class="cm-nav-heading">DATA MASTER</div>
        <ul class="nav navbar-nav">
            <li class="<?= $controller === 'master' && $master_type === 'klien' ? 'active' : '' ?>"><a href="<?= site_url('master/index/klien') ?>"><span class="glyphicon glyphicon-briefcase cb-nav-icon" aria-hidden="true"></span>Klien</a></li>
            <li class="<?= $controller === 'master' && $master_type === 'kategori' ? 'active' : '' ?>"><a href="<?= site_url('master/index/kategori') ?>"><span class="glyphicon glyphicon-tags cb-nav-icon" aria-hidden="true"></span>Kategori beban</a></li>
            <li class="<?= $controller === 'users' ? 'active' : '' ?>"><a href="<?= site_url('users') ?>"><span class="glyphicon glyphicon-user cb-nav-icon" aria-hidden="true"></span>Pegawai</a></li>
        </ul>
    <?php endif; ?>
    <div class="cm-nav-heading">AKUN</div>
    <ul class="nav navbar-nav">
        <li class="<?= $controller === 'account' ? 'active' : '' ?>"><a href="<?= site_url('account/password') ?>"><span class="glyphicon glyphicon-lock cb-nav-icon" aria-hidden="true"></span>Ubah password</a></li>
    </ul>
    </div>
    </div>
</nav>
<main class="container content-container">
    <?php foreach (array('success' => 'success', 'error' => 'danger') as $key => $style): ?>
        <?php if ($message = $this->session->flashdata($key)): ?>
            <div class="alert alert-<?= $style ?>"><?= html_escape($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>
