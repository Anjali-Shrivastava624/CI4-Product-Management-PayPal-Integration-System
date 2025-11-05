<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">🛍️ My Purchases</h2>
    <a href="<?= site_url('products') ?>" class="btn btn-primary">Continue Shopping</a>
</div>

<?php if (empty($orders)): ?>
    <div class="card p-5 text-center">
        <div class="mb-3">
            <div class="display-4">🛒</div>
        </div>
        <h4 class="mb-3">No purchases yet</h4>
        <p class="text-muted mb-4">Start shopping to see your orders here!</p>
        <a href="<?= site_url('products') ?>" class="btn btn-primary">Browse Products</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $index => $item): ?>
                    <?php $order = $item['order']; $product = $item['product']; ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?php if ($product): ?>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($product['image'])): ?>
                                        <img src="<?= esc($product['image']) ?>" alt="<?= esc($product['name']) ?>" class="me-2" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= esc($product['name']) ?></strong>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">Product not found</span>
                            <?php endif; ?>
                        </td>
                        <td>$<?= number_format((float)$order['amount'], 2) ?></td>
                        <td>
                            <?php
                            $statusClass = 'secondary';
                            if ($order['status'] === 'completed') $statusClass = 'success';
                            elseif ($order['status'] === 'created') $statusClass = 'warning';
                            elseif ($order['status'] === 'failed') $statusClass = 'danger';
                            ?>
                            <span class="badge bg-<?= $statusClass ?>"><?= esc(ucfirst($order['status'])) ?></span>
                        </td>
                        <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <?php if ($order['paypal_capture_id']): ?>
                                <a href="#" class="btn btn-sm btn-outline-primary" onclick="alert('Invoice ID: <?= esc($order['paypal_capture_id']) ?>'); return false;">Invoice</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

