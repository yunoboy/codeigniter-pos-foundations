<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Record Sale<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>Record Sale</h1>

<?php if ($alert !== null): ?>
    <p class="alert alert-error" role="alert">Sale rejected. <?= esc($alert) ?></p>
<?php elseif ($errors !== []): ?>
    <p class="alert alert-error" role="alert">Please correct the highlighted fields.</p>
<?php endif; ?>

<?php if ($products === []): ?>
    <p class="alert alert-error">There are no products in stock. <a class="text-link" href="<?= site_url('products') ?>">Add or restock a product</a> first.</p>
<?php else: ?>
<form class="form-card" action="<?= site_url('sales') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="product_id">Product</label>
        <select id="product_id" name="product_id" required>
            <option value="">Choose a product</option>
            <?php foreach ($products as $product): ?>
                <option value="<?= esc($product['id']) ?>"
                        data-price="<?= esc($product['price']) ?>"
                        data-stock="<?= esc($product['stock_quantity']) ?>"
                        <?= (string) $sale['product_id'] === (string) $product['id'] ? 'selected' : '' ?>>
                    <?= esc($product['name']) ?> - <?= esc(peso($product['price'])) ?> (<?= esc($product['stock_quantity']) ?> in stock)
                </option>
            <?php endforeach; ?>
        </select>
        <?= field_error($errors, 'product_id') ?>
    </div>

    <div class="form-group">
        <label for="customer_id">Customer <span class="muted">(optional)</span></label>
        <select id="customer_id" name="customer_id">
            <option value="">Walk-in customer (none)</option>
            <?php foreach ($customers as $customer): ?>
                <option value="<?= esc($customer['id']) ?>" <?= (string) $sale['customer_id'] === (string) $customer['id'] ? 'selected' : '' ?>>
                    <?= esc($customer['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= field_error($errors, 'customer_id') ?>
    </div>

    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input id="quantity" name="quantity" type="number" min="1" step="1" required value="<?= esc($sale['quantity']) ?>">
        <?= field_error($errors, 'quantity') ?>
    </div>

    <p class="total-preview">Total: <strong id="total">-</strong></p>

    <div class="form-actions">
        <button type="submit">Record Sale</button>
        <a class="button button-secondary" href="<?= site_url('sales') ?>">Cancel</a>
    </div>
</form>

<script>
    // Shows the total before submitting. The server always calculates the real total.
    (function () {
        var product = document.getElementById('product_id');
        var quantity = document.getElementById('quantity');
        var total = document.getElementById('total');

        function update() {
            var option = product.options[product.selectedIndex];
            var price = parseFloat(option.dataset.price || '0');
            var qty = parseInt(quantity.value, 10) || 0;
            total.textContent = option.value ? '₱' + (price * qty).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : '-';
        }

        product.addEventListener('change', update);
        quantity.addEventListener('input', update);
        update();
    })();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
