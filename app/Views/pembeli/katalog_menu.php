<?= $this->extend('layout_pembeli') ?>

<?= $this->section('content') ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root { --navy: #002d5a; --gold: #ffc107; --light-blue: #e3f2fd; }
    body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
    
    .header-booth {
        background: linear-gradient(135deg, var(--navy) 0%, #0056b3 100%);
        border-radius: 20px; color: white; box-shadow: 0 10px 20px rgba(0,45,90,0.1);
    }

    .food-card {
        border: none; border-radius: 25px; transition: all 0.3s ease;
        background: white; overflow: hidden; height: 100%;
    }
    .food-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }
    
    .img-wrapper { height: 180px; width: 100%; overflow: hidden; background: #eee; }
    .img-wrapper img { width: 100%; height: 100%; object-fit: cover; }

    .btn-pilih { background-color: var(--navy); color: white; border-radius: 12px; font-weight: 600; border: none; padding: 10px 20px; }
    .btn-pilih:hover { background-color: #004a94; color: white; }
    
    .cart-pill { background: var(--gold); color: #2d3436; border-radius: 50px; box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3); }

    /* Style Pilihan Pembayaran */
    .pay-option {
        border: 2px solid #eee; border-radius: 15px; padding: 15px;
        cursor: pointer; transition: 0.2s; display: flex; align-items: center; margin-bottom: 10px;
    }
    .pay-option:hover { border-color: var(--navy); background: var(--light-blue); }
    .pay-option input[type="radio"] { display: none; }
    .pay-option input[type="radio"]:checked + .pay-content { color: var(--navy); }
    .pay-option.active { border-color: var(--navy); background: var(--light-blue); }
</style>

<div class="container py-4">
    <div class="header-booth p-4 mb-5 d-flex align-items-center justify-content-between shadow">
        <div class="d-flex align-items-center">
            <a href="<?= base_url('katalog') ?>" class="btn btn-light rounded-circle me-3">
                <i class="fas fa-arrow-left text-navy"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0"><?= $penjual['nama'] ?></h2>
                <small class="opacity-75"><i class="fas fa-store me-1"></i> PN Bale Bandung Digital Kantin</small>
            </div>
        </div>
        <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-bold d-none d-md-inline">OPEN</span>
    </div>

    <div class="row g-4">
        <?php if(empty($menu)): ?>
            <div class="col-12 text-center py-5">
                <h5 class="text-muted">Stand ini belum memiliki menu.</h5>
            </div>
        <?php else: ?>
            <?php foreach($menu as $m): ?>
            <div class="col-lg-3 col-md-4 col-6">
                <div class="card food-card shadow-sm">
                    <div class="img-wrapper">
                        <img src="<?= base_url('uploads/'.$m['foto']) ?>" 
                             onerror="this.src='https://placehold.co/400x300?text=Menu+Kantin'" alt="<?= $m['nama_menu'] ?>">
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-navy mb-1"><?= $m['nama_menu'] ?></h6>
                        <h5 class="text-danger fw-bold mb-3">Rp <?= number_format($m['harga'], 0, ',', '.') ?></h5>
                        <button class="btn btn-pilih w-100 btn-add-to-cart" 
                                data-id="<?= $m['id_menu'] ?? $m['id'] ?>" 
                                data-nama="<?= $m['nama_menu'] ?>" 
                                data-harga="<?= $m['harga'] ?>">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div id="floating-cart" class="position-fixed bottom-0 start-50 translate-middle-x mb-4 w-100 px-3 d-none" style="max-width: 500px; z-index: 1050;">
    <div class="card border-0 cart-pill shadow-lg">
        <div class="card-body py-2 px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center text-dark">
                <i class="fas fa-shopping-bag fa-lg me-3"></i>
                <div>
                    <div class="fw-bold small mb-0"><span id="cart-count">0</span> Menu</div>
                    <div class="fw-bold">Rp <span id="cart-total">0</span></div>
                </div>
            </div>
            <button class="btn btn-dark rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#modalCheckout">
                Cekout <i class="fas fa-chevron-right ms-1"></i>
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCheckout" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 30px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold text-navy mb-0">Konfirmasi Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="cart-items-list" class="mb-4" style="max-height: 200px; overflow-y: auto;"></div>
                
                <h6 class="fw-bold text-navy mb-3">Pilih Metode Pembayaran:</h6>
                
                <div class="pay-option active" onclick="selectPay(this, 'Saldo Kantin')">
                    <i class="fas fa-wallet fa-lg me-3 text-primary"></i>
                    <div class="pay-content">
                        <div class="fw-bold mb-0">Saldo Akun</div>
                        <small class="text-muted">Bayar pakai saldo karyawan</small>
                    </div>
                </div>

                <div class="pay-option" onclick="selectPay(this, 'QRIS')">
                    <i class="fas fa-qrcode fa-lg me-3 text-danger"></i>
                    <div class="pay-content">
                        <div class="fw-bold mb-0">QRIS / E-Wallet</div>
                        <small class="text-muted">Gopay, OVO, Dana, LinkAja</small>
                    </div>
                </div>

                <div class="pay-option" onclick="selectPay(this, 'Tunai')">
                    <i class="fas fa-money-bill-wave fa-lg me-3 text-success"></i>
                    <div class="pay-content">
                        <div class="fw-bold mb-0">Bayar Tunai</div>
                        <small class="text-muted">Bayar di booth penjual</small>
                    </div>
                </div>

                <div class="bg-light p-3 rounded-4 mt-4 text-center">
                    <span class="text-muted d-block small">Total Tagihan</span>
                    <h3 class="fw-bold text-danger mb-0" id="modal-total">Rp 0</h3>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button id="btn-confirm" class="btn btn-navy w-100 py-3 rounded-pill fw-bold shadow">
                    PROSES SEKARANG
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let cart = [];
    let selectedMetode = 'Saldo Kantin';
    const idPenjual = "<?= $penjual['id'] ?>";

    function selectPay(el, metode) {
        document.querySelectorAll('.pay-option').forEach(opt => opt.classList.remove('active'));
        el.classList.add('active');
        selectedMetode = metode;
    }

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-add-to-cart')) {
            const btn = e.target;
            const item = { id: btn.dataset.id, nama: btn.dataset.nama, harga: parseInt(btn.dataset.harga), qty: 1 };
            const existing = cart.find(i => i.id === item.id);
            if (existing) { existing.qty += 1; } else { cart.push(item); }
            updateUI();
        }
    });

    function updateUI() {
        const cartDiv = document.getElementById('floating-cart');
        const list = document.getElementById('cart-items-list');
        let total = 0; let count = 0;
        list.innerHTML = '';
        cart.forEach(item => {
            total += (item.harga * item.qty); count += item.qty;
            list.innerHTML += `<div class="d-flex justify-content-between mb-2"><span>${item.nama} x${item.qty}</span><span class="fw-bold">Rp ${(item.harga * item.qty).toLocaleString()}</span></div>`;
        });
        document.getElementById('cart-count').innerText = count;
        document.getElementById('cart-total').innerText = total.toLocaleString();
        document.getElementById('modal-total').innerText = 'Rp ' + total.toLocaleString();
        cart.length > 0 ? cartDiv.classList.remove('d-none') : cartDiv.classList.add('d-none');
    }

    document.getElementById('btn-confirm').addEventListener('click', function() {
        const btn = this;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Loading...';
        btn.disabled = true;

        fetch('<?= base_url('katalog/checkout') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ 'cart': JSON.stringify(cart), 'metode': selectedMetode, 'id_penjual': idPenjual })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Pesanan Terkirim! Metode: ' + selectedMetode);
                window.location.href = '<?= base_url('katalog') ?>';
            } else {
                alert('Gagal mengirim pesanan');
                btn.disabled = false; btn.innerText = 'PROSES SEKARANG';
            }
        });
    });
</script>

<?= $this->endSection() ?>