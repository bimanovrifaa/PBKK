<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Management Portal – TIKETIN') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$role = (string) session()->get('user_role');
$uri  = uri_string();
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-lg-2 col-md-3 admin-sidebar p-3 d-flex flex-column">
            <a href="<?= base_url('/') ?>" class="text-white text-decoration-none fw-bold fs-4 mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-ticket-perforated-fill text-warning"></i> TIKETIN
            </a>
            <div class="mb-3 px-2 py-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                <div class="small text-warning fw-semibold text-uppercase"><?= esc(str_replace('_', ' ', $role)) ?></div>
                <div class="small text-white text-truncate"><?= esc(session()->get('user_name')) ?></div>
            </div>

            <nav class="nav flex-column flex-grow-1">
                <?php if (in_array($role, ['super_admin', 'organizer'], true)): ?>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/dashboard') ? 'active' : '' ?>" href="<?= base_url('/admin/dashboard') ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/events') ? 'active' : '' ?>" href="<?= base_url('/admin/events') ?>">
                        <i class="bi bi-calendar-event me-2"></i> Kelola Acara
                    </a>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/bookings') ? 'active' : '' ?>" href="<?= base_url('/admin/bookings') ?>">
                        <i class="bi bi-receipt me-2"></i> Pemesanan
                    </a>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/payments') ? 'active' : '' ?>" href="<?= base_url('/admin/payments') ?>">
                        <i class="bi bi-credit-card me-2"></i> Pembayaran
                    </a>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/tickets') ? 'active' : '' ?>" href="<?= base_url('/admin/tickets') ?>">
                        <i class="bi bi-ticket-detailed me-2"></i> E-Tickets
                    </a>
                <?php endif; ?>

                <a class="nav-link <?= str_contains($uri, 'checkin') ? 'active' : '' ?>" href="<?= base_url('/officer/checkin') ?>">
                    <i class="bi bi-qr-code-scan me-2"></i> Validasi QR
                </a>

                <?php if (in_array($role, ['super_admin', 'organizer'], true)): ?>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/reports') ? 'active' : '' ?>" href="<?= base_url('/admin/reports') ?>">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan
                    </a>
                <?php endif; ?>

                <?php if ($role === 'super_admin'): ?>
                    <hr class="border-light opacity-25 my-2">
                    <div class="small text-uppercase text-light opacity-50 px-2 mb-1">Super Admin</div>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/users') ? 'active' : '' ?>" href="<?= base_url('/admin/users') ?>">
                        <i class="bi bi-people me-2"></i> Data Pengguna
                    </a>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/categories') ? 'active' : '' ?>" href="<?= base_url('/admin/categories') ?>">
                        <i class="bi bi-tags me-2"></i> Kategori Acara
                    </a>
                    <a class="nav-link <?= str_starts_with($uri, 'admin/settings') ? 'active' : '' ?>" href="<?= base_url('/admin/settings') ?>">
                        <i class="bi bi-gear me-2"></i> Pengaturan & Log
                    </a>
                <?php endif; ?>
            </nav>

            <div class="mt-4 pt-3 border-top border-light border-opacity-25">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm w-100 mb-2">
                    <i class="bi bi-globe me-1"></i> Lihat Portal Publik
                </a>
                <form action="<?= base_url('/logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="col-lg-10 col-md-9 p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
