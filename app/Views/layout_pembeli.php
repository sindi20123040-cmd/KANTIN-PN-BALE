<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Digital - PN Bale Bandung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy: #002d5a; --gold: #d4af37; }
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; display: flex; flex-direction: column; min-height: 100vh; }
        .navbar-custom { background: var(--navy); padding: 12px 0; }
        .nav-link-custom { color: white; opacity: 0.9; transition: 0.3s; text-decoration: none; }
        .nav-link-custom:hover { opacity: 1; color: var(--gold); }
        .main-content { flex: 1; }
        footer { background: white; border-top: 1px solid #dee2e6; padding: 20px 0; margin-top: 40px; }
        .university-brand { color: var(--navy); font-weight: 700; text-decoration: none; }
        
        /* Brand Styling */
        .navbar-brand-custom { font-weight: 700; color: white !important; font-size: 1.2rem; }
        .text-gold { color: var(--gold); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="<?= base_url('katalog') ?>">
            <i class="fas fa-utensils me-2 text-gold"></i> PN BB <span class="text-gold">FOOD</span>
        </a>

        <div class="ms-auto d-flex align-items-center">
            <a href="<?= base_url('katalog') ?>" class="nav-link-custom me-4 d-none d-md-block small">
                <i class="fas fa-search me-1"></i> Jelajah Stand
            </a>

            <a href="<?= base_url('katalog/keranjang') ?>" class="nav-link-custom position-relative me-3">
                <i class="fas fa-shopping-basket fa-lg"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">!</span>
            </a>

            <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3 ms-2 shadow-sm" onclick="return confirm('Yakin ingin keluar?')">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container main-content mt-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <?= $this->renderSection('content') ?>
</div>

<footer>
    <div class="container text-center">
        <div class="small text-muted mb-1">&copy; <?= date('Y') ?> Kantin Digital PN Bale Bandung</div>
        <div class="small">Handcrafted with <i class="fas fa-heart text-danger"></i> by <a href="#" class="university-brand">Digitech University</a></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>