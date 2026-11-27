<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Sales History<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h1>Sales History</h1>
    <a class="button" href="<?= site_url('sales/new') ?>">+ Record Sale</a>
</div>

<p class="muted"><?= count($sales) ?> sale(s), total <?= esc(peso($revenue)) ?></p>

<?= view('sales/_table', ['sales' => $sales]) ?>
<?= $this->endSection() ?>
