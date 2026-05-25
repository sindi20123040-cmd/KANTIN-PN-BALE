<?php

namespace App\Controllers;

use App\Models\UserModel;

class Admin extends BaseController
{
    protected $db;

public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // UPDATE: Sekarang mengecek role 'koperasi'
    private function proteksi_admin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth'))->send();
        }
        // Jika rolenya bukan koperasi, tendang ke login
        if (session()->get('role') !== 'koperasi') {
            return redirect()->to(base_url('auth'))->send();
        }
    }

public function index()
{
    $this->proteksi_admin();
    $tanggal_sekarang = date('Y-m-d');
    
    // Ambil data transaksi detail untuk tabel interaktif
    $transaksi_detail = $this->db->table('pesanan')
        ->select('pesanan.*, menu.nama_menu, users.nama as nama_stand')
        ->join('menu', 'menu.id_menu = pesanan.id_menu', 'left')
        ->join('users', 'users.id = pesanan.id_penjual', 'left')
        ->where('DATE(pesanan.created_at)', $tanggal_sekarang)
        ->orderBy('pesanan.created_at', 'DESC')
        ->get()->getResultArray();

    $total_kotor = 0;
    $total_komisi = 0;

    foreach ($transaksi_detail as $t) {
        $harga = (float)$t['total_harga'];
        $total_kotor += $harga;
        $total_komisi += ($harga * 0.1);
    }

    $total_bersih = $total_kotor - $total_komisi;

    $grafik = $this->db->query("
        SELECT DATE(created_at) as tgl, SUM(total_harga) as total 
        FROM pesanan 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY tgl ASC
    ")->getResultArray();

    $data = [
        'title'            => 'Dashboard Interaktif',
        'total_kotor'      => $total_kotor,
        'komisi'           => $total_komisi,
        'total_bersih'     => $total_bersih,
        'transaksi_detail' => $transaksi_detail, // Data untuk tabel bawah
        'grafik_data'      => $grafik
    ];

    return view('admin/dashboard_v', $data);
}

    // Fungsi lainnya (users, save, update, laporan) tetap sama, 
    // karena semuanya sudah memanggil $this->proteksi_admin() di baris pertama.
    
public function users()
{
    $this->proteksi_admin();
    $model = new UserModel();
    
    // Ambil semua user tapi exclude role 'karyawan' jika ingin benar-benar hilang
    // Atau ambil semua saja, nanti kita filter di view. 
    // Di sini saya ambil semua agar sinkron dengan findAll() kamu sebelumnya.
    $data['users'] = $model->findAll(); 
    
    $data['title'] = 'Manajemen User';
    
    // Pastikan nama view-nya benar (users_v atau user_v)
    return view('admin/users_v', $data); 
}

public function user_save()
{
    $this->proteksi_admin();
    $model = new UserModel();
    
    // Ambil input role dan pastikan tidak 'karyawan' jika sudah dihapus fiturnya
    $role = strtolower(trim($this->request->getVar('role')));
    
    $data = [
        'nama'     => $this->request->getVar('nama_lengkap'),
        'username' => $this->request->getVar('username'),
        'role'     => $role,
        'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        'no_wa'    => $this->request->getVar('no_wa'),
        'ruangan'  => $this->request->getVar('ruangan'),
    ];
    
    $model->insert($data);
    return redirect()->to(base_url('admin/users'))->with('success', 'User Berhasil Ditambahkan!');
}

public function user_update()
{
    $this->proteksi_admin();
    $model = new UserModel();
    $id = $this->request->getVar('id');
    
    $data = [
        'nama'     => $this->request->getVar('nama_lengkap'),
        'username' => $this->request->getVar('username'),
        'role'     => strtolower(trim($this->request->getVar('role'))),
        'no_wa'    => $this->request->getVar('no_wa'),
        'ruangan'  => $this->request->getVar('ruangan'),
    ];

    // Logika update password jika diisi
    $password = $this->request->getVar('password');
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $model->update($id, $data);
    return redirect()->to(base_url('admin/users'))->with('success', 'Data Berhasil Diperbarui!');
}

public function daftar_penjual()
    {
        $this->proteksi_admin();
        $model = new UserModel();
        
        // Ambil semua user dengan role penjual
        $penjual = $model->where('role', 'penjual')->findAll();

        // Tambahkan data asli (Menu & Terjual) ke setiap penjual
        foreach ($penjual as $key => $p) {
            // Hitung jumlah menu asli
            $penjual[$key]['total_menu'] = $this->db->table('menu')
                ->where('id_penjual', $p['id'])
                ->countAllResults();

            // Hitung total porsi terjual (sum dari kolom jumlah di tabel pesanan)
            $terjual = $this->db->table('pesanan')
                ->where('id_penjual', $p['id'])
                ->selectSum('jumlah')
                ->get()->getRowArray();
            
            $penjual[$key]['total_terjual'] = $terjual['jumlah'] ?? 0;
        }

        $data = [
            'title'   => 'Daftar Stand Penjual',
            'penjual' => $penjual
        ];
        
        return view('admin/penjual_v', $data);
    }

public function detail_penjual($id)
    {
        $this->proteksi_admin();
        $model = new UserModel();

        // 1. Ambil data profil penjual
        $penjual = $model->find($id);
        if (!$penjual) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // 2. Ambil Katalog Menu milik penjual ini
        $katalog_menu = $this->db->table('menu')
            ->where('id_penjual', $id)
            ->get()->getResultArray();

        // 3. Ambil Riwayat Penjualan milik penjual ini (Grup berdasarkan kode_order)
        $riwayat_penjualan = $this->db->table('pesanan')
            ->select('
                pesanan.kode_order, 
                pesanan.nama_pembeli_off, 
                pesanan.created_at, 
                pesanan.status,
                SUM(pesanan.total_harga) as total_akhir
            ')
            ->where('id_penjual', $id)
            ->groupBy('pesanan.kode_order')
            ->orderBy('pesanan.created_at', 'DESC')
            ->get()->getResultArray();

        // 4. Hitung statistik kecil untuk box di bawah foto profil
        $total_menu = count($katalog_menu);
        $total_order = count($riwayat_penjualan);

        $data = [
            'title'             => 'Detail Stand - ' . $penjual['nama'],
            'penjual'           => $penjual,
            'katalog_menu'      => $katalog_menu,
            'riwayat_penjualan' => $riwayat_penjualan,
            'total_menu'        => $total_menu,
            'total_order'       => $total_order
        ];

        return view('admin/detail_penjual_v', $data);
    }

public function laporan()
{
    $this->proteksi_admin();
    $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');

    // Query sesuai kolom asli di DB kamu
    $riwayat_raw = $this->db->table('pesanan') 
        ->select('
            pesanan.kode_order,
            pesanan.nama_pembeli_off,
            pesanan.metode_bayar,
            pesanan.total_harga,
            pesanan.jumlah,
            pesanan.created_at,
            menu.nama_menu,
            users.nama as nama_stand
        ')
        ->join('menu', 'menu.id_menu = pesanan.id_menu', 'left')
        ->join('users', 'users.id = pesanan.id_penjual', 'left')
        ->where('DATE(pesanan.created_at)', $tanggal)
        ->orderBy('pesanan.created_at', 'DESC')
        ->get()->getResultArray();

    // Proses grouping di PHP agar tidak error GROUP BY
    $riwayat = [];
    $omzet = 0; $qris = 0; $tunai = 0;

    foreach ($riwayat_raw as $row) {
        $kode = $row['kode_order'];
        
        if (!isset($riwayat[$kode])) {
            $riwayat[$kode] = [
                'kode_order'   => $kode,
                'nama_pembeli' => $row['nama_pembeli_off'] ?: 'Umum',
                'nama_stand'   => $row['nama_stand'] ?: 'Booth',
                'metode'       => $row['metode_bayar'],
                'waktu'        => $row['created_at'],
                'total_akhir'  => 0,
                'detail_menu'  => []
            ];
        }

        $riwayat[$kode]['total_akhir'] += (float)$row['total_harga'];
        $riwayat[$kode]['detail_menu'][] = $row['nama_menu'] . " (" . $row['jumlah'] . "x)";
        
        // Hitung Statistik
        $harga_item = (float)$row['total_harga'];
        $omzet += $harga_item;
        if (strtolower($row['metode_bayar']) == 'qris') {
            $qris += $harga_item;
        } else {
            $tunai += $harga_item;
        }
    }

    // Gabungkan array menu menjadi string
    foreach ($riwayat as &$r) {
        $r['detail_menu'] = implode(', ', $r['detail_menu']);
    }

    $data = [
        'title'   => 'Laporan Transaksi',
        'riwayat' => $riwayat,
        'tanggal' => $tanggal,
        'omzet'   => $omzet,
        'qris'    => $qris,
        'tunai'   => $tunai,
        'komisi'  => $omzet * 0.1,
    ];

    return view('admin/laporan_v', $data);
}


}