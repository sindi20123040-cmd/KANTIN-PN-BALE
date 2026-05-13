<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika sudah login, langsung arahkan ke dashboard masing-masing
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            return $this->_redirectByRole($role);
        }
        return view('login_v');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                
                // --- PERBAIKAN DI SINI ---
                // Jangan pakai destroy() saat login karena akan memutus session yang sedang dibuat.
                // Pakai regenerate() untuk keamanan (mencegah session fixation).
                $session->regenerate(); 

                $fixRole = strtolower(trim($user['role']));

                // Set Session Baru
                $sessionData = [
                    'id'        => $user['id'],
                    'username'  => $user['username'],
                    'nama'      => $user['nama'],
                    'role'      => $fixRole,
                    'ruangan'   => $user['ruangan'] ?? '',
                    'logged_in' => TRUE
                ];

                $session->set($sessionData);

                return $this->_redirectByRole($fixRole);

            } else {
                return redirect()->back()->with('error', 'Password salah!');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan!');
        }
    }

    private function _redirectByRole($role)
    {
        if ($role == 'admin' || $role == 'koperasi') {
            return redirect()->to(base_url('admin'));
        }
        
        if ($role == 'penjual') {
            return redirect()->to(base_url('penjual'));
        }

        if ($role == 'karyawan') {
            return redirect()->to(base_url('katalog'));
        }

        return redirect()->to(base_url('auth'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}