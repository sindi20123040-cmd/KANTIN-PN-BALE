<?= $this->extend('layout_pembeli') ?>

<?= $this->section('content_pembeli') ?>
<style>
    :root { --navy: #002d5a; --gold: #d4af37; }
    .bg-navy { background-color: var(--navy); }
    
    /* Header Modern */
    .header-katalog {
        background: linear-gradient(135deg, var(--navy) 0%, #004a94 100%);
        border-radius: 0 0 30px 30px;
        padding: 50px 20px;
        color: white;
    }

    /* Card Stand yang Cantik */
    .stand-card {
        border: none;
        border-radius: 20px;
        transition: all 0.3s ease;
        background: white;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .stand-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    /* Foto Profil Tenant (PP) */
    .pp-tenant {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-bottom: 4px solid var(--gold);
    }

    .stand-info { padding: 15px; }
    .stand-name { font-weight: 700; color: var(--navy); font-size: 1rem; margin-bottom: 2px; }
    .stand-loc { font-size: 0.75rem; color: #777; }
    
    .btn-lihat {
        background: var(--navy);
        color: white;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 8px;
        width: 100%;
        display: block;
        text-align: center;
        text-decoration: none;
        margin-top: 10px;
    }
    .btn-lihat:hover { background: #001a35; color: var(--gold); }
</style>

<div class="header-katalog text-center mb-4">
    <h3 class="fw-bold mb-1">Kantin Digital</h3>
    <p class="opacity-75">Pesan makanan favoritmu dari meja kerja</p>
</div>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <h6 class="fw-bold text-navy mb-0"><i class="fas fa-store-alt me-2"></i>Pilih Stand Kantin</h6>
        <span class="badge bg-light text-navy border rounded-pill px-3 py-2 small"><?= count($daftar_stand) ?> Stand Buka</span>
    </div>

    <div class="row g-3">
        <?php foreach ($daftar_stand as $s) : ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card stand-card h-100">
                    <img src="<?= base_url('uploads/tenant/' . ($s['foto_tenant'] ?: 'default.jpg')) ?>" 
                         class="pp-tenant" alt="<?= $s['nama'] ?>">
                    
                    <div class="stand-info d-flex flex-column justify-content-between">
                        <div>
                            <div class="stand-name text-truncate"><?= $s['nama'] ?></div>
                            <div class="stand-loc">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i> <?= $s['ruangan'] ?: 'Area Kantin' ?>
                            </div>
                        </div>
                        
                        <a href="<?= base_url('katalog/menu/' . $s['id']) ?>" class="btn-lihat">
                            Lihat Menu <i class="fas fa-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>