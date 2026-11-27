<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<?php if ($errors !== []): ?>
    <p class="alert alert-error" role="alert">Please correct the highlighted fields.</p>
<?php endif; ?>

<form class="form-card" action="<?= esc($action) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="form-row">
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="50" autocomplete="off" required value="<?= esc($user['username']) ?>">
            <?= field_error($errors, 'username') ?>
        </div>

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= esc($user['full_name']) ?>">
            <?= field_error($errors, 'full_name') ?>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="password">Password<?= $isNew ? '' : ' <span class="muted">(leave blank to keep the current one)</span>' ?></label>
            <input id="password" name="password" type="password" autocomplete="new-password" <?= $isNew ? 'required' : '' ?>>
            <?= field_error($errors, 'password') ?>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirm Password</label>
            <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" <?= $isNew ? 'required' : '' ?>>
            <?= field_error($errors, 'password_confirm') ?>
        </div>
    </div>
    <p class="help-text">At least 8 characters. Passwords are saved as a secure hash, never as plain text.</p>

    <div class="form-group">
        <label for="avatar">Profile Picture</label>
        <img class="avatar-preview" src="<?= upload_url('avatars', $user['avatar'] ?? null) ?>" alt="Current avatar">
        <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png">
        <p class="help-text">Optional. JPG or PNG only, maximum 2 MB. The image is cropped and resized to 300 x 300 pixels.</p>
        <?= field_error($errors, 'avatar') ?>
    </div>

    <div class="form-actions">
        <button type="submit"><?= esc($submitLabel) ?></button>
        <a class="button button-secondary" href="<?= site_url('users') ?>">Cancel</a>
    </div>
</form>
<?= $this->endSection() ?>
