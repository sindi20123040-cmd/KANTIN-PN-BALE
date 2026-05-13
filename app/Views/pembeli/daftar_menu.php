<?= $this->extend('layout_pembeli') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <a href="<?= base_url('katalog') ?>" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Stand
    </a>

    <div class="mb-4">
        <h3 class="fw-bold text-navy"><?= $stand['nama'] ?></h3>
        <p class="text-muted">Silahkan pilih menu lezat di bawah ini.</p>
    </div>

    <div class="row g-4">
        <?php foreach ($menu as $m): ?>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <img src="<?= base_url('uploads/menu/' . ($m['foto'] ?? 'default.jpg')) ?>" 
                     class="card-img-top" style="height: 180px; object-fit: cover;" alt="<?= $m['nama_menu'] ?>">
                
                <div class="card-body">
                    <h6 class="fw-bold text-navy mb-1"><?= $m['nama_menu'] ?></h6>
                    <div class="text-danger fw-bold mb-3">Rp <?= number_format($m['harga'], 0, ',', '.') ?></div>
                    
                    <form action="<?= base_url('katalog/tambah_keranjang') ?>" method="post">
                        <input type="hidden" name="id_menu" value="<?= $m['id_menu'] ?>">
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-white">Qty</span>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1">
                        </div>
                        <button type="submit" class="btn btn-navy w-100 btn-sm rounded-pill">
                            <i class="fas fa-cart-plus me-1"></i> Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<style>
    .text-navy { color: #002d5a; }
    .btn-navy { background-color: #002d5a; color: white; border-radius: 50px; }
    .btn-navy:hover { background-color: #001b38; color: gold; }
    .card { transition: 0.3s; }
    .card:hover { transform: translateY(-5px); }
</style>

<?= $this->endSection() ?>