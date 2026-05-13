<?php

namespace App\Controllers;

class Penjual extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

public function proses_kasir()
{
    // 1. Ambil data dari post
    $items = json_decode($this->request->getPost('items'), true);
    $nama_pembeli = $this->request->getPost('nama_pembeli');
    $no_wa_pembeli = $this->request->getPost('no_wa'); // Pastikan di View inputnya name="no_wa"
    $metode_bayar = $this->request->getPost('metode_bayar');
    $no_meja = $this->request->getPost('no_meja');

    if (empty($items)) {
        return redirect()->back()->with('error', 'Keranjang belanja kosong!');
    }

    // 2. Siapkan variabel struk
    $kode_order_baru = 'POS-' . strtoupper(substr(md5(time() . $nama_pembeli), 0, 6));
    $waktu_sekarang = date('Y-m-d H:i:s');
    $rincian_menu_wa = ""; 
    $total_akhir = 0;

    // 3. Simpan ke database (Looping)
    foreach ($items as $item) {
        $subtotal = (int)$item['harga'] * (int)$item['qty'];
        $total_akhir += $subtotal;
        
        // Gabungkan teks menu untuk WA
        $rincian_menu_wa .= "• " . $item['nama'] . " (" . $item['qty'] . "x) - Rp " . number_format($subtotal, 0, ',', '.') . "\n";

        $data = [
            'kode_order'         => $kode_order_baru,
            'id_penjual'         => session()->get('id_penjual') ?? session()->get('id'),
            'id_menu'            => $item['id'],
            'nama_pembeli_off'   => $nama_pembeli,
            'no_meja'            => $no_meja,
            'no_wa'              => $no_wa_pembeli,
            'jumlah'             => $item['qty'],
            'total_harga'        => $subtotal,
            'metode_bayar'       => $metode_bayar,
            'status'             => 'proses',
            'created_at'         => $waktu_sekarang
        ];
        $this->db->table('pesanan')->insert($data);
    }

    // 4. Kirim Struk Otomatis via Fonnte
    if (!empty($no_wa_pembeli)) {
        $pesan_wa = "*🧾 STRUK PEMBAYARAN KANTIN*\n";
        $pesan_wa .= "=============================\n";
        $pesan_wa .= "🗓️ Tgl    : " . date('d/m/Y H:i', strtotime($waktu_sekarang)) . "\n";
        $pesan_wa .= "🆔 Kode   : *$kode_order_baru*\n";
        $pesan_wa .= "👤 Nama   : *$nama_pembeli*\n";
        $pesan_wa .= "📍 Meja   : " . ($no_meja ?: '-') . "\n";
        $pesan_wa .= "=============================\n";
        $pesan_wa .= "*DETAIL PESANAN:*\n";
        $pesan_wa .= $rincian_menu_wa; // Menu-menu yang sudah digabung di loop tadi
        $pesan_wa .= "-----------------------------\n";
        $pesan_wa .= "💰 *TOTAL: Rp " . number_format($total_akhir, 0, ',', '.') . "*\n";
        $pesan_wa .= "💳 Bayar  : " . $metode_bayar . "\n";
        $pesan_wa .= "=============================\n\n";
        $pesan_wa .= "_Terima kasih! Pesanan Anda sedang diproses. Mohon ditunggu ya._ ✨";

        // Jalankan pengiriman
        $this->kirimFonnte($no_wa_pembeli, $pesan_wa);
    }

    return redirect()->to('penjual/pesanan')->with('success', 'Pesanan Berhasil Disimpan & Struk WA Terkirim!');
}

// Fungsi Fonnte sesuai token yang kamu kasih
private function kirimFonnte($nomor, $pesan)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'target' => $nomor,
            'message' => $pesan,
            'countryCode' => '62', 
        ),
        CURLOPT_HTTPHEADER => array(
            'Authorization: 3JBmVfmVZbJuyPS91L9N' // Token kamu
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}
// PASTIKAN FUNGSI INI ADA DI BAWAH PROSES_KASIR

public function kirim_notif_wa($id_pesanan)
    {
      $pesanan = $this->db->table('pesanan')->where('id_pesanan', $id_pesanan)->get()->getRowArray();

    if ($pesanan) {
            // Mengambil nomor WA dari kolom 'no_wa' sesuai logic proses_kasir Anda
            $nomor = $pesanan['no_wa']; 
            $menu  = $pesanan['nama_menu'] ?? 'Pesanan Anda';

            if (!empty($nomor)) {
                $pesan_wa = "Halo! *{$menu}* di Kantin sudah selesai. Silakan diambil ya! 🙏";
                $this->kirimFonnte($nomor, $pesan_wa);
                return redirect()->back()->with('success', 'Notifikasi WhatsApp berhasil dikirim!');
            }
        }
        return redirect()->back()->with('error', 'Gagal mengirim WA. Nomor tidak ditemukan.');
    }

