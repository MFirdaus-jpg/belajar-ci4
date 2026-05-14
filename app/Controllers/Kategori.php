<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kategori extends BaseController
{
    private KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index(): string
    {
        $kategori = $this->kategoriModel->getAllWithBookCount();

        return view('kategori/index', [
            'title' => 'Daftar Kategori',
            'kategori' => $kategori,
        ]);
    }

    public function tambah(): string
    {
        return view('kategori/form', [
            'title' => 'Tambah Kategori',
            'kategori' => null,
        ]);
    }

    public function simpan()
    {
        $nama = trim($this->request->getPost('nama'));
        $deskripsi = trim($this->request->getPost('deskripsi'));

        if ($nama === '') {
            session()->setFlashdata('error', 'Nama kategori tidak boleh kosong.');
            return redirect()->back()->withInput();
        }

        if ($this->kategoriModel->isNamaTaken($nama)) {
            session()->setFlashdata('error', 'Nama kategori sudah terdaftar.');
            return redirect()->back()->withInput();
        }

        $this->kategoriModel->insert([
            'nama' => $nama,
            'deskripsi' => $deskripsi ?: null,
        ]);

        session()->setFlashdata('sukses', "Kategori '{$nama}' berhasil ditambahkan.");
        return redirect()->to('/kategori');
    }

    public function edit(int $id): string
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            throw new PageNotFoundException('Kategori tidak ditemukan');
        }

        return view('kategori/form', [
            'title' => 'Edit Kategori',
            'kategori' => $kategori,
        ]);
    }

    public function update(int $id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/kategori');
        }

        $nama = trim($this->request->getPost('nama'));
        $deskripsi = trim($this->request->getPost('deskripsi'));

        if ($nama === '') {
            session()->setFlashdata('error', 'Nama kategori tidak boleh kosong.');
            return redirect()->back()->withInput();
        }

        if ($this->kategoriModel->isNamaTaken($nama, $id)) {
            session()->setFlashdata('error', 'Nama kategori sudah digunakan oleh kategori lain.');
            return redirect()->back()->withInput();
        }

        $this->kategoriModel->update($id, [
            'nama' => $nama,
            'deskripsi' => $deskripsi ?: null,
        ]);

        session()->setFlashdata('sukses', "Kategori '{$nama}' berhasil diperbarui.");
        return redirect()->to('/kategori');
    }

    public function hapus(int $id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/kategori');
        }

        if ($this->kategoriModel->countBooks($id) > 0) {
            session()->setFlashdata('error', 'Kategori tidak dapat dihapus karena masih ada buku yang menggunakannya.');
            return redirect()->to('/kategori');
        }

        $this->kategoriModel->delete($id);
        session()->setFlashdata('sukses', "Kategori '{$kategori['nama']}' berhasil dihapus.");
        return redirect()->to('/kategori');
    }
}
