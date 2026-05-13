<?= $this->extend('layout_penjual') ?>

<?= $this->section('content_penjual') ?>

<div class="welcome-banner mb-4 p-4 rounded-4 shadow-sm text-white" style="background: linear-gradient(135deg, #002d5a 0%, #004a8d 100%);">
    <div class="row align-items-center">
        <div class="col-md-8">
            <span class="badge bg-success mb-2 px-3 py-2 rounded-pill shadow-sm">
                <i class="fas fa-circle me-1" style="font-size: 8px;"></i> Toko Buka
            </span>
            <h2 class="fw-bold mb-1">Halo, <?= session()->get('nama') ?? 'Penjual'; ?>! 👋</h2>
            <p class="opacity-75 mb-0">Pantau terus perkembangan usaha kamu. Berikut adalah ringkasan pendapatanmu.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="<?= base_url('penjual/pesanan') ?>" class="btn btn-warning fw-bold rounded-pill px-4 py-2 shadow-sm">
                <i class="fas fa-clipboard-list me-2"></i> Kelola Pesanan
            </a>
        </div>
    </div>
</div>

<h5 class="fw-bold text-navy mb-3">Ringkasan Pendapatan (Omzet vs Keuntungan)</h5>
<div class="row g-4 mb-4">
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-primary border-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted fw-bold">KOTOR HARI INI</small>
                    <div class="icon-shape bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <h4 class="fw-bold text-navy mb-0">Rp <?= number_format($kotor_hari_ini ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-primary border-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted fw-bold">KOTOR BULAN INI</small>
                    <div class="icon-shape bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <h4 class="fw-bold text-navy mb-0">Rp <?= number_format($kotor_bulan_ini ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-success border-4" style="background-color: #f8fff9;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-success fw-bold">BERSIH HARI INI</small>
                    <div class="icon-shape bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
                <h4 class="fw-bold text-success mb-0">Rp <?= number_format($bersih_hari_ini ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-success border-4" style="background-color: #f8fff9;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-success fw-bold">BERSIH BULAN INI</small>
                    <div class="icon-shape bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                </div>
                <h4 class="fw-bold text-success mb-0">Rp <?= number_format($bersih_bulan_ini ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-navy mb-0"><i class="fas fa-chart-line me-2"></i> Grafik Pendapatan</h5>
    </div>
    <div class="text-center py-5 bg-light rounded-3">
        <i class="fas fa-chart-bar fa-3x text-muted mb-3 opacity-25"></i>
        <h6 class="text-muted fw-bold">Data Grafik Segera Hadir</h6>
        <p class="text-muted small mb-0">Cek menu Riwayat untuk melihat detail laporan transaksi.</p>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; }
    .text-navy { color: #002d5a; }
</style>

<?= $this->endSection() ?>