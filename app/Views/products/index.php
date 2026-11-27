<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Products<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <h1><?= $showArchived ? 'Archived Products' : 'Products' ?></h1>
    <div class="form-actions">
        <?php if ($showArchived): ?>
            <a class="button button-secondary" href="<?= site_url('products') ?>">Back to Products</a>
        <?php else: ?>
            <a class="button button-secondary" href="<?= site_url('products?archived=1') ?>">Archived</a>
            <a class="button" href="<?= site_url('products/new') ?>">+ Add Product</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($products === []): ?>
    <p class="muted"><?= $showArchived ? 'No archived products.' : 'No products yet.' ?></p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th class="num">Price</th>
            <th class="num">Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $product): ?>
        <tr>
            <td><img class="thumb" src="<?= upload_url('products', $product['image']) ?>" alt="<?= esc($product['name']) ?>"></td>
            <td><?= esc($product['name']) ?></td>
            <td class="num"><?= esc(peso($product['price'])) ?></td>
            <td class="num">
                <?php $stock = (int) $product['stock_quantity']; ?>
                <?php if ($stock === 0): ?>
                    <span class="badge badge-red">Out of stock</span>
                <?php elseif ($stock <= \App\Models\ProductModel::LOW_STOCK): ?>
                    <span class="badge badge-amber"><?= $stock ?> (low)</span>
                <?php else: ?>
                    <?= $stock ?>
                <?php endif; ?>
            </td>
            <td>
                <div class="actions">
                    <?php if ($showArchived): ?>
                        <form action="<?= site_url('products/' . $product['id'] . '/restore') ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="small">Restore</button>
                        </form>
                    <?php else: ?>
                        <a class="button small" href="<?= site_url('products/' . $product['id'] . '/edit') ?>">Edit</a>
                        <form action="<?= site_url('products/' . $product['id'] . '/delete') ?>" method="post"
                              onsubmit="return confirm('Delete <?= esc($product['name'], 'js') ?>? Products that were already sold are archived instead.');">
                            <?= csrf_field() ?>
                            <button type="submit" class="small button-danger">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?= $this->endSection() ?>
