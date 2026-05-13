<?= $this->extend('layout_penjual') ?>

<?= $this->section('content_penjual') ?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Rincian Struk</h5>
                    <button class="btn btn-sm btn-outline-danger rounded-pill border-0" onclick="clearCart()">Reset</button>
                </div>
                
                <div class="bg-light rounded-4 p-3 mb-3">
                    <div class="mb-2">
                        <input type="text" id="cust_name" class="form-control form-control-sm rounded-3 border-0 shadow-sm" placeholder="Nama Pembeli (Wajib)">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="text" id="cust_table" class="form-control form-control-sm rounded-3 border-0 shadow-sm" placeholder="No. Meja">
                        </div>
                        <div class="col-6">
                            <input type="number" id="cust_wa" class="form-control form-control-sm rounded-3 border-0 shadow-sm" placeholder="No. WhatsApp">
                        </div>
                    </div>
                </div>

                <div id="cart-container" style="min-height: 150px; max-height: 250px; overflow-y: auto;" class="pe-2 mb-3">
                    <div class="text-center py-4 text-muted" id="empty-msg">
                        <i class="fas fa-shopping-cart fa-2x mb-2 opacity-25"></i>
                        <p class="small">Keranjang Kosong</p>
                    </div>
                    <div id="cart-list"></div>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-1"><i class="fas fa-edit me-1"></i> Catatan Pesanan</label>
                    <textarea id="catatan_pesanan" class="form-control form-control-sm rounded-3" rows="2" placeholder="Contoh: Gak pake sambel, es teh tawar..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-2 d-block"><i class="fas fa-wallet me-1"></i> Metode Pembayaran</label>
                    <div class="d-flex gap-2">
                        <input type="radio" class="btn-check" name="pay_method" id="pay_cash" value="tunai" checked>
                        <label class="btn btn-outline-success w-100 rounded-3 py-2 small fw-bold" for="pay_cash">
                            <i class="fas fa-money-bill-wave d-block mb-1"></i> TUNAI
                        </label>

                        <input type="radio" class="btn-check" name="pay_method" id="pay_qris" value="qris">
                        <label class="btn btn-outline-info w-100 rounded-3 py-2 small fw-bold" for="pay_qris">
                            <i class="fas fa-qrcode d-block mb-1"></i> QRIS
                        </label>
                    </div>
                </div>

                <div class="pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-bold">Total Tagihan</span>
                        <h3 class="fw-bold text-success mb-0" id="total-view">Rp 0</h3>
                    </div>
                    
                    <form id="form-bayar" action="<?= base_url('penjual/proses_kasir') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="items" id="input-items">
                        <input type="hidden" name="nama_pembeli" id="hidden-nama">
                        <input type="hidden" name="no_meja" id="hidden-meja">
                        <input type="hidden" name="no_wa" id="hidden-wa">
                        <input type="hidden" name="catatan" id="hidden-catatan">
                        <input type="hidden" name="metode_bayar" id="hidden-metode">
                        
                        <button type="button" onclick="checkout()" class="btn btn-navy w-100 rounded-4 py-3 fw-bold shadow">
                            <i class="fas fa-check-circle me-2"></i> SELESAIKAN PESANAN
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="row mb-4 g-3">
                    <div class="col-md-7">
                        <div class="d-flex gap-2 overflow-auto">
                            <button class="btn btn-navy rounded-pill px-4 filter-btn" onclick="filterMenu('all', this)">Semua</button>
                            <button class="btn btn-outline-navy rounded-pill px-4 filter-btn" onclick="filterMenu('makanan', this)">Makanan</button>
                            <button class="btn btn-outline-navy rounded-pill px-4 filter-btn" onclick="filterMenu('minuman', this)">Minuman</button>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group rounded-pill border overflow-hidden">
                            <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control border-0 px-0" placeholder="Cari menu..." onkeyup="searchMenu(this)">
                        </div>
                    </div>
                </div>
                
                <div class="row g-3" id="menu-grid">
                    <?php foreach($menu as $m): ?>
                    <div class="col-md-4 col-6 menu-card" data-category="<?= $m['kategori'] ?>" data-name="<?= strtolower($m['nama_menu']) ?>">
                        <div class="card h-100 border-0 shadow-hover rounded-4 overflow-hidden" 
                             onclick="addToCart(<?= $m['id_menu'] ?>, '<?= addslashes($m['nama_menu']) ?>', <?= $m['harga'] ?>)" 
                             style="cursor: pointer; transition: 0.3s;">
                            <img src="<?= base_url('uploads/menu/'.$m['foto']) ?>" class="card-img-top" style="height: 120px; object-fit: cover;">
                            <div class="card-body p-2 text-center">
                                <h6 class="fw-bold mb-1 text-navy text-truncate small"><?= $m['nama_menu'] ?></h6>
                                <span class="text-success fw-bold small">Rp <?= number_format($m['harga'],0,',','.') ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

