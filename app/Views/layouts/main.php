<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('css/style.css?v=6') ?>">
    <title><?= esc($this->renderSection('title') ?: 'POS System') ?> - POS System</title>
</head>
<body>
    <nav aria-label="Main navigation">
        <a class="brand" href="<?= site_url() ?>">POS System</a>
        <?php if ($user !== null): ?>
            <a href="<?= site_url('dashboard') ?>">Dashboard</a>
            <a href="<?= site_url('sales/new') ?>">Record Sale</a>
            <a href="<?= site_url('sales') ?>">Sales History</a>
            <a href="<?= site_url('products') ?>">Products</a>
            <a href="<?= site_url('customers') ?>">Customers</a>
            <a href="<?= site_url('users') ?>">Staff</a>
            <span class="nav-user">
                <?= esc($user['full_name']) ?>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="link-button">Log Out</button>
                </form>
            </span>
        <?php else: ?>
            <a href="<?= site_url() ?>">Home</a>
            <a href="<?= site_url('about') ?>">About</a>
            <a href="<?= site_url('login') ?>">Log In</a>
        <?php endif; ?>
    </nav>

    <main>
        <?php if (session()->getFlashdata('success')): ?>
            <p class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></p>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <p class="alert alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
