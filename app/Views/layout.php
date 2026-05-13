<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Digital | PN Bale Bandung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --navy: #002d5a; 
            --gold: #d4af37; 
            --light-navy: #003d7a;
            --soft-bg: #f4f7fa;
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--soft-bg); 
            overflow-x: hidden; 
        }
        
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; 
            background: linear-gradient(180deg, var(--navy) 0%, var(--light-navy) 100%);
            color: white; transition: all 0.3s; z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        
        .sidebar-header { 
            padding: 30px 25px; 
            text-align: center; 
            background: rgba(0,0,0,0.1);
        }
        
        .nav-link { 
            color: rgba(255,255,255,0.6); padding: 12px 20px; margin: 8px 15px;
            border-radius: 12px; transition: 0.3s; font-weight: 500; 
            display: flex; align-items: center;
        }
        
        .nav-link i { font-size: 1.1rem; width: 25px; }
        
        .nav-link:hover { 
            color: white; background: rgba(255,255,255,0.1); 
            transform: translateX(5px); 
        }
        
        .nav-link.active { 
            background: var(--gold); 
            color: var(--navy) !important; 
            font-weight: 700; 
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4); 
        }

        .main-content { margin-left: 260px; padding: 30px; min-height: 100vh; }
        
        .top-bar { 
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);
            padding: 15px 30px; border-radius: 20px; 
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.5); 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .stat-card {
            border: none; border-radius: 24px; padding: 25px; color: white;
            position: relative; overflow: hidden; transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        
        .stat-card:hover { transform: translateY(-5px); }
        
        .stat-card i {
            position: absolute; right: -10px; bottom: -10px;
            font-size: 5rem; opacity: 0.15;
        }

        .btn-navy { background-color: var(--navy); color: white; border-radius: 12px; }
        .btn-navy:hover { background-color: var(--light-navy); color: white; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="sidebar-header">
        <i class="fas fa-gavel fa-3x mb-3" style="color: var(--gold);"></i>
        <h6 class="mb-0 fw-bold">PN BALE BANDUNG</h6>
        <div style="height: 2px; width: 40px; background: var(--gold); margin: 8px auto;"></div>
        <small style="color: var(--gold); letter-spacing: 2px; font-size: 0.7rem; font-weight: 700;">KANTIN DIGITAL</small>
    </div>
    
    <div class="nav mt-4 flex-column">
        <a href="<?= base_url('admin') ?>" class="nav-link <?= (uri_string() == 'admin') ? 'active' : '' ?>">
            <i class="fas fa-chart-pie me-2"></i> Dashboard
        </a>
        
        <a href="<?= base_url('admin/users') ?>" class="nav-link <?= (uri_string() == 'admin/users') ? 'active' : '' ?>">
            <i class="fas fa-user-friends me-2"></i> Kelola User
        </a>
        
        <a href="<?= base_url('admin/daftar_penjual') ?>" class="nav-link <?= (uri_string() == 'admin/daftar_penjual') ? 'active' : '' ?>">
            <i class="fas fa-store me-2"></i> Daftar Penjual
        </a>
        
        <a href="<?= base_url('admin/laporan') ?>" class="nav-link <?= (uri_string() == 'admin/laporan') ? 'active' : '' ?>">
            <i class="fas fa-wallet me-2"></i> Laporan Transaksi
        </a>

        <div style="margin-top: 100px;" class="px-4 text-center">
            <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger w-100 rounded-pill border-2 fw-bold btn-sm py-2">
                <i class="fas fa-power-off me-2"></i> Logout
            </a>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="top-bar border shadow-sm">
        <div class="d-flex align-items-center">
            <div class="bg-navy p-2 rounded-3 me-3 text-white">
                <i class="fas fa-th-large"></i>
            </div>
            <h5 class="mb-0 fw-bold text-navy" style="letter-spacing: -0.5px;">Panel Administrasi</h5>
        </div>
        <div class="d-flex align-items-center bg-light p-1 pe-3 rounded-pill border">
            <img src="https://ui-avatars.com/api/?name=Admin&background=002d5a&color=fff" class="rounded-circle me-2" width="35">
            <div class="text-start">
                <p class="mb-0 fw-bold text-navy" style="font-size: 12px; line-height: 1;"><?= session()->get('username') ?? 'Super Admin' ?></p>
                <p class="mb-0 text-muted" style="font-size: 10px;">Administrator Koperasi</p>
            </div>
        </div>
    </div>

    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>