<?php if ($sales === []): ?>
    <p class="muted">No sales recorded yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Sold By</th>
                <th class="num">Qty</th>
                <th class="num">Total</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($sales as $sale): ?>
            <tr>
                <td><?= esc($sale['id']) ?></td>
                <td><?= esc(date('M d, Y h:i A', strtotime($sale['created_at']))) ?></td>
                <td><?= esc($sale['product_name']) ?></td>
                <td><?= $sale['customer_name'] !== null ? esc($sale['customer_name']) : '<span class="muted">Walk-in</span>' ?></td>
                <td><?= esc($sale['staff_name']) ?></td>
                <td class="num"><?= esc($sale['quantity']) ?></td>
                <td class="num"><?= esc(peso($sale['total_price'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