function addToCart(id, nama, harga) {
    let exist = cart.find(item => item.id === id);
    if (exist) {
        exist.qty++;
    } else {
        cart.push({ id: id, nama: nama, harga: parseInt(harga), qty: 1 });
    }
    renderCart();
}

function updateQty(id, delta) {
    let item = cart.find(item => item.id === id);
    if (item) {
        item.qty += delta;
        if (item.qty <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
    }
    renderCart();
}

function renderCart() {
    const list = document.getElementById('cart-list');
    const emptyMsg = document.getElementById('empty-msg');
    let total = 0;

    if (cart.length === 0) {
        emptyMsg.style.display = 'block';
        list.innerHTML = '';
        document.getElementById('total-view').innerText = 'Rp 0';
        document.getElementById('input-items').value = '';
        return;
    }

    emptyMsg.style.display = 'none';
    
    let html = cart.map(item => {
        let subtotal = item.harga * item.qty;
        total += subtotal;
        return `
            <div class="d-flex justify-content-between align-items-center mb-3 bg-light p-2 rounded-3">
                <div style="width: 60%">
                    <p class="mb-0 fw-bold small text-navy text-truncate">${item.nama}</p>
                    <small class="text-muted">Rp ${item.harga.toLocaleString()} x ${item.qty}</small>
                </div>
                <div class="d-flex align-items-center bg-white rounded-pill px-2 border">
                    <button type="button" class="btn btn-sm p-0 fw-bold text-danger" style="width:25px" onclick="updateQty(${item.id}, -1)">-</button>
                    <span class="mx-2 small fw-bold" style="min-width:15px; text-align:center;">${item.qty}</span>
                    <button type="button" class="btn btn-sm p-0 fw-bold text-success" style="width:25px" onclick="updateQty(${item.id}, 1)">+</button>
                </div>
            </div>
        `;
    }).join('');

    list.innerHTML = html;
    document.getElementById('total-view').innerText = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('input-items').value = JSON.stringify(cart);
}

function checkout() {
    const nama = document.getElementById('cust_name').value;
    const metode = document.querySelector('input[name="pay_method"]:checked').value;
    const catatan = document.getElementById('catatan_pesanan').value;

    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }
    if (!nama) {
        alert('Mohon isi nama pembeli!');
        return;
    }

    // Pindahkan data ke hidden input form
    document.getElementById('hidden-nama').value = nama;
    document.getElementById('hidden-meja').value = document.getElementById('cust_table').value;
    document.getElementById('hidden-wa').value = document.getElementById('cust_wa').value;
    document.getElementById('hidden-catatan').value = catatan;
    document.getElementById('hidden-metode').value = metode;

    if (confirm('Konfirmasi transaksi ' + metode.toUpperCase() + ' atas nama ' + nama + '?')) {
        document.getElementById('form-bayar').submit();
    }
}

// Fungsi Filter & Search (Tetap sama)
function filterMenu(cat, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => {
        b.classList.remove('btn-navy'); b.classList.add('btn-outline-navy');
    });
    btn.classList.remove('btn-outline-navy'); btn.classList.add('btn-navy');
    document.querySelectorAll('.menu-card').forEach(card => {
        card.style.display = (cat === 'all' || card.dataset.category === cat) ? 'block' : 'none';
    });
}

function searchMenu(input) {
    let kw = input.value.toLowerCase();
    document.querySelectorAll('.menu-card').forEach(card => {
        card.style.display = card.dataset.name.includes(kw) ? 'block' : 'none';
    });
}

function clearCart() {
    if (confirm('Kosongkan keranjang?')) {
        cart = []; renderCart();
    }
}
</script>

<style>
    .btn-navy { background: #002d5a; color: white; border: none; }
    .btn-navy:hover { background: #003a75; color: white; }
    .btn-outline-navy { border: 1px solid #002d5a; color: #002d5a; }
    .text-navy { color: #002d5a; }
    .shadow-hover:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important; }
    #cart-container::-webkit-scrollbar { width: 4px; }
    #cart-container::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
    .btn-check:checked + .btn-outline-success { background-color: #198754; color: white; }
    .btn-check:checked + .btn-outline-info { background-color: #0dcaf0; color: white; }
</style>
<?= $this->endSection() ?>