<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<?php if ($errors !== []): ?>
    <p class="alert alert-error" role="alert">Please correct the highlighted fields.</p>
<?php endif; ?>

<form class="form-card" action="<?= esc($action) ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="full_name">Full Name</label>
        <input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= esc($customer['full_name']) ?>">
        <?= field_error($errors, 'full_name') ?>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="100" required value="<?= esc($customer['email']) ?>">
        <?= field_error($errors, 'email') ?>
    </div>

    <div class="form-group">
        <label for="phone">Phone <span class="muted">(optional)</span></label>
        <input id="phone" name="phone" type="text" maxlength="20" value="<?= esc($customer['phone'] ?? '') ?>">
        <?= field_error($errors, 'phone') ?>
    </div>

    <div class="form-actions">
        <button type="submit"><?= esc($submitLabel) ?></button>
        <a class="button button-secondary" href="<?= site_url('customers') ?>">Cancel</a>
    </div>
</form>
<?= $this->endSection() ?>
