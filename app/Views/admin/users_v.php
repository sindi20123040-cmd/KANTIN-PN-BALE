<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .text-navy { color: #002d5a !important; }
    .bg-navy { background-color: #002d5a !important; color: white !important; }
    
    /* Card Styling */
    .card-stats { border: none; border-radius: 12px; transition: 0.3s; border-left: 5px solid #002d5a; background: white; }
    
    /* Filter Button */
    .btn-filter { border-radius: 20px; padding: 8px 20px; font-weight: 500; transition: 0.3s; border: 1px solid #ddd; background: white; color: #666; }
    .btn-filter.active { background: #002d5a; color: white; border-color: #002d5a; }

    /* Table Styling */
    .table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .user-avatar { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; }
    
    /* Badge Styling */
    .badge-role { border-radius: 6px; padding: 5px 12px; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .bg-role-admin { background-color: rgba(0, 45, 90, 0.1); color: #002d5a; }
    .bg-role-penjual { background-color: rgba(26, 188, 156, 0.1); color: #1abc9c; }

    .btn-action { width: 35px; height: 35px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; transition: 0.2s; border: none; text-decoration: none; }
    .btn-edit { background: rgba(52, 152, 219, 0.1); color: #3498db; }
    .btn-delete { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }
    .btn-edit:hover { background: #3498db; color: white; }
    .btn-delete:hover { background: #e74c3c; color: white; }
</style>

<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h4 class="fw-bold text-navy mb-0">Manajemen Pengguna</h4>
            <p class="text-muted small">Kelola data administrator dan pemilik stand kantin.</p>
        </div>
        <div class="col-auto">
            <button class="btn bg-navy px-4 rounded-pill shadow-sm text-white fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus-circle me-2"></i> Registrasi Baru
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center text-md-start">
        <div class="col-md-6">
            <div class="card card-stats shadow-sm p-3 border-0 border-start border-5 border-primary">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-light rounded-3 me-3 text-navy"><i class="fas fa-user-shield fa-lg"></i></div>
                    <div>
                        <div class="text-muted small fw-bold">PENGELOLA</div>
                        <div class="h5 fw-bold mb-0 text-navy">Admin Koperasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-stats shadow-sm p-3 border-0 border-start border-5" style="border-left-color: #1abc9c !important;">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-light rounded-3 me-3 text-teal"><i class="fas fa-store fa-lg" style="color: #1abc9c;"></i></div>
                    <div>
                        <div class="text-muted small fw-bold">PARTNER</div>
                        <div class="h5 fw-bold mb-0 text-navy">Pemilik Stand</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 d-flex gap-2 bg-white p-2 rounded-pill d-inline-flex shadow-sm border">
        <button class="btn-filter active border-0" id="filter-all">Semua Data</button>
        <button class="btn-filter border-0" id="filter-penjual">Stand Kantin</button>
        <button class="btn-filter border-0" id="filter-admin">Admin</button>
    </div>

    <div class="table-container border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th class="ps-0 py-3">Nama Identitas / Lokasi</th>
                        <th>Username</th>
                        <th>Status Akses</th>
                        <th>WhatsApp</th>
                        <th class="text-end px-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <?php if($u['role'] !== 'karyawan'): ?>
                    <tr class="user-row" data-role="<?= $u['role'] ?>">
                        <td class="ps-0">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3" style="background-color: <?= $u['role'] == 'admin' ? '#002d5a' : '#1abc9c' ?>;">
                                    <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-navy"><?= $u['nama'] ?></div>
                                    <div class="text-muted small">
                                        <i class="fas fa-map-marker-alt me-1"></i> <?= !empty($u['ruangan']) ? $u['ruangan'] : 'Lokasi tidak diatur' ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-medium">@<?= $u['username'] ?></td>
                        <td>
                            <span class="badge-role <?= $u['role'] == 'admin' ? 'bg-role-admin' : 'bg-role-penjual' ?>">
                                <i class="fas <?= $u['role'] == 'admin' ? 'fa-shield-alt' : 'fa-store' ?> me-1"></i> <?= $u['role'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="https://wa.me/<?= $u['no_wa'] ?>" target="_blank" class="text-decoration-none text-muted small">
                                <i class="fab fa-whatsapp text-success me-1"></i> <?= $u['no_wa'] ?>
                            </a>
                        </td>
                        <td class="text-end px-3">
                            <button class="btn-action btn-edit btn-edit-user" 
                                data-id="<?= $u['id'] ?>"
                                data-nama="<?= $u['nama'] ?>"
                                data-username="<?= $u['username'] ?>"
                                data-role="<?= $u['role'] ?>"
                                data-wa="<?= $u['no_wa'] ?>"
                                data-ruangan="<?= $u['ruangan'] ?>">
                                <i class="fas fa-pen fa-xs"></i>
                            </button>
                            <a href="<?= base_url('admin/user_delete/'.$u['id']) ?>" class="btn-action btn-delete" onclick="return confirm('Hapus data ini secara permanen?')">
                                <i class="fas fa-trash-alt fa-xs"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold text-navy">Registrasi Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/user_save') ?>" method="post">
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy">Nama Identitas</label>
                        <input type="text" name="nama_lengkap" class="form-control rounded-3" placeholder="Contoh: Stand Kopi Jati / Nama Admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy">Username Login</label>
                        <input type="text" name="username" class="form-control rounded-3" placeholder="Gunakan huruf kecil & angka" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy">Tipe Akses</label>
                        <select name="role" class="form-select rounded-3">
                            <option value="penjual">Pemilik Stand (Merchant)</option>
                            <option value="admin">Administrator (Koperasi)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy">Nomor WhatsApp Aktif</label>
                        <input type="number" name="no_wa" class="form-control rounded-3" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy">Nomor Stand / Lokasi</label>
                        <input type="text" name="ruangan" class="form-control rounded-3" placeholder="Contoh: Stand No. 05 / Lantai Dasar">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy">Password Login</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="submit" class="btn bg-navy rounded-pill w-100 text-white fw-bold py-2 shadow">Simpan & Daftarkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold text-navy">Perbarui Data Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/user_update') ?>" method="post">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy text-uppercase">Nama Identitas</label>
                        <input type="text" name="nama_lengkap" id="edit-nama" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy text-uppercase">Username</label>
                        <input type="text" name="username" id="edit-username" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy text-uppercase">Tipe Akses</label>
                        <select name="role" id="edit-role" class="form-select rounded-3">
                            <option value="penjual">Pemilik Stand (Merchant)</option>
                            <option value="admin">Administrator (Koperasi)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy text-uppercase">Nomor WhatsApp</label>
                        <input type="number" name="no_wa" id="edit-wa" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-navy text-uppercase">Lokasi Stand</label>
                        <input type="text" name="ruangan" id="edit-ruangan" class="form-control rounded-3">
                    </div>
                    <div class="mb-3 p-3 bg-light rounded-3">
                        <label class="form-label small fw-bold text-danger d-block mb-1">Ganti Password?</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Isi hanya jika ingin ganti password">
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="submit" class="btn bg-navy rounded-pill w-100 text-white fw-bold py-2 shadow">Update Data Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Logika Filter Tabel
    document.getElementById('filter-all').onclick = () => filterTable('all');
    document.getElementById('filter-penjual').onclick = () => filterTable('penjual');
    document.getElementById('filter-admin').onclick = () => filterTable('admin');

    function filterTable(role) {
        document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
        document.getElementById('filter-' + role).classList.add('active');
        
        document.querySelectorAll('.user-row').forEach(row => {
            row.style.display = (role === 'all' || row.dataset.role === role) ? '' : 'none';
        });
    }

    // Logika Trigger Modal Edit (Mengisi data otomatis)
    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.onclick = function() {
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-nama').value = this.dataset.nama;
            document.getElementById('edit-username').value = this.dataset.username;
            document.getElementById('edit-role').value = this.dataset.role;
            document.getElementById('edit-wa').value = this.dataset.wa;
            document.getElementById('edit-ruangan').value = this.dataset.ruangan;
            
            var editModal = new bootstrap.Modal(document.getElementById('modalEdit'));
            editModal.show();
        }
    });
</script>
<?= $this->endSection() ?>