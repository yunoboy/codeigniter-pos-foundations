<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<?php if ($errors !== []): ?>
    <p class="alert alert-error" role="alert">Please correct the highlighted fields.</p>
<?php endif; ?>

<form class="form-card" action="<?= esc($action) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="name">Product Name</label>
        <input id="name" name="name" type="text" maxlength="100" required value="<?= esc($product['name']) ?>">
        <?= field_error($errors, 'name') ?>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="price">Price (₱)</label>
            <input id="price" name="price" type="number" min="0" step="0.01" required value="<?= esc($product['price']) ?>">
            <?= field_error($errors, 'price') ?>
        </div>

        <div class="form-group">
            <label for="stock_quantity">Stock Quantity</label>
            <input id="stock_quantity" name="stock_quantity" type="number" min="0" step="1" required value="<?= esc($product['stock_quantity']) ?>">
            <?= field_error($errors, 'stock_quantity') ?>
        </div>
    </div>

    <div class="form-group">
        <label for="image">Product Image</label>
        <img class="image-preview" src="<?= upload_url('products', $product['image'] ?? null) ?>" alt="Current product image">
        <input id="image" name="image" type="file" accept="image/jpeg,image/png">
        <p class="help-text">Optional. JPG or PNG only, maximum 2 MB. The image is cropped and resized to 400 x 400 pixels.</p>
        <?= field_error($errors, 'image') ?>
    </div>

    <div class="form-actions">
        <button type="submit"><?= esc($submitLabel) ?></button>
        <a class="button button-secondary" href="<?= site_url('products') ?>">Cancel</a>
    </div>
</form>
<?= $this->endSection() ?>
