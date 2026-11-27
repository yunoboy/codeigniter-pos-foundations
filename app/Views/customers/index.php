<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Customers<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h1>Customers</h1>
    <a class="button" href="<?= site_url('customers/new') ?>">+ Add Customer</a>
</div>

<?php if ($customers === []): ?>
    <p class="muted">No customers yet.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>Full Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($customers as $customer): ?>
        <tr>
            <td><?= esc($customer['full_name']) ?></td>
            <td><?= esc($customer['email']) ?></td>
            <td><?= esc($customer['phone'] ?? '') ?></td>
            <td>
                <div class="actions">
                    <a class="button small" href="<?= site_url('customers/' . $customer['id'] . '/edit') ?>">Edit</a>
                    <form action="<?= site_url('customers/' . $customer['id'] . '/delete') ?>" method="post"
                          onsubmit="return confirm('Delete <?= esc($customer['full_name'], 'js') ?>?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="small button-danger">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?= $this->endSection() ?>
