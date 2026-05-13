<?= $this->extend('layout_pembeli') ?>
<?= $this->section('content') ?>

<style>
    /* Menggunakan font Inter yang lebih modern */
    body { background-color: #f4f7fa; }
    .text-navy { color: #002d5a; }
    
    /* Header Banner yang lebih clean */
    .hero-section {
        background: linear-gradient(135deg, #002d5a 0%, #004a92 100%);
        border-radius: 25px;
        padding: 40px 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(0,45,90,0.2);
    }

    /* Card Stand Modern */
    .stand-card {
        border: none;
        border-radius: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: white;
        height: 100%;
    }

    .stand-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    .image-container {
        position: relative;
        width: 100%;
        height: 160px;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
    }

    .stand-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .stand-card:hover .stand-img {
        transform: scale(1.1);
    }

    .status-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        color: #15803d;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .btn-explore {
        background: #002d5a;
        color: white;
        border-radius: 12px;
        font-weight: 600;
        padding: 10px;
        font-size: 0.85rem;
        border: none;
        transition: 0.3s;
    }

    .btn-explore:hover {
        background: #d4af37;
        color: #002d5a;
    }

    /* Search Bar Simple */
    .search-box {
        border-radius: 15px;
        border: 2px solid #eee;
        padding: 12px 20px;
        transition: 0.3s;
    }
    .search-box:focus {
        border-color: #002d5a;
        box-shadow: none;
    }
</style>

<div class="container py-4">
    <div class="hero-section text-center text-white">
        <h2 class="fw-bold mb-2">Pesan Makan Jadi Mudah 🍕</h2>
        <p class="opacity-75 mb-0">Nikmati berbagai hidangan lezat dari kantin PN Bale Bandung</p>
    </div>

    <div class="row mb-4 justify-content-center">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" class="form-control search-box" placeholder="Lagi pengen makan apa?">
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-navy mb-0">Daftar Stand Populer</h5>
        <span class="text-muted small"><?= count($daftar_stand) ?> Stand Tersedia</span>
    </div>

    <div class="row g-4">
        <?php foreach ($daftar_stand as $s): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="<?= base_url('katalog/menu/'.$s['id']) ?>" class="text-decoration-none">
                <div class="card stand-card shadow-sm">
                    <div class="image-container">
                        <img src="<?= base_url('uploads/tenant/' . ($s['foto_tenant'] ?: 'default.jpg')) ?>" 
                             class="stand-img" alt="<?= $s['nama'] ?>">
                        
                        <div class="status-badge">
                            <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> BUKA
                        </div>
                    </div>

                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold text-navy mb-1 text-truncate"><?= $s['nama'] ?></h6>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= $s['ruangan'] ?: 'Area Utama' ?>
                        </p>
                        <button class="btn btn-explore w-100">
                            Lihat Menu
                        </button>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>