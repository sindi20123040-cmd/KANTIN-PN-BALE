<?= $this->extend('layout_penjual') ?>

<?= $this->section('content_penjual') ?>

<?php 
    $grouped_pesanan = [];
    if (!empty($pesanan) && is_array($pesanan)) {
        foreach ($pesanan as $p) {
            $kode = !empty($p['kode_order']) ? $p['kode_order'] : 'NON-KODE-'.$p['id_pesanan'];
            $grouped_pesanan[$kode][] = $p;
        }
    }
?>

<div class="header-section mb-4 p-4 rounded-4 shadow-sm bg-white border-bottom">
    <div class="row align-items-center">
        <div class="col-md-7">
            <span class="badge bg-soft-success text-success mb-2 px-3 py-2 rounded-pill">
                <i class="fas fa-circle me-1" style="font-size: 8px;"></i> Toko Buka
            </span>
            <h3 class="fw-bold text-navy mb-1">Halo, <?= session()->get('nama_penjual') ?? session()->get('nama') ?? 'Kasir'; ?>! 👋</h3>
            <p class="text-muted mb-0">Kelola pesanan masuk. Pesanan <b>Umum</b> perlu segera diproses!</p>
        </div>
        <div class="col-md-5 mt-3 mt-md-0">
            <ul class="nav nav-pills nav-fill bg-light p-1 rounded-pill border" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active rounded-pill fw-bold" data-bs-toggle="pill" data-bs-target="#tab-semua">Semua</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill fw-bold" data-bs-toggle="pill" data-bs-target="#tab-pickup">Pickup</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill fw-bold" data-bs-toggle="pill" data-bs-target="#tab-antar">Antar</button>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="tab-content" id="pills-tabContent">
    <div class="tab-pane fade show active" id="tab-semua" role="tabpanel">
        <?php renderPesananList($grouped_pesanan, 'semua'); ?>
    </div>
    <div class="tab-pane fade" id="tab-pickup" role="tabpanel">
        <?php renderPesananList($grouped_pesanan, 'ambil_sendiri'); ?>
    </div>
    <div class="tab-pane fade" id="tab-antar" role="tabpanel">
        <?php renderPesananList($grouped_pesanan, 'diantar'); ?>
    </div>
</div>

