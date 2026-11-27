<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h1>Dashboard</h1>
    <a class="button" href="<?= site_url('sales/new') ?>">+ Record Sale</a>
</div>

<div class="stats">
    <div class="stat"><span><?= esc($productCount) ?></span>Products</div>
    <div class="stat"><span><?= esc($customerCount) ?></span>Customers</div>
    <div class="stat"><span><?= esc($staffCount) ?></span>Staff</div>
    <div class="stat"><span><?= esc(peso($todayRevenue)) ?></span>Sales today</div>
</div>

<h2>Low Stock (<?= \App\Models\ProductModel::LOW_STOCK ?> or less)</h2>
<?php if ($lowStock === []): ?>
    <p class="muted">All products have enough stock.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Product</th><th>Stock</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($lowStock as $product): ?>
            <tr>
                <td><?= esc($product['name']) ?></td>
                <td><span class="badge <?= (int) $product['stock_quantity'] === 0 ? 'badge-red' : 'badge-amber' ?>"><?= esc($product['stock_quantity']) ?></span></td>
                <td><a class="text-link" href="<?= site_url('products/' . $product['id'] . '/edit') ?>">Restock</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<h2>Recent Sales</h2>
<?= view('sales/_table', ['sales' => $recentSales]) ?>
<p><a class="text-link" href="<?= site_url('sales') ?>">See full sales history &rarr;</a></p>
<?= $this->endSection() ?>
