<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">Dashboard</h2>
                    <p class="text-muted mb-0">Welcome <?= esc($user_name) ?> 👋</p>
                </div>
                <div>
                    <a class="btn btn-primary" href="<?= site_url('/products') ?>">Manage Products</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <ul class="nav nav-tabs" id="dashTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="overview" aria-selected="true">Overview</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab" aria-controls="products" aria-selected="false">Products</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab" aria-controls="orders" aria-selected="false">Orders</button>
            </li>
        </ul>
        <div class="tab-content card p-4" id="dashTabsContent">
            <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab" tabindex="0">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="card p-3">
                            <div class="text-muted">Total Products</div>
                            <div class="display-6"><?= (int)($kpis['totalProducts'] ?? (isset($products) ? count($products) : 0)) ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card p-3">
                            <div class="text-muted">Total Orders</div>
                            <div class="display-6"><?= (int)($kpis['totalOrders'] ?? 0) ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card p-3">
                            <div class="text-muted">Revenue (USD)</div>
                            <div class="display-6">$<?= number_format((float)($kpis['totalRevenue'] ?? 0), 2) ?></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card p-3">
                            <div class="text-muted mb-2">Quick Links</div>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('products/create') ?>">Create Product</a>
                                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('products') ?>">All Products</a>
                                <a class="btn btn-sm btn-outline-success" href="<?= site_url('orders') ?>">🛍️ My Purchases</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="products" role="tabpanel" aria-labelledby="products-tab" tabindex="0">
                <?php if (empty($products)): ?>
                    <p class="text-muted mb-0">No products yet. <a href="<?= site_url('products/create') ?>">Create one</a>.</p>
                <?php else: ?>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                        <?php foreach ($products as $p): ?>
                            <div class="col">
                                <div class="card h-100">
                                    <?php if (!empty($p['image'])): ?>
                                        <img src="<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>">
                                    <?php endif; ?>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title mb-1"><?= esc($p['name']) ?></h5>
                                        <div class="mb-2 text-muted">$<?= number_format((float)$p['price'], 2) ?></div>
                                        <div class="mt-auto d-flex gap-2">
                                            <a class="btn btn-sm btn-primary" href="<?= site_url('products/' . $p['id']) ?>">View</a>
                                            <a class="btn btn-sm btn-success" href="<?= site_url('products/' . $p['id']) ?>">🛒 Buy</a>
                                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('products/' . $p['id'] . '/edit') ?>">Edit</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab" tabindex="0">
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted mb-0">No orders yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>PayPal Order</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $o): ?>
                                    <tr>
                                        <td><?= (int)$o['id'] ?></td>
                                        <td><?= esc($o['paypal_order_id']) ?></td>
                                        <td><span class="badge bg-<?= ($o['status'] === 'completed') ? 'success' : 'secondary' ?>"><?= esc($o['status']) ?></span></td>
                                        <td>$<?= number_format((float)$o['amount'], 2) ?></td>
                                        <td><?= esc($o['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>




