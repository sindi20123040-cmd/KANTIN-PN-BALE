<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
    .text-navy { color: #002d5a !important; }
    .bg-navy { background-color: #002d5a !important; }
    .card-stat { border: none; border-radius: 15px; background: white; transition: 0.3s; }
    .table-custom thead { background: #002d5a; color: white; }
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-7">
            <h3 class="fw-bold text-navy">📊 LAPORAN KANTIN</h3>
            <p class="text-muted">Tanggal: <b><?= date('d/m/Y', strtotime($tanggal)) ?></b></p>
        </div>
        <div class="col-md-5">
            <form action="" method="get" class="d-flex gap-2">
                <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
                <button type="submit" class="btn text-white bg-navy px-4">Filter</button>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card-stat shadow-sm p-3 border-bottom border-primary border-5">
                <small class="text-muted fw-bold">TOTAL OMZET KOTOR HARIAN
                </small>
                <h4 class="fw-bold text-navy mb-0">Rp <?= number_format($omzet, 0, ',', '.') ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat shadow-sm p-3 border-bottom border-info border-5">
                <small class="text-muted fw-bold">QRIS</small>
                <h4 class="fw-bold text-info mb-0">Rp <?= number_format($qris, 0, ',', '.') ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat shadow-sm p-3 border-bottom border-success border-5">
                <small class="text-muted fw-bold">TUNAI</small>
                <h4 class="fw-bold text-success mb-0">Rp <?= number_format($tunai, 0, ',', '.') ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat shadow-sm p-3 border-bottom border-danger border-5">
                <small class="text-muted fw-bold">KOMISI HARIAN(10%)</small>
                <h4 class="fw-bold text-danger mb-0">Rp <?= number_format($komisi, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-custom">
                <thead>
                    <tr>
                        <th class="p-3">Waktu / Kode</th>
                        <th>Pembeli</th>
                        <th>Stand</th>
                        <th>Detail Pesanan</th>
                        <th>Metode</th>
                        <th class="text-end p-3">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($riwayat)): ?>
                        <tr><td colspan="6" class="text-center py-5">Tidak ada transaksi ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach($riwayat as $r): ?>
                        <tr>
                            <td class="p-3">
                                <div class="fw-bold text-navy"><?= date('H:i', strtotime($r['waktu'])) ?></div>
                                <small class="text-muted"><?= $r['kode_order'] ?></small>
                            </td>
                            <td><div class="fw-bold"><?= $r['nama_pembeli'] ?></div></td>
                            <td><span class="badge bg-light text-navy border"><?= $r['nama_stand'] ?></span></td>
                            <td><small class="fw-semibold text-dark"><?= $r['detail_menu'] ?></small></td>
                            <td>
                                <span class="badge bg-warning-subtle text-warning border text-uppercase">
                                    <?= $r['metode'] ?>
                                </span>
                            </td>
                            <td class="fw-bold text-end p-3 text-navy">
                                Rp <?= number_format($r['total_akhir'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>