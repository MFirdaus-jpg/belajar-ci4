<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    private UserModel $userModel;
    private array $roles = ['admin', 'petugas', 'anggota'];

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $currentUserId = (int) session()->get('user_id');

        $data = [
            'title' => 'Manajemen Pengguna',
            'breadcrumb' => [
                ['label' => 'Admin', 'url' => base_url('admin')],
                ['label' => 'Pengguna', 'url' => base_url('admin/pengguna')],
            ],
            'users' => $this->userModel->getDaftarUser(),
            'currentUserId' => $currentUserId,
            'roles' => $this->roles,
        ];

        return view('admin/pengguna', $data);
    }

    public function toggleAktif(int $id)
    {
        $currentUserId = (int) session()->get('user_id');

        if ($currentUserId === $id) {
            session()->setFlashdata('error', 'Anda tidak bisa menonaktifkan atau mengaktifkan akun Anda sendiri.');
            return redirect()->back();
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
            return redirect()->back();
        }

        $this->userModel->update($id, ['aktif' => $user['aktif'] ? 0 : 1]);
        $status = $user['aktif'] ? 'dinonaktifkan' : 'diaktifkan';
        session()->setFlashdata('sukses', "Akun pengguna \"{$user['username']}\" berhasil {$status}.");

        return redirect()->back();
    }

    public function ubahRole(int $id)
    {
        $currentUserId = (int) session()->get('user_id');

        if ($currentUserId === $id) {
            session()->setFlashdata('error', 'Anda tidak bisa mengubah role akun Anda sendiri.');
            return redirect()->back();
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
            return redirect()->back();
        }

        $role = $this->request->getPost('role');
        if (empty($role)) {
            session()->setFlashdata('error', 'Role pengguna belum dipilih.');
            return redirect()->to('/admin/pengguna');
        }

        $role = trim($role);
        if (!in_array($role, $this->roles, true)) {
            session()->setFlashdata('error', 'Role yang dipilih tidak valid.');
            return redirect()->to('/admin/pengguna');
        }

        if ($user['role'] === $role) {
            session()->setFlashdata('info', 'Role pengguna tidak berubah karena sudah sama.');
            return redirect()->to('/admin/pengguna');
        }

        if (!$this->userModel->update($id, ['role' => $role])) {
            session()->setFlashdata('error', 'Gagal memperbarui role pengguna. Silakan coba lagi.');
            return redirect()->to('/admin/pengguna');
        }

        session()->setFlashdata('sukses', "Role pengguna \"{$user['username']}\" berhasil diubah menjadi {$role}.");

        return redirect()->to('/admin/pengguna');
    }
}