<?php 
function renderPesananList($grouped_pesanan, $filterType) {
    if (empty($grouped_pesanan)): ?>
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-dashed">
            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="opacity-25 mb-3">
            <h5 class="text-muted fw-bold">Belum Ada Pesanan Aktif</h5>
        </div>
    <?php else: 
        $hasData = false;
        foreach ($grouped_pesanan as $kode => $items): 
            $first = $items[0]; 
            $tipe_layanan = $first['tipe_layanan'] ?? 'ambil_sendiri';
            $tipe_user = $first['tipe_user'] ?? 'umum';
            
            if ($filterType !== 'semua' && $tipe_layanan !== $filterType) continue;
            $hasData = true;

            $total_harga_group = array_sum(array_column($items, 'total_harga'));
            $status_group = $first['status'] ?? 'menunggu';
            $namaPembeli = $first['nama_pembeli_off'] ?? $first['nama_pembeli_guest'] ?? $first['nama_pembeli'] ?? 'Pelanggan';
            $is_antar = ($tipe_layanan == 'diantar');
            
            // Logika Jam: Jika umum, biasanya jam_pickup kosong/null
            $jam = (!empty($first['jam_pickup']) && $first['jam_pickup'] != '00:00:00') 
                   ? date('H:i', strtotime($first['jam_pickup'])) 
                   : null;
        ?>
            <div class="card border-0 shadow-sm rounded-4 mb-3 card-pesanan border-start border-5 <?= ($status_group == 'selesai') ? 'border-success' : ($is_antar ? 'border-primary' : ($tipe_user == 'umum' ? 'border-info' : 'border-warning')) ?>">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-5 border-end">
                            <div class="d-flex align-items-center mb-2 gap-2">
                                <span class="badge <?= ($status_group == 'selesai') ? 'bg-success' : 'bg-info' ?> text-white rounded-pill px-3 py-1 small">
                                    <?= strtoupper($status_group) ?>
                                </span>
                                <?php if ($jam): ?>
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-1 small">
                                        <i class="fas fa-clock me-1"></i> Jam: <?= $jam ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary text-white rounded-pill px-3 py-1 small">
                                        <i class="fas fa-bolt me-1"></i> PROSES SEKARANG
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h5 class="fw-bold text-navy mb-1">
                                <i class="fas fa-user-circle text-muted me-2"></i><?= $namaPembeli ?>
                                <?php if($tipe_user == 'umum'): ?>
                                    <small class="badge bg-soft-info text-info border-info ms-2" style="font-size: 10px;">UMUM</small>
                                <?php endif; ?>
                            </h5>
                            
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="badge <?= $is_antar ? 'bg-soft-primary text-primary' : 'bg-soft-warning text-warning' ?> border small">
                                    <i class="fas <?= $is_antar ? 'fa-truck' : 'fa-hand-holding-box' ?> me-1"></i> 
                                    <?= $is_antar ? 'Diantar ('.$first['ruangan'].')' : 'Pickup' ?>
                                </span>
                                <span class="badge bg-light text-muted border text-uppercase small"><i class="fas fa-wallet me-1"></i> <?= $first['metode_bayar'] ?? 'Tunai' ?></span>
                                <?php if(!empty($first['no_wa'])): ?>
                                    <a href="https://wa.me/<?= $first['no_wa'] ?>" target="_blank" class="text-decoration-none">
                                        <span class="badge bg-soft-success text-success border-success small"><i class="fab fa-whatsapp"></i> <?= $first['no_wa'] ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-3 text-center border-end py-3">
                            <button type="button" class="btn btn-outline-navy rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $kode ?>">
                                <i class="fas fa-search-plus me-1"></i> Detail Menu
                            </button>
                        </div>

                        <div class="col-md-4 text-end ps-4">
                            <small class="text-muted d-block small">Total Pembayaran</small>
                            <h4 class="fw-bold text-success mb-2">Rp <?= number_format($total_harga_group, 0, ',', '.') ?></h4>
                            
                            <div class="d-grid gap-2">
                                <?php if ($status_group != 'selesai'): ?>
                                    <a href="<?= base_url('penjual/kirim_notif_wa/'.$first['id_pesanan']) ?>"
                                       class="btn btn-navy rounded-pill fw-bold py-2 shadow-sm">
                                       Siap / Beritahu Pembeli <i class="fas fa-paper-plane ms-1"></i>
                                    </a>
                                    
                                    <a href="<?= base_url('penjual/update_status_group/'.$kode.'/selesai') ?>"
                                       class="btn btn-outline-success rounded-pill fw-bold py-2"
                                       onclick="return confirm('Selesaikan pesanan ini?')">
                                       Selesaikan Saja <i class="fas fa-check-circle ms-1"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-success disabled rounded-pill fw-bold py-2">
                                        Sudah Selesai <i class="fas fa-check-double ms-1"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalDetail<?= $kode ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header bg-navy text-white py-3">
                            <h5 class="modal-title fw-bold">Rincian Pesanan</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4 bg-light">
                            <div class="bg-white p-3 rounded-3 shadow-sm mb-3">
                                <h6 class="fw-bold text-navy mb-0"><?= $namaPembeli ?> (<?= strtoupper($tipe_user) ?>)</h6>
                                <small class="text-muted">Layanan: <?= $is_antar ? "Antar ke " . $first['ruangan'] : "Pickup (Ambil di Kantin)" ?></small>
                                
                                <div class="mt-2 p-2 <?= $jam ? 'bg-soft-danger' : 'bg-soft-info' ?> rounded text-center">
                                    <small class="d-block text-muted"><?= $jam ? 'Rencana Diambil/Diantar Jam:' : 'Kategori:' ?></small>
                                    <strong class="<?= $jam ? 'text-danger' : 'text-info' ?> fs-5"><?= $jam ?? 'PESANAN UMUM' ?></strong>
                                </div>
                            </div>
                            <div class="bg-white rounded-3 shadow-sm p-2">
                                <?php foreach ($items as $item): ?>
                                    <div class="d-flex justify-content-between border-bottom py-2 px-2">
                                        <span><?= $item['nama_menu'] ?> (<?= $item['jumlah'] ?>x)</span>
                                        <span class="fw-bold">Rp <?= number_format($item['total_harga'], 0, ',', '.') ?></span>
                                    </div>
                                <?php endforeach; ?>
                                <div class="d-flex justify-content-between p-2 mt-2">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold text-success fs-5">Rp <?= number_format($total_harga_group, 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; 
        if(!$hasData): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-dashed">
                <p class="text-muted mb-0">Tidak ada pesanan di kategori ini.</p>
            </div>
        <?php endif;
    endif;
} ?>

<style>
    /* Tambahan Style untuk badge Soft Info */
    .bg-soft-info { background-color: #e0f7fa; color: #00838f; }
    .border-info { border: 1px solid #00838f !important; }
    /* ... style lama Anda tetap di sini ... */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; }
    .text-navy { color: #002d5a; }
    .bg-navy { background-color: #002d5a; }
    .btn-navy { background: #002d5a; color: white; border: none; }
    .btn-navy:hover { background: #001a35; color: white; }
    .btn-outline-navy { color: #002d5a; border-color: #002d5a; }
    .btn-outline-navy:hover { background: #002d5a; color: white; }
    .card-pesanan { transition: all 0.2s ease-in-out; background: #fff; }
    .card-pesanan:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,45,90,0.1) !important; }
    .bg-soft-success { background-color: #e8f5e9; color: #2e7d32; }
    .bg-soft-primary { background-color: #e3f2fd; color: #0d6efd; }
    .bg-soft-warning { background-color: #fff3e0; color: #ef6c00; }
    .bg-soft-danger { background-color: #ffebee; }
    .nav-pills .nav-link { color: #002d5a; }
    .nav-pills .nav-link.active { background-color: #002d5a !important; color: white; }
</style>

<?= $this->endSection() ?>