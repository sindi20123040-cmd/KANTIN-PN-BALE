<?= $this->extend('layout_penjual') ?>

<?= $this->section('content_penjual') ?>
<div class="row mb-4 align-items-center">
    <div class="col">
        <h4 class="fw-bold text-navy mb-0">Manajemen Menu</h4>
        <p class="text-muted small">Kelola katalog makanan dan minuman stand kamu</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-navy shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle me-2"></i> Tambah Menu
        </button>
    </div>
</div>

<div class="row g-4">
    <?php if (empty($menu)): ?>
        <div class="col-12 text-center py-5">
            <div class="bg-white rounded-4 shadow-sm p-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="120" class="opacity-25 mb-3">
                <h5 class="text-muted">Belum ada menu yang terdaftar</h5>
                <button class="btn btn-outline-navy mt-3 btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">Mulai Tambah Menu</button>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($menu as $m): ?>
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-menu">
                    <div class="position-relative">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-navy-light text-navy fw-bold border border-navy-soft shadow-sm z-1">
                            <?= ucfirst($m['kategori'] ?? 'Lainnya') ?>
                        </span>
                        
                        <img src="<?= base_url('uploads/menu/' . $m['foto']) ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="<?= $m['nama_menu'] ?>">
                        
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge <?= ($m['stok'] == 'tersedia') ? 'bg-success' : 'bg-danger' ?> shadow-sm">
                                <?= ucfirst($m['stok']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-navy mb-2"><?= $m['nama_menu'] ?></h5>
                        <h4 class="text-warning fw-bold mb-3">Rp <?= number_format($m['harga'], 0, ',', '.') ?></h4>
                        
                        <div class="d-flex gap-2 mt-auto">
                            <button class="btn btn-light text-navy flex-grow-1 border fw-bold rounded-pill">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <a href="<?= base_url('penjual/menu_delete/' . $m['id_menu']) ?>" 
                               class="btn btn-outline-danger rounded-circle p-2 px-3" 
                               onclick="return confirm('Yakin mau hapus menu ini?')" 
                               title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
    .card-menu { transition: all 0.3s ease; border: 1px solid #f0f0f0 !important; }
    .card-menu:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,45,90,0.1); border-color: #d4af37 !important; }
    
    .btn-navy { background-color: #002d5a; color: white; }
    .btn-navy:hover { background-color: #003d7a; color: white; }
    
    .bg-navy-light { background-color: rgba(0, 45, 90, 0.1); backdrop-filter: blur(5px); }
    .border-navy-soft { border-color: rgba(0, 45, 90, 0.2) !important; }
    .text-navy { color: #002d5a; }
</style>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-bold text-navy">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('penjual/menu_simpan') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Produk</label>
                        <input type="text" name="nama_menu" class="form-control rounded-3" placeholder="Contoh: Ayam Geprek" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-navy">Kategori</label>
                            <select name="kategori" class="form-select rounded-3" required>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="snack">Snack / Cemilan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-navy">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control rounded-3" placeholder="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-navy">Foto Produk</label>
                        <input type="file" name="foto" class="form-control rounded-3" accept="image/*">
                        <div class="form-text text-muted">Format: JPG, PNG, Max 2MB</div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-navy rounded-pill px-4">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>