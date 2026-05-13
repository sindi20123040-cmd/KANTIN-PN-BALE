<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjual | Kantin Digital PN BB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --navy: #002d5a; --gold: #d4af37; --soft: #f8f9fa; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--soft); overflow-x: hidden; }
        
        .sidebar-pj {
            width: 260px; height: 100vh; position: fixed;
            background: var(--navy); color: white; padding: 25px 20px;
            z-index: 1000;
        }
        .nav-link-pj {
            color: rgba(255,255,255,0.7); padding: 12px 18px;
            border-radius: 12px; margin-bottom: 8px; display: flex; align-items: center;
            text-decoration: none; transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .nav-link-pj i { width: 25px; font-size: 1.1rem; }
        .nav-link-pj:hover, .nav-link-pj.active {
            background: rgba(255,255,255,0.1); color: var(--gold);
        }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        
        @media (max-width: 992px) {
            .sidebar-pj { transform: translateX(-100%); transition: 0.3s; }
            .sidebar-pj.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar-pj shadow">
    <div class="text-center mb-5">
        <div class="bg-white d-inline-block p-3 rounded-4 shadow-sm mb-3">
            <i class="fas fa-store text-navy fa-2x"></i>
        </div>
        <h6 class="fw-bold mb-0 text-white">Panel Penjual</h6>
        <small class="text-white-50">Kantin PN Bale Bandung</small>
    </div>

    <nav>
        <a href="<?= base_url('penjual') ?>" class="nav-link-pj <?= (url_is('penjual') || url_is('penjual/dashboard')) ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Beranda
        </a>

        <a href="<?= base_url('penjual/kasir') ?>" class="nav-link-pj <?= (url_is('penjual/kasir*')) ? 'active' : '' ?>">
             <i class="fas fa-cash-register"></i> Kasir 
        </a>

        <a href="<?= base_url('penjual/menu') ?>" class="nav-link-pj <?= (url_is('penjual/menu*')) ? 'active' : '' ?>">
            <i class="fas fa-utensils"></i> Menu Saya
        </a>

        <a href="<?= base_url('penjual/pesanan') ?>" class="nav-link-pj <?= (url_is('penjual/pesanan*')) ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i> Pesanan Baru
        </a>

        <a href="<?= base_url('penjual/riwayat') ?>" class="nav-link-pj <?= (url_is('penjual/riwayat*')) ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Riwayat
        </a>

        <a href="<?= base_url('penjual/profil') ?>" class="nav-link-pj <?= (url_is('penjual/profil*')) ? 'active' : '' ?>">
            <i class="fas fa-user-circle"></i> Profil Stand
        </a>
        
        <div style="margin-top: 50px;">
            <hr class="opacity-25 text-white">
            <a href="<?= base_url('logout') ?>" class="nav-link-pj text-danger">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h4 class="fw-bold text-navy mb-1">Halo, <?= session()->get('username') ?>!</h4>
            <p class="text-muted small mb-0">Kelola operasional kantin Anda hari ini.</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-success rounded-pill px-3 py-2 fw-semibold">Toko Buka</span>
        </div>
    </div>

    <?= $this->renderSection('content_penjual') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>