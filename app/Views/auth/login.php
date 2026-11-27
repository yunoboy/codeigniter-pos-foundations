<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Log In<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>Staff Log In</h1>

<?php if (! empty($errors['login'])): ?>
    <p class="alert alert-error" role="alert"><?= esc($errors['login']) ?></p>
<?php endif; ?>

<form class="form-card narrow" action="<?= site_url('login') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username" required value="<?= esc($username) ?>">
        <?= field_error($errors, 'username') ?>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <?= field_error($errors, 'password') ?>
    </div>

    <button type="submit">Log In</button>
</form>
<?= $this->endSection() ?>
