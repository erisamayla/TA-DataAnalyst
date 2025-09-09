<?php

namespace App\Controllers;

use App\Models\Admins;
use CodeIgniter\Controller;

class ProfileController extends Controller
{
    protected $adminModel;
    
    public function __construct()
    {
        $this->adminModel = new Admins();
    }

    /**
     * Get current admin profile data
     */
    public function getProfile()
    {
        if (!session()->get('admin_logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        $adminId = session()->get('admin_id');
        $admin = $this->adminModel->find($adminId);

        if (!$admin) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Admin not found'
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'name' => $admin['name'],
                'email' => $admin['email']
            ]
        ]);
    }

    /**
     * Update admin profile
     */
    public function updateProfile()
    {
        if (!session()->get('admin_logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        $adminId = session()->get('admin_id');
        $admin = $this->adminModel->find($adminId);

        if (!$admin) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Admin not found'
            ])->setStatusCode(404);
        }

        // Get input data
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        // Validation
        $validation = \Config\Services::validation();
        
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter'
                ]
            ],
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid'
                ]
            ]
        ];

        // Check if email is unique (excluding current admin)
        if ($email !== $admin['email']) {
            $emailExists = $this->adminModel->where('email', $email)->first();
            if ($emailExists) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email sudah digunakan oleh admin lain'
                ]);
            }
        }

        // If changing password, validate current password
        if (!empty($newPassword)) {
            if (empty($currentPassword)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Password saat ini harus diisi untuk mengubah password'
                ]);
            }

            if (!password_verify($currentPassword, $admin['password'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Password saat ini tidak benar'
                ]);
            }

            if (strlen($newPassword) < 6) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Password baru minimal 6 karakter'
                ]);
            }
        }

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validation->getErrors()
            ]);
        }

        // Prepare data for update
        $updateData = [
            'name' => $name,
            'email' => $email
        ];

        // Add password if changing
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        // Update admin data
        try {
            $this->adminModel->update($adminId, $updateData);

            // Update session email if changed
            if ($email !== $admin['email']) {
                session()->set('admin_email', $email);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profil berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate profil'
            ])->setStatusCode(500);
        }
    }

    /**
     * Delete admin account
     */
    public function deleteAccount()
    {
        if (!session()->get('admin_logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        $adminId = session()->get('admin_id');
        $admin = $this->adminModel->find($adminId);

        if (!$admin) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Admin not found'
            ])->setStatusCode(404);
        }

        // Get password confirmation
        $password = $this->request->getPost('password');

        if (empty($password)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Password konfirmasi diperlukan'
            ]);
        }

        // Verify password
        if (!password_verify($password, $admin['password'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Password salah'
            ]);
        }

        // Check if this is the only admin (optional - uncomment if needed)
        // $adminCount = $this->adminModel->countAll();
        // if ($adminCount <= 1) {
        //     return $this->response->setJSON([
        //         'success' => false,
        //         'message' => 'Tidak dapat menghapus admin terakhir'
        //     ]);
        // }

        try {
            // Delete the admin account
            $this->adminModel->delete($adminId);

            // Destroy session
            session()->destroy();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Akun berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus akun'
            ])->setStatusCode(500);
        }
    }
}