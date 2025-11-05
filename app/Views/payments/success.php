<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm text-center p-5">
            <div class="mb-4">
                <div class="display-1 text-success">✅</div>
            </div>
            <h2 class="mb-3">Payment Successful!</h2>
            <p class="lead mb-4">Thank you for your purchase, <?= esc(session()->get('user_name')) ?>!</p>

            <?php if ($order && $product): ?>
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Order Details</h5>
                        <p class="mb-2"><strong>Product:</strong> <?= esc($product['name']) ?></p>
                        <p class="mb-2"><strong>Amount:</strong> $<?= number_format((float)$order['amount'], 2) ?> <?= esc($order['currency']) ?></p>
                        <p class="mb-0"><strong>Order ID:</strong> <?= esc($order['paypal_order_id']) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="d-flex gap-2 justify-content-center">
                <a href="<?= site_url('dashboard') ?>" class="btn btn-primary btn-lg">Go to Dashboard</a>
                <a href="<?= site_url('orders') ?>" class="btn btn-outline-primary btn-lg">View My Purchases</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>





