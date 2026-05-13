<?= $this->extend('layout_penjual') ?>

<?= $this->section('content_penjual') ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            
            <div class="mb-4 d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Pengaturan Profil Stand</h4>
                    <p class="text-muted small mb-0">Informasi ini akan dilihat oleh pembeli di aplikasi katalog.</p>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('penjual/update_profil') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <span class="text-uppercase fw-bold text-navy small tracking-wider">Identitas Visual & Stand</span>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="row align-items-center mb-5">
                            <div class="col-auto">
                                <div class="position-relative">
                                    <img src="<?= base_url('uploads/tenant/' . ($user['foto_tenant'] ?? 'default.jpg')) ?>" 
                                         id="preview" class="rounded-4 shadow-sm border" 
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                    <label for="foto_tenant" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 rounded-circle shadow" style="transform: translate(25%, 25%); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-camera fa-xs"></i>
                                    </label>
                                    <input type="file" name="foto_tenant" id="foto_tenant" class="d-none" onchange="previewImg(event)">
                                </div>
                            </div>
                            <div class="col">
                                <h6 class="fw-bold mb-1">Logo / Foto Stand</h6>
                                <p class="text-muted small mb-0">Klik ikon kamera untuk mengubah foto stand Anda. Disarankan rasio 1:1.</p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nama Stand</label>
                                <input type="text" name="nama" class="form-control custom-input" value="<?= $user['nama'] ?? '' ?>" placeholder="Contoh: Bakso Pak Kumis" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nomor WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted small">+62</span>
                                    <input type="text" name="no_wa" class="form-control custom-input border-start-0 ps-0" value="<?= $user['no_wa'] ?? '' ?>" placeholder="8123456789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Lokasi / Nomor Stand</label>
                                <input type="text" name="ruangan" class="form-control custom-input" value="<?= $user['ruangan'] ?? '' ?>" placeholder="Contoh: Stand No. 05">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Username (Tetap)</label>
                                <input type="text" class="form-control custom-input bg-light" value="<?= $user['username'] ?? '' ?>" readonly>
                            </div>
                        </div>

                        <hr class="my-5 opacity-50">

                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-danger">Ganti Kata Sandi</label>
                                <div class="p-3 bg-light rounded-3">
                                    <input type="password" name="password" class="form-control custom-input bg-white" placeholder="Masukkan password baru jika ingin diubah">
                                    <p class="form-text mt-2 mb-0" style="font-size: 11px;">Biarkan kosong jika tidak ingin mengubah password keamanan Anda.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-5">
                            <button type="reset" class="btn btn-light px-5 py-2 fw-semibold rounded-3 border">Batal</button>
                            <button type="submit" class="btn btn-dark px-5 py-2 fw-semibold rounded-3 shadow">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-light p-3 rounded-circle me-3 text-navy">
                        <i class="fas fa-handshake fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Status Kemitraan: <span class="text-success">Aktif</span></h6>
                        <p class="text-muted small mb-0">Stand Anda terverifikasi sebagai mitra Kantin PN Bale Bandung.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .custom-input {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 14px;
        transition: all 0.2s;
    }
    .custom-input:focus {
        border-color: var(--navy);
        box-shadow: 0 0 0 3px rgba(0, 45, 90, 0.1);
    }
    .tracking-wider { letter-spacing: 0.08em; }
    .btn-dark { background-color: #1a1a1a; border: none; }
    .btn-dark:hover { background-color: #000; }
    .text-navy { color: #002d5a; }
</style>

<script>
    function previewImg(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<?= $this->endSection() ?>