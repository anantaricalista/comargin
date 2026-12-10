<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Co-Sentra</title>
    <link rel="icon" href="<?= base_url('assets/img/favicon-32.png') ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/cosentra.css') ?>">
</head>
<body class="cm-login-page">
<main class="cm-login">
    <div class="cm-login-brand">
        <span class="cm-login-mark"><img src="<?= base_url('assets/img/cobalance-logo.png') ?>" alt=""></span>
        <span>Co-Sentra<small>Monitoring proyek</small></span>
    </div>
    <h1>Selamat datang</h1>
    <p class="cm-login-intro">Masuk untuk memantau proyek dan aktivitas Anda.</p>
    <?php if ($message = $this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= html_escape($message) ?></div>
    <?php endif; ?>
    <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
    <?= form_open('auth') ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" name="username" class="form-control" value="<?= html_escape(set_value('username')) ?>" maxlength="100" required autocomplete="username">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" maxlength="255" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    <?= form_close() ?>
</main>
</body>
</html>
