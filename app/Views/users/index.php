<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Staff<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h1>Staff Accounts</h1>
    <a class="button" href="<?= site_url('users/new') ?>">+ Add Staff Member</a>
</div>

<table>
    <thead>
        <tr><th>Avatar</th><th>Username</th><th>Full Name</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><img class="avatar" src="<?= upload_url('avatars', $user['avatar']) ?>" alt="Avatar of <?= esc($user['full_name']) ?>"></td>
            <td><?= esc($user['username']) ?></td>
            <td><?= esc($user['full_name']) ?></td>
            <td><?= esc(date('M d, Y', strtotime($user['created_at']))) ?></td>
            <td>
                <div class="actions">
                    <a class="button small" href="<?= site_url('users/' . $user['id'] . '/edit') ?>">Edit</a>
                    <?php if ((int) $user['id'] !== current_user()['id']): ?>
                        <form action="<?= site_url('users/' . $user['id'] . '/delete') ?>" method="post"
                              onsubmit="return confirm('Delete the account of <?= esc($user['full_name'], 'js') ?>?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="small button-danger">Delete</button>
                        </form>
                    <?php else: ?>
                        <span class="muted">(you)</span>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
