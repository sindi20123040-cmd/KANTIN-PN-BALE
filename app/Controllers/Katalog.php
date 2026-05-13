<?php

namespace App\Controllers;

// Memanggil file loader utama milik Midtrans
require_once ROOTPATH . 'vendor/midtrans/midtrans-php/Midtrans.php';

use Midtrans\Config;
use Midtrans\Snap;

class Katalog extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['url', 'form']);

        // Konfigurasi Midtrans (Sandbox Mode)
        Config::$serverKey = 'Mid-server-4QkvVnR6XVXrT4noCD3GP52h'; 
        Config::$isProduction = false; 
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $userId = session()->get('id');
        $data['user'] = $userId ? $this->db->table('users')->where('id', $userId)->get()->getRowArray() : null;
        $data['daftar_stand'] = $this->db->table('users')->select('id, nama, ruangan, foto_tenant, no_wa')->where('role', 'penjual')->get()->getResultArray();
        $data['title'] = "Katalog Stand Kantin";
        return view('pembeli/daftar_stand', $data);
    }

    public function menu($id_penjual)
    {
        $stand = $this->db->table('users')->where('id', $id_penjual)->get()->getRowArray();
        if (!$stand) return redirect()->to(base_url('katalog'))->with('error', 'Stand tidak ditemukan.');
        $data['stand'] = $stand;
        $data['menu'] = $this->db->table('menu')->where('id_penjual', $id_penjual)->get()->getResultArray();
        $data['title'] = "Menu " . $stand['nama'];
        return view('pembeli/daftar_menu', $data);
    }

    public function tambah_keranjang()
    {
        $pembeliId = session()->get('id') ?? 0;
        $id_menu = $this->request->getPost('id_menu');
        $jumlah = $this->request->getPost('jumlah');
        if (!$id_menu || $jumlah < 1) return redirect()->back()->with('error', 'Data tidak valid.');
        $existing = $this->db->table('keranjang')->where(['id_pembeli' => $pembeliId, 'id_menu' => $id_menu])->get()->getRowArray();
        if ($existing) {
            $this->db->table('keranjang')->where('id_keranjang', $existing['id_keranjang'])->update(['jumlah' => $existing['jumlah'] + $jumlah]);
        } else {
            $this->db->table('keranjang')->insert(['id_pembeli' => $pembeliId, 'id_menu' => $id_menu, 'jumlah' => $jumlah, 'created_at' => date('Y-m-d H:i:s')]);
        }
        return redirect()->back()->with('success', 'Berhasil masuk keranjang!');
    }

    public function keranjang()
    {
        $pembeliId = session()->get('id') ?? 0;
        $data['items'] = $this->db->table('keranjang')
            ->select('keranjang.*, menu.nama_menu, menu.harga, users.nama as nama_toko')
            ->join('menu', 'menu.id_menu = keranjang.id_menu')
            ->join('users', 'users.id = menu.id_penjual')
            ->where('id_pembeli', $pembeliId)
            ->get()->getResultArray();
        $total = 0;
        foreach ($data['items'] as $item) { $total += $item['harga'] * $item['jumlah']; }
        $data['total_semua'] = $total;
        $data['title'] = "Keranjang Belanja";
        return view('pembeli/keranjang', $data);
    }

