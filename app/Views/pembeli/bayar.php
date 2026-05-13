<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Kantin PN Bale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
<script type="text/javascript"
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="Mid-client-FSb4lL2tbqnCCG3Y"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 text-center">
            <div class="card shadow-sm p-4">
                <h4 class="fw-bold">Menunggu Pembayaran</h4>
                <p class="text-muted small">Pesanan: <?= $kode_order ?></p>
                
                <div id="loading-animation" class="my-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2">Menyiapkan jendela QRIS...</p>
                </div>

                <button id="pay-button" class="btn btn-primary w-100 fw-bold py-2" style="display: none;">
                    KLIK DI SINI UNTUK BAYAR
                </button>

                <div class="mt-4">
                    <a href="<?= base_url('katalog') ?>" class="text-decoration-none small text-muted">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    // Fungsi untuk memanggil popup Midtrans
    function launchSnap() {
        // Cek apakah variabel snapToken ada isinya
        var token = '<?= $snapToken ?>';
        
        if (!token) {
            alert('Error: Snap Token tidak ditemukan!');
            return;
        }

        window.snap.pay(token, {
            onSuccess: function(result) {
                alert("Pembayaran Berhasil!");
                window.location.href = "<?= base_url('katalog') ?>";
            },
            onPending: function(result) {
                alert("Menunggu pembayaran...");
                window.location.href = "<?= base_url('katalog') ?>";
            },
            onError: function(result) {
                alert("Pembayaran Gagal!");
                document.getElementById('pay-button').style.display = 'block';
            },
            onClose: function() {
                alert('Anda menutup jendela pembayaran.');
                // Munculkan tombol bayar manual jika popup ditutup
                document.getElementById('pay-button').style.display = 'block';
                document.getElementById('loading-animation').style.display = 'none';
            }
        });
    }

    // Jalankan otomatis saat halaman selesai dimuat
    window.onload = function() {
        launchSnap();
    };

    // Fungsi tombol jika diklik manual
    document.getElementById('pay-button').onclick = function() {
        launchSnap();
    };
</script>

</body>
</html>