<?php

namespace App\Controllers;

use App\Models\Admins;
use App\Controllers\BaseController;

class RegisterController extends BaseController
{
    public function index()
    {
        return view('register', [
            'title'      => 'Register',
            'validation' => \Config\Services::validation()
        ]);
    }

    public function save()
    {
        $validation = \Config\Services::validation();

        // Validation rules
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter'
                ]
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[admins.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique'   => 'Email sudah terdaftar'
                ]
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password wajib diisi',
                    'min_length' => 'Password minimal 6 karakter'
                ]
            ],
            'confpassword' => [
                'rules'  => 'matches[password]',
                'errors' => [
                    'matches' => 'Konfirmasi password tidak sama'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }

        $admins = new Admins();

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $admins->save($data);

        return redirect()->to('/login')->with('success', 'Admin berhasil didaftarkan!');
    }
}
