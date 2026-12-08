<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TIKETIN – Platform Pemesanan Tiket Online') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-tiketin sticky-top py-3">
    <div class="container">
        <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <span class="badge bg-primary p-2 rounded-3"><i class="bi bi-ticket-perforated-fill"></i></span>
            TIKETIN
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto gap-lg-2 fw-medium">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/events') ?>">Event</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/cara-beli') ?>">Cara Beli</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php $role = session()->get('user_role'); ?>
                    <?php if (in_array($role, ['super_admin', 'organizer'], true)): ?>
                        <a href="<?= base_url('/admin/dashboard') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    <?php elseif ($role === 'officer'): ?>
                        <a href="<?= base_url('/officer/checkin') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-qr-code-scan me-1"></i> Validasi QR
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/customer/tickets') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-ticket-detailed me-1"></i> Tiket Saya
                        </a>
                    <?php endif; ?>

                    <div class="dropdown">
                        <button class="btn btn-tiketin btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <?= esc(session()->get('user_name')) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="<?= base_url('/customer/dashboard') ?>"><i class="bi bi-house me-2"></i>Dashboard Customer</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/customer/bookings') ?>"><i class="bi bi-receipt me-2"></i>Riwayat Pemesanan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/customer/tickets') ?>"><i class="bi bi-qr-code me-2"></i>Tiket Saya</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('/customer/profile') ?>"><i class="bi bi-person-gear me-2"></i>Profil Akun</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= base_url('/logout') ?>" method="post" class="px-3">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('/login') ?>" class="btn btn-outline-primary px-3">Masuk</a>
                    <a href="<?= base_url('/register') ?>" class="btn btn-tiketin px-3">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <ul class="mb-0">
                    <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-6">
                <div class="fw-bold fs-5"><i class="bi bi-ticket-perforated-fill text-warning me-2"></i>TIKETIN</div>
                <small class="text-secondary">Platform Pemesanan & Manajemen Tiket Online Berbasis CodeIgniter 4 & MySQL.</small>
            </div>
            <div class="col-md-6 text-md-end">
                <small class="text-secondary">&copy; <?= date('Y') ?> TIKETIN Indonesia. Semua hak dilindungi.</small>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
