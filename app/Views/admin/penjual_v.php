<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<style>
    .card-stand {
        border: none;
        border-radius: 20px;
        transition: all 0.3s ease;
        background: white;
    }
    .card-stand:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .status-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
    }
    .avatar-stand {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .btn-ruang {
        background: #002d5a;
        color: white;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-ruang:hover {
        background: #d4af37;
        color: #002d5a;
    }
    .stat-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 10px;
    }
</style>

<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h3 class="fw-bold text-navy mb-1">🏪 Daftar Mitra Stand</h3>
        <p class="text-muted">Manajemen toko, pantau menu, dan performa penjualan kantin.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-navy rounded-pill px-4" onclick="location.href='<?= base_url('admin/users') ?>'">
            <i class="fas fa-plus me-2"></i>Tambah Stand Baru
        </button>
    </div>
</div>

<div class="row g-4">
    <?php if(empty($penjual)): ?>
        <div class="col-12 text-center py-5">
            <div class="card border-0 shadow-sm p-5 rounded-4">
                <i class="fas fa-store-slash fa-4x text-light mb-3"></i>
                <h5 class="text-muted">Belum ada penjual yang terdaftar.</h5>
                <p class="small text-muted">Silakan daftarkan akun dengan role 'penjual' di menu Kelola User.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach($penjual as $p): ?>
        <div class="col-md-4">
            <div class="card card-stand shadow-sm overflow-hidden position-relative">
                <div class="status-badge">
                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm">
                        <i class="fas fa-circle me-1 small"></i> Buka
                    </span>
                </div>

                <div class="card-body text-center pt-5">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($p['nama']) ?>&background=002d5a&color=fff&size=128" 
                         class="rounded-circle avatar-stand mb-3">
                    
                    <h5 class="fw-bold text-navy mb-1"><?= $p['nama'] ?></h5>
                    <p class="text-muted small mb-4">
                        <i class="fab fa-whatsapp text-success me-1"></i> <?= $p['no_wa'] ?>
                    </p>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="stat-box border border-light">
                                <small class="text-muted">MENU</small>
                                <h6 class="fw-bold mb-0"><?= $p['total_menu'] ?> Item</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box border border-light">
                                <small class="text-muted">TERJUAL</small>
                                <h6 class="fw-bold mb-0"><?= $p['total_terjual'] ?> Porsi</h6>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <?php 
                            // Menggunakan kolom id yang ada di database
                            $target_id = $p['id']; 
                        ?>
                        <a href="<?= base_url('admin/detail_penjual/'.$target_id) ?>" class="btn btn-ruang py-2">
                            <i class="fas fa-door-open me-2"></i> Masuk Ruang Stand
                        </a>
                        <div class="d-flex justify-content-between mt-2">
                            <button class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-ban"></i> Blokir</button>
                            <button class="btn btn-sm btn-outline-secondary border-0"><i class="fas fa-edit"></i> Edit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>