<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .card-main { border: none; border-radius: 20px; color: white; padding: 30px; position: relative; overflow: hidden; transition: 0.3s; cursor: pointer; }
    .card-main:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
    
    .bg-gradient-kotor { background: linear-gradient(135deg, #002d5a 0%, #0056b3 100%); }
    .bg-gradient-komisi { background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); }

    .label-stats { font-size: 0.9rem; font-weight: 500; opacity: 0.8; text-transform: uppercase; }
    .value-stats { font-size: 2.2rem; font-weight: 700; }
    
    .chart-box { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); height: 350px; }
    
    /* Style Tabel Detail */
    .detail-box { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 25px; display: none; } /* Hidden by default */
    .table-custom thead { background-color: #002d5a; color: white; }
</style>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark">Dashboard Analistik</h3>
            <p class="text-muted small">Klik pada kartu pendapatan untuk melihat rincian transaksi.</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card card-main bg-gradient-kotor shadow" id="btnShowDetail">
                <div class="label-stats">Total Omzet Kotor (Klik Detail)</div>
                <div class="value-stats">Rp <?= number_format($total_kotor, 0, ',', '.') ?></div>
                <i class="fas fa-eye position-absolute" style="right: 20px; top: 20px; opacity: 0.5;"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-main bg-gradient-komisi shadow">
                <div class="label-stats">Komisi Harian (10%)</div>
                <div class="value-stats">Rp <?= number_format($komisi, 0, ',', '.') ?></div>
                <i class="fas fa-percentage position-absolute" style="right: 20px; top: 20px; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="chart-box">
                <h6 class="fw-bold mb-3">Tren Penjualan Mingguan</h6>
                <canvas id="mainChart"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 text-center">
                <h6 class="text-muted fw-bold small mb-2">Pemasukan Bersih</h6>
                <h2 class="fw-bold text-success mb-4">Rp <?= number_format($total_bersih, 0, ',', '.') ?></h2>
                <div class="p-3 bg-light rounded-3 mt-auto">
                    <small class="text-muted">Gunakan data ini untuk rekonsiliasi kas harian.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="detail-box" id="detailTransaksi">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0 text-navy">Rincian Transaksi Hari Ini</h5>
            <button class="btn btn-sm btn-danger rounded-pill px-3" id="btnCloseDetail">Tutup</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-custom">
                <thead>
                    <tr>
                        <th class="rounded-start">Waktu</th>
                        <th>Stand / Penjual</th>
                        <th>Pesanan</th>
                        <th>Metode</th>
                        <th class="text-end rounded-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($transaksi_detail)): ?>
                        <tr><td colspan="5" class="text-center py-4">Belum ada transaksi hari ini.</td></tr>
                    <?php else: ?>
                        <?php foreach($transaksi_detail as $td): ?>
                        <tr>
                            <td><?= date('H:i', strtotime($td['created_at'])) ?></td>
                            <td class="fw-bold text-navy"><?= $td['nama_stand'] ?></td>
                            <td><?= $td['nama_menu'] ?> (<?= $td['jumlah'] ?>x)</td>
                            <td><span class="badge bg-light text-dark border"><?= $td['metode_bayar'] ?></span></td>
                            <td class="text-end fw-bold">Rp <?= number_format($td['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Fitur Klik Tampil Detail
    const btnShow = document.getElementById('btnShowDetail');
    const btnClose = document.getElementById('btnCloseDetail');
    const detailBox = document.getElementById('detailTransaksi');

    btnShow.addEventListener('click', function() {
        detailBox.style.display = 'block';
        detailBox.scrollIntoView({ behavior: 'smooth' });
    });

    btnClose.addEventListener('click', function() {
        detailBox.style.display = 'none';
    });

    // Grafik
    const ctx = document.getElementById('mainChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: [<?php foreach($grafik_data as $g) echo '"'.date('d M', strtotime($g['tgl'])).'",'; ?>],
            datasets: [{
                label: 'Omzet',
                data: [<?php foreach($grafik_data as $g) echo $g['total'].','; ?>],
                borderColor: '#002d5a',
                backgroundColor: 'rgba(0, 45, 90, 0.05)',
                borderWidth: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
</script>
<?= $this->endSection() ?>