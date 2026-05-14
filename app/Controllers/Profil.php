<?php

namespace App\Controllers;

class Profil extends BaseController
{
    /**
     * Menampilkan halaman profil dengan data mahasiswa
     */
    public function index(): string
    {
        $data = [
            'title' => 'Profil Saya',
            'npm' => '2310010582',
            'nama_lengkap' => 'Muhammad Firdaus',
            'program_studi' => 'Teknik Informatika',
            'angkatan' => 2023,
            'ipk' => 3.75,
            'mata_kuliah' => [
                'Pemrograman Web',
                'Database Management System',
                'Algoritma dan Struktur Data',
                'Sistem Basis Data',
                'Pemrograman Mobile',
                'Jaringan Komputer',
                'Keamanan Informasi',
            ],
        ];

        return view('profil/index', $data);
    }
}
