<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm text-center p-5">
            <div class="mb-4">
                <div class="display-1 text-warning">❌</div>
            </div>
            <h2 class="mb-3">Payment Cancelled</h2>
            <p class="lead mb-4">You cancelled the transaction. No charges were made.</p>

            <div class="d-flex gap-2 justify-content-center">
                <a href="<?= site_url('dashboard') ?>" class="btn btn-primary btn-lg">Back to Dashboard</a>
                <a href="<?= site_url('products') ?>" class="btn btn-outline-primary btn-lg">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>





