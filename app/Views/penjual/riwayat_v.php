<?= $this->extend('layout_penjual') ?>

<?= $this->section('content_penjual') ?>

<div class="header-section mb-4 p-4 rounded-4 shadow-sm bg-white border-0">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h4 class="fw-bold text-navy mb-1">
                <i class="fas fa-chart-bar me-2 text-primary"></i> Laporan Transaksi
            </h4>
            <p class="text-muted small mb-0">Kelola dan pantau pendapatan harian Anda.</p>
        </div>
        <div class="col-md-5 mt-3 mt-md-0">
            <form action="" method="get" class="d-flex gap-2 justify-content-md-end">
                <div class="input-group shadow-sm border rounded-pill overflow-hidden bg-white">
                    <span class="input-group-text bg-white border-0 ps-3"><i class="fas fa-calendar-alt text-primary"></i></span>
                    <input type="date" name="tanggal" class="form-control border-0 ps-0 py-2" value="<?= $tanggal_filter ?>" onchange="this.form.submit()">
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #002d5a 0%, #0056b3 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="opacity-75 d-block mb-1">Total Pendapatan Bersih</small>
                        <h2 class="fw-bold mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h2>
                    </div>
                    <div class="icon-circle bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-wallet fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">Total Pesanan Selesai</small>
                        <h2 class="fw-bold text-navy mb-0"><?= $total_pesanan ?> <span class="fs-5 fw-normal text-muted">Transaksi</span></h2>
                    </div>
                    <div class="icon-circle bg-soft-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-shopping-bag fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="riwayat-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-navy mb-0">Rincian Jualan: <?= date('d M Y', strtotime($tanggal_filter)) ?></h6>
    </div>

    <?php if (empty($riwayat)): ?>
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-dashed">
            <img src="https://cdn-icons-png.flaticon.com/512/11568/11568244.png" width="80" class="opacity-25 mb-3">
            <h5 class="text-muted fw-bold">Belum Ada Transaksi</h5>
            <p class="text-muted small">Transaksi hari ini akan muncul di sini.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($riwayat as $r): ?>
                <div class="col-12 mb-3">
                    <div class="card border-0 shadow-sm rounded-4 card-riwayat overflow-hidden">
                        <div class="card-body p-0">
                            <div class="row g-0 align-items-center">
                                <div class="col-auto bg-success py-4" style="width: 6px; align-self: stretch;"></div>
                                <div class="col p-3 ps-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-5">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-box bg-soft-success rounded-3 p-3 me-3 text-center" style="width: 55px; height: 55px; display: flex; align-items:center; justify-content:center;">
                                                    <i class="fas fa-utensils text-success"></i>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold text-navy mb-1">
                                                        <?= $r['nama_menu'] ?? $r['nama'] ?? $r['menu'] ?? 'Menu Dipesan' ?>
                                                    </h6>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-light text-muted border small fw-normal">#<?= $r['id'] ?? 'ID' ?></span>
                                                        <small class="text-muted"><i class="far fa-clock me-1"></i> <?= date('H:i', strtotime($r['created_at'])) ?> WIB</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 border-start ps-md-4 mt-3 mt-md-0">
                                            <small class="text-muted d-block small">Pembeli</small>
                                            <p class="mb-0 text-navy fw-semibold small">
                                                <i class="fas fa-user-circle me-1 text-muted"></i> 
                                                <?= $r['nama_pembeli_off'] ?? 'Pelanggan' ?>
                                            </p>
                                        </div>
                                        <div class="col-md-4 text-md-end mt-3 mt-md-0 pe-md-4">
                                            <div class="bg-light px-3 py-2 rounded-pill d-inline-block border">
                                                <small class="text-muted" style="font-size: 10px;">Masuk Ke Saldo</small>
                                                <span class="fw-bold text-success ms-2">+ Rp <?= number_format($r['pendapatan_penjual'] ?? $r['total_harga'] ?? 0, 0, ',', '.') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
    .text-navy { color: #002d5a; }
    .bg-soft-success { background-color: #e8f5e9; }
    .bg-soft-primary { background-color: #e3f2fd; }
    .card-riwayat { transition: transform 0.2s; border: 1px solid transparent !important; }
    .card-riwayat:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
</style>

<?= $this->endSection() ?>