public function index()
{
    $penjualId = session()->get('id');
    $hariIni   = date('Y-m-d');
    $bulanIni  = date('Y-m');

    // 1. Omzet (Kotor)
    $kotor_hari_ini = $this->db->table('pesanan')
        ->selectSum('total_harga')
        ->where(['id_penjual' => $penjualId, 'status' => 'selesai'])
        ->like('created_at', $hariIni, 'after')
        ->get()->getRow()->total_harga ?? 0;

    $kotor_bulan_ini = $this->db->table('pesanan')
        ->selectSum('total_harga')
        ->where(['id_penjual' => $penjualId, 'status' => 'selesai'])
        ->like('created_at', $bulanIni, 'after')
        ->get()->getRow()->total_harga ?? 0;

    // 2. Pendapatan Bersih (Setelah Potongan Kantin 10%)
    // Rumus: Omzet - (Omzet * 0.1)
    $bersih_hari_ini = $kotor_hari_ini - ($kotor_hari_ini * 0.10);
    $bersih_bulan_ini = $kotor_bulan_ini - ($kotor_bulan_ini * 0.10);

    $data = [
        'kotor_hari_ini'   => $kotor_hari_ini,
        'kotor_bulan_ini'  => $kotor_bulan_ini,
        'bersih_hari_ini'  => $bersih_hari_ini,
        'bersih_bulan_ini' => $bersih_bulan_ini,
        'title'            => 'Dashboard Penjual'
    ];

    return view('penjual/dashboard_v', $data);
}

    public function kasir()
    {
        $id_penjual = session()->get('id');
        $menu = $this->db->table('menu')->where('id_penjual', $id_penjual)->get()->getResultArray();

        $data = [
            'title' => 'Kasir POS',
            'menu'  => $menu
        ];
        return view('penjual/kasir_v', $data);
    }

    public function menu()
    {
        $id_penjual = session()->get('id');
        $daftar_menu = $this->db->table('menu')->where('id_penjual', $id_penjual)->get()->getResultArray();

        $data = [
            'title' => 'Menu Saya',
            'menu'  => $daftar_menu
        ];
        return view('penjual/menu_v', $data);
    }

public function pesanan()
{
    $penjualId = session()->get('id');
    
    // Kita JOIN ke tabel menu agar nama makanannya terbaca
    $data['pesanan'] = $this->db->table('pesanan')
        ->select('pesanan.*, menu.nama_menu')
        ->join('menu', 'menu.id_menu = pesanan.id_menu', 'left')
        ->where('pesanan.id_penjual', $penjualId)
        ->orderBy('pesanan.created_at', 'DESC')
        ->where('status !=', 'selesai')
        ->orderBy('jam_pickup', 'ASC')
        ->get()->getResultArray();

    return view('penjual/pesanan_v', $data); 
}

// Contoh logic di Controller Penjual
public function riwayat()
{
    $id_penjual = session()->get('id');
    $tgl = $this->request->getGet('tanggal') ?? date('Y-m-d');
    
    // Ambil data dari database
    $riwayat = $this->db->table('pesanan')
        ->where('id_penjual', $id_penjual)
        ->where('status', 'selesai')
        ->where('DATE(created_at)', $tgl)
        ->orderBy('created_at', 'DESC')
        ->get()->getResultArray();

    // Hitung total buat ditampilin di atas
    $total_pendapatan = 0;
    foreach($riwayat as $r) {
        $total_pendapatan += $r['pendapatan_penjual'] ?? $r['total_harga'] ?? 0;
    }

    // KIRIM SEMUA VARIABEL INI KE VIEW
    return view('penjual/riwayat_v', [
        'riwayat'          => $riwayat,
        'tanggal_filter'   => $tgl,
        'total_pendapatan' => $total_pendapatan,
        'total_pesanan'    => count($riwayat)
    ]);
}

    // --- FUNGSI PROSES DATA ---
