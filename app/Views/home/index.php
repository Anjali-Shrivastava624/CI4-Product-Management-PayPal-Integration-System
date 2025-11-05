<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-5">
    <div class="col-12 col-lg-7 mb-4 mb-lg-0">
        <h1 class="display-5 fw-bold mb-3">🏪 MyStore - Welcome</h1>
        <p class="lead text-muted">Browse our amazing products and shop with confidence using secure PayPal payments.</p>
        <div class="mt-4 d-flex gap-2">
            <?php if (! session()->get('isLoggedIn')): ?>
                <a class="btn btn-success btn-lg" href="<?= site_url('/auth/register') ?>">Register</a>
                <a class="btn btn-primary btn-lg" href="<?= site_url('/auth/login') ?>">Login</a>
            <?php else: ?>
                <a class="btn btn-primary btn-lg" href="<?= site_url('/dashboard') ?>">Go to Dashboard</a>
                <a class="btn btn-outline-primary btn-lg" href="<?= site_url('/products') ?>">View All Products</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="card p-4">
            <h5 class="mb-3">Quick Links</h5>
            <ul class="list-unstyled mb-0">
                <?php if (! session()->get('isLoggedIn')): ?>
                    <li class="mb-2"><a href="<?= site_url('/auth/register') ?>" class="text-decoration-none">📝 Create an account</a></li>
                    <li class="mb-2"><a href="<?= site_url('/auth/login') ?>" class="text-decoration-none">🔐 Sign in</a></li>
                <?php endif; ?>
                <li class="mb-2"><a href="<?= site_url('/products') ?>" class="text-decoration-none">🛒 Browse Products</a></li>
                <?php if (session()->get('isLoggedIn')): ?>
                    <li class="mb-2"><a href="<?= site_url('/dashboard') ?>" class="text-decoration-none">🏠 Dashboard</a></li>
                    <li class="mb-2"><a href="<?= site_url('/orders') ?>" class="text-decoration-none">🛍️ My Purchases</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php if (!empty($products)): ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">🧾 Featured Products</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($products as $p): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($p['image'])): ?>
                            <img src="<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">No Image</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= esc($p['name']) ?></h5>
                            <p class="text-muted mb-2">$<?= number_format((float)$p['price'], 2) ?></p>
                            <div class="mt-auto d-flex gap-2">
                                <a href="<?= site_url('products/' . $p['id']) ?>" class="btn btn-sm btn-primary flex-fill">View</a>
                                <?php if (session()->get('isLoggedIn')): ?>
                                    <a href="<?= site_url('products/' . $p['id']) ?>" class="btn btn-sm btn-success flex-fill">🛒 Buy</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card p-4">
    <p class="mb-0 text-muted">No products available yet. Check back soon!</p>
</div>
<?php endif; ?>

<?php if (! session()->get('isLoggedIn')): ?>
<div class="alert alert-info mt-4">
    <strong>👋 Guest users can browse products, but cannot buy until logged in.</strong>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
