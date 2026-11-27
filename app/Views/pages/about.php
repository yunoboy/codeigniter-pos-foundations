<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>About<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="card">
    <p class="eyebrow">About this application</p>
    <h1>About Our POS System</h1>
    <p>This Point-of-Sale system was built with CodeIgniter 4 for the IT0049 Midterm Project by Yuan Evangelista.</p>
    <p>It brings together routing, the MVC structure, a MySQL database, validated forms, image uploads,
       login with hashed passwords, and a sales workflow that keeps the stock count correct.</p>
</section>
<?= $this->endSection() ?>
