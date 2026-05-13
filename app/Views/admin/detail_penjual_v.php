<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/daftar_penjual') ?>">Daftar Penjual</a></li>
                <li class="breadcrumb-item active text-navy fw-bold"><?= $penjual['nama'] ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($penjual['nama']) ?>&background=002d5a&color=fff&size=128" class="rounded-circle mx-auto mb-3" width="100">
            
            <h4 class="fw-bold text-navy"><?= $penjual['nama'] ?></h4>
            <span class="badge bg-success-subtle text-success rounded-pill px-3 mb-3">Status: Aktif</span>
            
            <div class="text-start mt-3">
                <div class="mb-2">
                    <small class="text-muted d-block">Username</small>
                    <span class="fw-bold">@<?= $penjual['username'] ?></span>
                </div>
                <div class="mb-2">
                    <small class="text-muted d-block">WhatsApp</small>
                    <span class="fw-bold text-success"><i class="fab fa-whatsapp"></i> <?= $penjual['no_wa'] ?></span>
                </div>
            </div>
            
            <hr>
            
            <div class="row text-center">
                <div class="col-6 border-end">
                    <h5 class="fw-bold mb-0"><?= $total_menu ?></h5>
                    <small class="text-muted">Menu</small>
                </div>
                <div class="col-6">
                    <h5 class="fw-bold mb-0 text-primary"><?= $total_order ?></h5>
                    <small class="text-muted">Order</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-navy">📋 Katalog Menu Stand</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (empty($katalog_menu)) : ?>
                        <div class="col-12 py-5 text-center">
                            <i class="fas fa-utensils fa-3x text-light mb-3"></i>
                            <p class="text-muted">Stand ini belum menginput data menu.</p>
                        </div>
                    <?php else : ?>
                    <?php foreach ($katalog_menu as $m) : ?>
                        <div class="col-md-6 mb-3">
                            <div class="p-2 border rounded-3 d-flex align-items-center">
                                <img src="<?= base_url('uploads/' . ($m['gambar'] ?? 'default-menu.jpg')) ?>" 
                                    class="rounded-3 me-3" 
                                    style="width: 60px; height: 60px; object-fit: cover;"
                                    onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($m['nama_menu']) ?>&background=random'">
                                
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-navy"><?= $m['nama_menu'] ?></div>
                                    <div class="text-success small fw-bold">Rp <?= number_format($m['harga'], 0, ',', '.') ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-navy">🕒 Riwayat Penjualan Stand Ini</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small">
                            <tr>
                                <th class="ps-4">TANGGAL</th>
                                <th>PEMBELI</th>
                                <th>TOTAL</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayat_penjualan)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted small">
                                        <i class="fas fa-receipt d-block fa-2x mb-2 text-light"></i>
                                        Belum ada transaksi terekam untuk stand ini.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($riwayat_penjualan as $rp) : ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold"><?= date('d M Y', strtotime($rp['created_at'])) ?></div>
                                            <small class="text-muted"><?= date('H:i', strtotime($rp['created_at'])) ?> WIB</small>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-navy"><?= $rp['nama_pembeli_off'] ?></div>
                                            <small class="text-muted">ID: <?= $rp['kode_order'] ?></small>
                                        </td>
                                        <td class="fw-bold text-navy">
                                            Rp <?= number_format($rp['total_akhir'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <?php if ($rp['status'] == 'selesai') : ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Selesai</span>
                                            <?php else : ?>
                                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3"><?= ucfirst($rp['status']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>