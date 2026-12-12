<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function process()
    {
        $userModel = new UserModel();
        $email     = $this->request->getPost('email');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            if (($user['status'] ?? 'ACTIVE') !== 'ACTIVE') {
                return redirect()->back()->withInput()->with('error', 'Akun Anda berstatus NONAKTIF. Silakan hubungi Admin Program Studi.');
            }

            session()->set([
                'user_id'          => $user['user_id'],
                'nama'             => $user['nama'],
                'email'            => $user['email'],
                'role'             => $user['role'],
                'is_final_student' => (int) ($user['is_final_student'] ?? 0),
                'isLoggedIn'       => true,
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->withInput()->with('error', 'Email atau Password salah.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}