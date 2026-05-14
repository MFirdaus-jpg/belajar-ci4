<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'deskripsi'];
    /**
     * Ambil semua kategori sebagai dropdown options
     * Return: ['id' => 'nama'] untuk form select
     */
    public function getDropdown(): array
    {
        $kategori = $this->orderBy('nama')->findAll();
        $result = ['' => '-- Pilih Kategori --'];
        foreach ($kategori as $k) {
            $result[$k['id']] = $k['nama'];
        }
        return $result;
    }

    public function getAllWithBookCount(): array
    {
        return $this->select('kategori.*, COUNT(buku.id) AS jumlah_buku')
            ->join('buku', 'buku.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama', 'ASC')
            ->findAll();
    }

    public function isNamaTaken(string $nama, int $excludeId = 0): bool
    {
        $query = $this->where('LOWER(nama)', strtolower($nama));
        if ($excludeId > 0) {
            $query->where('id !=', $excludeId);
        }
        return $query->countAllResults() > 0;
    }

    public function countBooks(int $kategoriId): int
    {
        return $this->db->table('buku')
            ->where('kategori_id', $kategoriId)
            ->countAllResults();
    }
}
