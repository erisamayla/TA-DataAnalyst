<?php

namespace App\Controllers;

use App\Models\Admins; //
use CodeIgniter\Controller;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate()
    {
        $session = session();
        $model = new Admins(); // According to the class model

        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $admin = $model->where('email', $email)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            // Save admin session
            $session->set([
                'admin_logged_in' => true,
                'admin_id'        => $admin['admin_id'], // Use primaryKey according to the model
                'admin_email'     => $admin['email']
            ]);
            return redirect()->to('/dashboard');
        } else {
            $session->setFlashdata('error', 'Email atau Password salah.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}