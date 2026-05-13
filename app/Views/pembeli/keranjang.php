<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kantin Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #0d6efd; --bg-soft: #f8f9fa; }
        body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; }
        .card { border-radius: 15px; border: none; transition: all 0.3s ease; }
        .section-title { font-size: 1rem; font-weight: 700; color: #444; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        .btn-check:checked + .btn-outline-primary { background-color: var(--primary-color); color: white; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2); }
        .method-card { cursor: pointer; transition: 0.2s; border: 2px solid #eee; }
        .method-card:hover { border-color: var(--primary-color); background: #f0f7ff; }
        .input-group-text { background: white; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { box-shadow: none; border-color: #dee2e6; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <div class="text-center mb-4">
                <h3 class="fw-bold">Konfirmasi Pesanan</h3>
                <p class="text-muted">Selesaikan pembayaran untuk pesanan Anda</p>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="section-title"><i class="bi bi-cart3 text-primary"></i> Rincian Menu</div>
                    <?php foreach ($items as $item): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-light">
                        <div>
                            <div class="fw-bold"><?= $item['nama_menu'] ?></div>
                            <small class="text-muted"><?= $item['jumlah'] ?>x @ Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
                        </div>
                        <div class="fw-bold text-dark">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></div>
                    </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between align-items-center mt-3 p-3 bg-primary bg-opacity-10 rounded-3">
                        <span class="fw-bold text-primary">Total Bayar</span>
                        <span class="fw-bold text-primary fs-5">Rp <?= number_format($total_semua, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <form action="<?= base_url('katalog/checkout') ?>" method="post" id="checkoutForm">
                
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <div class="section-title justify-content-center"><i class="bi bi-person-badge text-primary"></i> Saya Adalah...</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="tipe_user" id="tipe_umum" value="umum" checked onclick="handleLogic()">
                                <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="tipe_umum">Umum / Tamu</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="tipe_user" id="tipe_karyawan" value="karyawan" onclick="handleLogic()">
                                <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="tipe_karyawan">Karyawan PN</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="section-title"><i class="bi bi-info-circle text-primary"></i> Kontak & Pengambilan</div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama_pembeli" class="form-control" placeholder="Nama Anda" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small">Nomor WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="tel" name="no_wa" class="form-control" placeholder="08xxx" required>
                                </div>
                            </div>

                            <div id="umum_info_box" class="col-12">
                                <div class="alert alert-warning mb-0 border-0 shadow-sm">
                                    <i class="bi bi-shop me-2"></i> Pesanan diambil sendiri langsung ke kantin.
                                </div>
                            </div>

                            <div id="karyawan_area" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label small">Waktu Pengambilan</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                            <input type="time" name="jam_pickup" id="jam_pickup" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label small">Tipe Layanan</label>
                                        <select name="tipe_layanan" id="tipe_layanan" class="form-select border-primary bg-light" onchange="toggleRuangan()">
                                            <option value="ambil_sendiri">Ambil Sendiri (Pickup)</option>
                                            <option value="diantar">Antar ke Ruangan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mt-3" id="ruangan_field" style="display:none;">
                                        <label class="form-label small">Pilih Ruangan</label>
                                        <select name="ruangan" id="ruangan_select" class="form-select">
                                            <option value="">Pilih...</option>
                                            <option value="Kesekretariatan">Kesekretariatan</option>
                                            <option value="Ruang Hakim">Ruang Hakim</option>
                                            <option value="Kepaniteraan">Kepaniteraan</option>
                                            <option value="PTIP">PTIP</option>
                                            <option value="Umum & Keuangan">Umum & Keuangan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="section-title"><i class="bi bi-wallet2 text-primary"></i> Metode Pembayaran</div>
                        <div class="row g-3">
                            <div class="col-12" id="qris_container">
                                <div class="p-3 border rounded-3 method-card d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode_qris" value="qris" checked>
                                    <label class="form-check-label ms-3 w-100" for="metode_qris">
                                        <div class="fw-bold">QRIS / E-Wallet</div>
                                        <small class="text-muted">Bayar instan via GoPay, OVO, Dana, ShopeePay</small>
                                    </label>
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" height="20" alt="QRIS">
                                </div>
                            </div>

                            <div class="col-12" id="hutang_container" style="display: none;">
                                <div class="p-3 border rounded-3 method-card d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode_hutang" value="bayar nanti">
                                    <label class="form-check-label ms-3 w-100" for="metode_hutang">
                                        <div class="fw-bold text-danger">Bayar Nanti (Potong Gaji)</div>
                                        <small class="text-muted text-danger small">Khusus Karyawan PN</small>
                                    </label>
                                    <i class="bi bi-calendar-event fs-4 text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 shadow fw-bold py-3">
                    Konfirmasi & Bayar <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>
            
            <div class="text-center mt-4">
                <a href="<?= base_url('katalog') ?>" class="text-muted text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali Belanja</a>
            </div>
        </div>
    </div>
</div>

<script>
function handleLogic() {
    const isKaryawan = document.getElementById('tipe_karyawan').checked;
    
    const karyawanArea = document.getElementById('karyawan_area');
    const umumInfo = document.getElementById('umum_info_box');
    const hutangContainer = document.getElementById('hutang_container');
    const inputJam = document.getElementById('jam_pickup');
    const inputRuangan = document.getElementById('ruangan_select');

    if (isKaryawan) {
        karyawanArea.style.display = 'block';
        hutangContainer.style.display = 'block';
        umumInfo.style.display = 'none';
        
        // Aktifkan required jika dia karyawan
        inputJam.required = true;
    } else {
        karyawanArea.style.display = 'none';
        hutangContainer.style.display = 'none';
        umumInfo.style.display = 'block';
        
        // MATIKAN REQUIRED SUPAYA FORM BISA DIKIRIM (Biar tombol bisa diklik)
        inputJam.required = false;
        inputRuangan.required = false;
        
        // Reset pilihan ke QRIS jika user ganti dari karyawan ke umum
        document.getElementById('metode_qris').checked = true;
    }
}

function toggleRuangan() {
    const tipeLayanan = document.getElementById('tipe_layanan').value;
    const ruanganField = document.getElementById('ruangan_field');
    const ruanganSelect = document.getElementById('ruangan_select');

    if (tipeLayanan === 'diantar') {
        ruanganField.style.display = 'block';
        ruanganSelect.required = true;
    } else {
        ruanganField.style.display = 'none';
        ruanganSelect.required = false;
        ruanganSelect.value = "";
    }
}

// Jalankan logika saat halaman dimuat
window.onload = handleLogic;
</script>

</body>
</html>