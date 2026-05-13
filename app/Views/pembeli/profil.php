<?= $this->extend('layout_pembeli') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-5">
    <div class="col-md-6">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success border-0 shadow-sm mb-3"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-navy text-white p-4 text-center">
                <div class="avatar-large mx-auto mb-3"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                <h4 class="fw-bold mb-0"><?= $user['nama'] ?></h4>
                <small class="opacity-75">Karyawan PN Bale Bandung</small>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('katalog/update_profil') ?>" method="post">
                    <?= csrf_field() ?> <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Username</label>
                        <input type="text" class="form-control bg-light border-0" value="<?= $user['username'] ?>" readonly style="cursor: not-allowed;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Ruangan Kerja</label>
                        <input type="text" name="ruangan" class="form-control border-2" value="<?= $user['ruangan'] ?? '' ?>" placeholder="Contoh: Ruang Arsip / Hakim" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Password Baru</label>
                        <input type="password" name="password" class="form-control border-2" placeholder="Kosongkan jika tidak ingin ganti">
                        <div class="form-text mt-2" style="font-size: 0.75rem;">Gunakan kombinasi yang kuat untuk keamanan akun Anda.</div>
                    </div>

                    <button type="submit" class="btn btn-navy w-100 py-2 fw-bold rounded-pill text-white shadow">
                        Update Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-navy, .btn-navy { background: #002d5a; border: none; }
    .btn-navy:hover { background: #001f3f; }
    .avatar-large { 
        width: 80px; 
        height: 80px; 
        background: white; 
        color: #002d5a; 
        border-radius: 50%; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 2rem; 
        font-weight: bold; 
        border: 4px solid #d4af37; /* Mengganti var gold dengan hex jika belum ada */
    }
    .form-control:focus {
        border-color: #002d5a;
        box-shadow: none;
    }
</style>
<?= $this->endSection() ?>