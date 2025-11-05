<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Products</h2>
    <?php if (session()->get('isLoggedIn')): ?>
        <a href="<?= site_url('products/create') ?>" class="btn btn-primary">Create Product</a>
    <?php endif; ?>
</div>

<?php if (session()->getFlashdata('message')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('message')) ?>
    </div>
<?php endif; ?>

<?php if (empty($products)): ?>
    <div class="card p-4">
        <p class="mb-0 text-muted">No products yet. Click "Create Product" to add one.</p>
    </div>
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
                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a href="<?= site_url('products/' . $p['id']) ?>" class="btn btn-sm btn-primary">View</a>
                            <?php if (session()->get('isLoggedIn')): ?>
                                <a href="<?= site_url('products/' . $p['id']) ?>" class="btn btn-sm btn-success">Buy</a>
                                <a href="<?= site_url('products/' . $p['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="<?= site_url('products/' . $p['id']) ?>" method="post" onsubmit="return confirm('Delete this product?')" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE" />
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>