public function checkout()
{
    // 1. Ambil Data dari Session & Form
    $pembeliId    = session()->get('id') ?? 0;
    $nama_pembeli = $this->request->getPost('nama_pembeli');
    $no_wa        = $this->request->getPost('no_wa');
    $metode       = $this->request->getPost('metode_pembayaran');
    $tipe_layanan = $this->request->getPost('tipe_layanan') ?? 'ambil_sendiri';
    $jam_pickup   = $this->request->getPost('jam_pickup') ?? date('H:i');
    $ruangan      = $this->request->getPost('ruangan') ?? '-';

    // 2. Ambil Item Keranjang
    $items = $this->db->table('keranjang')
        ->select('keranjang.*, menu.id_penjual, menu.harga, menu.nama_menu')
        ->join('menu', 'menu.id_menu = keranjang.id_menu')
        ->where('id_pembeli', $pembeliId)
        ->get()->getResultArray();

    // Jika keranjang kosong, balikkan ke katalog
    if (empty($items)) {
        return redirect()->to(base_url('katalog'))->with('error', 'Keranjang Anda kosong.');
    }

    // 3. Siapkan Kode Order & Total Harga
    $kode_order = 'ORD-' . time();
    $total_akhir = 0;
    foreach ($items as $i) { 
        $total_akhir += ($i['harga'] * $i['jumlah']); 
    }

    $snapToken = null;

    // 4. JIKA PILIH QRIS, BUAT TOKEN MIDTRANS
    if ($metode == 'qris') {
        $params = [
            'transaction_details' => [
                'order_id'     => $kode_order,
                'gross_amount' => (int)$total_akhir,
            ],
            'customer_details' => [
                'first_name' => $nama_pembeli,
                'phone'      => $no_wa,
            ],
            // TAMBAHKAN BARIS INI UNTUK MEMAKSA QRIS MUNCUL
            'enabled_payments' => [
                'gopay', 
                'qris', 
                'shopeepay', 
                'bank_transfer'
            ], 
        ];

        try {
            // Memanggil library Midtrans yang sudah kita panggil di constructor
            $snapToken = \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            // Jika Midtrans gagal (misal: internet mati atau key salah)
            return redirect()->back()->with('error', 'Gagal terhubung ke Midtrans: ' . $e->getMessage());
        }
    }

    // 5. SIMPAN KE DATABASE (Gunakan Transaction agar aman)
    $this->db->transStart();
    
    foreach ($items as $item) {
        $this->db->table('pesanan')->insert([
            'kode_order'       => $kode_order,
            'id_pembeli'       => $pembeliId,
            'id_penjual'       => $item['id_penjual'],
            'id_menu'          => $item['id_menu'],
            'nama_pembeli_off' => $nama_pembeli,
            'no_wa'            => $no_wa,
            'ruangan'          => $ruangan,
            'tipe_layanan'     => $tipe_layanan,
            'jam_pickup'       => $jam_pickup,
            'jumlah'           => $item['jumlah'],
            'total_harga'      => $item['harga'] * $item['jumlah'],
            'status'           => ($metode == 'qris') ? 'menunggu_pembayaran' : 'proses',
            'metode_bayar'     => $metode,
            'snap_token'       => $snapToken,
            'created_at'       => date('Y-m-d H:i:s')
        ]);
    }

    // Hapus isi keranjang setelah checkout berhasil dicatat
    $this->db->table('keranjang')->where('id_pembeli', $pembeliId)->delete();
    
    $this->db->transComplete();

    // 6. REDIRECT BERDASARKAN METODE
    if ($metode == 'qris') {
        // Panggil View bayar.php sambil bawa snapToken
        return view('pembeli/bayar', [
            'snapToken'  => $snapToken,
            'kode_order' => $kode_order,
            'title'      => 'Pembayaran QRIS'
        ]);
    } else {
        // Jika Tunai atau Bayar Nanti, langsung sukses
        return redirect()->to(base_url('katalog'))->with('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi.');
    }
}
// Tambahkan di Katalog.php
public function notification()
{
    $notif = new \Midtrans\Notification();
    
    $transaction = $notif->transaction_status;
    $type = $notif->payment_type;
    $order_id = $notif->order_id;
    $fraud = $notif->fraud_status;

    if ($transaction == 'settlement') {
        // 1. Cari data pembeli berdasarkan kode_order
        $pesanan = $this->db->table('pesanan')->where('kode_order', $order_id)->get()->getRowArray();
        
        if ($pesanan) {
            // 2. Update status jadi 'dibayar' atau 'proses'
            $this->db->table('pesanan')->where('kode_order', $order_id)->update(['status' => 'dibayar']);
            
            // 3. PANGGIL FUNGSI KIRIM WA DISINI
            // Pastikan kamu punya function kirim_wa($order_id)
            $this->kirim_struk_otomatis($order_id);
        }
    }
}

// Function bantuan untuk merangkai pesan WA
private function kirim_struk_otomatis($kode_order) {
    $items = $this->db->table('pesanan')->where('kode_order', $kode_order)->get()->getResultArray();
    $first = $items[0];
    
    $pesan = "Halo " . $first['nama_pembeli_off'] . "!\n";
    $pesan .= "Pembayaran Anda Berhasil ✅\n\n";
    $pesan .= "Detail Pesanan (" . $first['jam_pickup'] . "):\n";
    
    foreach($items as $it) {
        $pesan .= "- " . $it['nama_menu'] . " x" . $it['jumlah'] . "\n";
    }
    
    $pesan .= "\nSilakan ditunggu ya!";
    
    // Panggil API WA Gateway kamu disini
    // kirim_ke_api_wa($first['no_wa'], $pesan);
}
}