public function menu_simpan()
    {
        // 1. Ambil file foto dari form
        $foto = $this->request->getFile('foto');
        
        // 2. Cek apakah ada foto yang diupload
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName(); // Buat nama random biar gak bentrok
            $foto->move(FCPATH . 'uploads/menu', $namaFoto); // Pindahkan ke folder uploads
        } else {
            $namaFoto = 'default.jpg'; // Jika gagal/tidak upload, pakai default
        }

        // 3. Simpan ke database (Sekarang sudah ada kategori)
        $this->db->table('menu')->insert([
            'id_penjual' => session()->get('id'),
            'nama_menu'  => $this->request->getPost('nama_menu'),
            'harga'      => $this->request->getPost('harga'),
            'kategori'   => $this->request->getPost('kategori'), 
            'foto'       => $namaFoto,
            'stok'       => 'tersedia'
        ]);

        return redirect()->to(base_url('penjual/menu'))->with('success', 'Menu berhasil disimpan!');
    }

public function menu_delete($id) 
    {
        $menu = $this->db->table('menu')->where('id_menu', $id)->get()->getRowArray();
        if ($menu && $menu['foto'] != 'default.jpg') {
            @unlink(FCPATH . 'uploads/menu/' . $menu['foto']);
        }
        $this->db->table('menu')->delete(['id_menu' => $id]);
        return redirect()->to(base_url('penjual/menu'))->with('success', 'Menu dihapus');
    }


//update status
public function update_status($id, $status)
{
    // Cek dulu apakah nama kolomnya 'id' atau 'id_transaksi'
    // Kita coba update berdasarkan 'id_transaksi' sesuai error sebelumnya
    $update = $this->db->table('transaksi')
        ->where('id_transaksi', $id) 
        ->update(['status' => $status]);

    if ($update) {
        session()->setFlashdata('success', 'Pesanan berhasil diupdate ke: ' . $status);
    } else {
        session()->setFlashdata('error', 'Gagal update status.');
    }

    return redirect()->to(base_url('penjual/pesanan'));
}
public function update_status_group($kode_order, $status)
{
    $penjualId = session()->get('id');

    // Langsung update database, ubah status pesanan yang kodenya sama
    $this->db->table('pesanan')
        ->where('kode_order', $kode_order)
        ->where('id_penjual', $penjualId)
        ->update(['status' => $status]); // Status berubah jadi 'selesai'

    // Buat notifikasi sukses
    session()->setFlashdata('success', 'Mantap! Pesanan diselesaikan, pendapatan sudah masuk ke Dashboard.');
    
    // Kembalikan ke halaman pesanan
    return redirect()->to(base_url('penjual/pesanan'));
}
    
public function logout()
{
    // Hapus semua data sesi (keluar dari akun)
    session()->destroy();
    
    // Arahkan kembali ke halaman paling depan (login/beranda tamu)
    return redirect()->to(base_url('/')); 
}

// app/Controllers/Penjual.php

public function profil()
{
    $db = \Config\Database::connect();
    $id = session()->get('id');
    
    // Proteksi: Jika bukan penjual, tendang keluar
    if (session()->get('role') !== 'penjual') {
        return redirect()->to(base_url('login'));
    }

    $user = $db->table('users')->where('id', $id)->get()->getRowArray();

    $data = [
        'title' => 'Profil Stand',
        'user'  => $user
    ];
    
    // Pastikan view-nya benar mengarah ke penjual/profil_v
    return view('penjual/profil_v', $data);
}

public function update_profil()
{
    $id = session()->get('id');
    $fileFoto = $this->request->getFile('foto_tenant');

    // Ambil data input teks
    $data = [
        'nama'    => $this->request->getPost('nama'),
        'no_wa'   => $this->request->getPost('no_wa'),
        'ruangan' => $this->request->getPost('ruangan'),
    ];

    // Logika Ganti Password
    $password = $this->request->getPost('password');
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // Logika Upload Foto Tenant
    if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
        $namaFoto = $fileFoto->getRandomName();
        $fileFoto->move('uploads/tenant/', $namaFoto);
        
        // Hapus foto lama jika ada dan bukan default
        $userLama = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        if ($userLama['foto_tenant'] != 'default.jpg' && file_exists('uploads/tenant/' . $userLama['foto_tenant'])) {
            @unlink('uploads/tenant/' . $userLama['foto_tenant']);
        }

        $data['foto_tenant'] = $namaFoto;
    }

    $this->db->table('users')->where('id', $id)->update($data);
    return redirect()->back()->with('success', 'Profil Stand berhasil diperbarui!');
}
}

