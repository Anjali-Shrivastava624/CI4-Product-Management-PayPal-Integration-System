<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? esc($title) : 'App' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <style>
        body { background: #f5f7fb; color: #0f172a; }
        .navbar { background: #ffffff !important; border-bottom: 1px solid #e5e7eb; }
        .brand { color: #111827; font-weight: 700; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; }
        .form-label { color: #0f172a; font-weight: 600; }
        .form-control, .form-select, textarea { background: #ffffff; color: #111827; border-color: #cbd5e1; }
        .form-control::placeholder { color: #94a3b8; }
        .form-control:focus { background: #ffffff; color: #0f172a; border-color: #3b82f6; box-shadow: 0 0 0 .25rem rgba(59,130,246,.25); }
        a { color: #2563eb; }
        a:hover { color: #1d4ed8; }
        .btn-primary { background: #3b82f6; border-color: #3b82f6; }
        .btn-primary:hover { background: #2563eb; border-color: #2563eb; }
        .text-muted { color: #6b7280 !important; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand brand" href="<?= site_url('/') ?>">CI4 App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbars" aria-controls="navbars" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbars">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/products') ?>">Products</a></li>
                <?php if (session()->get('isLoggedIn')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/auth/logout') ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/auth/login') ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/auth/register') ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    </nav>

<main class="py-5">
    <div class="container">
        <div class="mb-3">
            <button type="button" class="btn btn-sm btn-outline-secondary"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none">← Back</a></button>
        </div>
        <?= $this->renderSection('content') ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
        positionClass: 'toast-top-right',
        timeOut: 3000,
        progressBar: true,
    };
    <?php if (session()->getFlashdata('success')): ?>
    toastr.success("<?= esc(session()->getFlashdata('success')) ?>");
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    toastr.error("<?= esc(session()->getFlashdata('error')) ?>");
    <?php endif; ?>
</script>
</body>
</html>

