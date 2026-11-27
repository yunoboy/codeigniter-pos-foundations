<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Home<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="card hero">
    <p class="eyebrow">CodeIgniter 4 Point-of-Sale</p>
    <h1>Welcome to Our POS System</h1>
    <p>Manage products, customers and staff, record sales, and see the full sales history.
       Stock goes down automatically every time a sale is recorded.</p>
    <?php if (current_user() === null): ?>
        <p><a class="button" href="<?= site_url('login') ?>">Staff Log In</a></p>
    <?php else: ?>
        <p><a class="button" href="<?= site_url('sales/new') ?>">Record a Sale</a></p>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
