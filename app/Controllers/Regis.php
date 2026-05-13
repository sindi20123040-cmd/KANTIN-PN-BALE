<?php

namespace App\Controllers;

class Regis extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        echo "<h3>Memulai Perbaikan Database...</h3>";

        // 1. KITA CEK & PERBAIKI KOLOM
        // Jika kolom 'nama_lengkap' ada, kita ubah jadi 'nama' agar sinkron
        if ($db->fieldExists('nama_lengkap', 'users')) {
            $fields = [
                'nama_lengkap' => [
                    'name' => 'nama',
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
            ];
            $forge->modifyColumn('users', $fields);
            echo "✅ Kolom 'nama_lengkap' berhasil diubah menjadi 'nama'.<br>";
        }

        // 2. PASTIKAN KOLOM 'nama' ADA
        if (!$db->fieldExists('nama', 'users')) {
            $forge->addColumn('users', [
                'nama' => ['type' => 'VARCHAR', 'constraint' => 100, 'after' => 'role']
            ]);
            echo "✅ Kolom 'nama' berhasil ditambahkan.<br>";
        }

        // 3. BERSIHKAN DATA LAMA
        $db->query("DELETE FROM users WHERE username = 'admin'");

        // 4. INSERT DATA ADMIN BARU
        $sql = "INSERT INTO users (username, password, role, nama, no_wa) VALUES (?, ?, ?, ?, ?)";
        $data = [
            'admin',
            password_hash('12345', PASSWORD_DEFAULT),
            'admin',
            'Administrator Koperasi',
            '081234567890'
        ];

        if ($db->query($sql, $data)) {
            echo "<br><div style='padding:20px; background:green; color:white;'>";
            echo "<h1>STRUKTUR & DATA BERHASIL DIPERBAIKI!</h1>";
            echo "Username: <b>admin</b> | Password: <b>12345</b><br>";
            echo "<a href='".base_url('logout')."' style='color:yellow;'>KLIK DI SINI UNTUK LOGIN</a>";
            echo "</div>";
        }
    }
}