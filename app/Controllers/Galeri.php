<?php

namespace App\Controllers;

class Galeri extends BaseController
{
    /**
     * Menampilkan halaman galeri dengan daftar gambar
     */
    public function index(): string
    {
        $data = [
            'title' => 'Galeri',
            'galeri' => [
                [
                    'judul' => 'Gunung Bromo',
                    'url_gambar' => 'https://images.unsplash.com/photo-1581833971358-2c8b550f87b3?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Gunung Bromo adalah gunung berapi aktif yang terletak di Jawa Timur, Indonesia. Gunung ini terkenal dengan pemandangan sunrise yang spektakuler dan lautan pasir yang luas.',
                    'kategori' => 'alam'
                ],
                [
                    'judul' => 'Pantai Kuta',
                    'url_gambar' => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Pantai Kuta di Bali merupakan salah satu pantai terpopuler di dunia dengan pasir putihnya yang halus dan ombak yang cocok untuk berselancar.',
                    'kategori' => 'pantai'
                ],
                [
                    'judul' => 'Borobudur',
                    'url_gambar' => 'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Candi Borobudur adalah candi Buddha terbesar di dunia yang terletak di Magelang, Jawa Tengah. Dibangun pada abad ke-9, candi ini merupakan salah satu situs warisan dunia UNESCO.',
                    'kategori' => 'budaya'
                ],
                [
                    'judul' => 'Danau Toba',
                    'url_gambar' => 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Danau Toba adalah danau vulkanik terbesar di dunia yang terletak di Sumatera Utara. Danau ini terbentuk dari letusan supervulkanik sekitar 75.000 tahun yang lalu.',
                    'kategori' => 'alam'
                ],
                [
                    'judul' => 'Gunung Rinjani',
                    'url_gambar' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Gunung Rinjani adalah gunung berapi aktif tertinggi kedua di Indonesia yang terletak di Pulau Lombok. Gunung ini menawarkan pemandangan yang luar biasa dan merupakan tujuan pendakian populer.',
                    'kategori' => 'alam'
                ],
                [
                    'judul' => 'Pantai Sanur',
                    'url_gambar' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Pantai Sanur adalah pantai yang tenang dan indah di Bali dengan suasana yang lebih santai dibandingkan pantai-pantai lainnya. Pantai ini terkenal dengan sunrise yang memukau.',
                    'kategori' => 'pantai'
                ],
                [
                    'judul' => 'Candi Prambanan',
                    'url_gambar' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Candi Prambanan adalah kompleks candi Hindu terbesar di Indonesia yang terletak di Yogyakarta. Candi ini dibangun pada abad ke-9 dan merupakan salah satu situs warisan dunia UNESCO.',
                    'kategori' => 'budaya'
                ],
                [
                    'judul' => 'Pantai Parangtritis',
                    'url_gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Pantai Parangtritis adalah pantai yang terletak di Bantul, Yogyakarta. Pantai ini terkenal dengan ombaknya yang besar dan legenda Nyi Roro Kidul yang melatarbelakanginya.',
                    'kategori' => 'pantai'
                ],
                [
                    'judul' => 'Gunung Merapi',
                    'url_gambar' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop&crop=center&q=80',
                    'deskripsi' => 'Gunung Merapi adalah gunung berapi aktif yang terletak di perbatasan Jawa Tengah dan Yogyakarta. Gunung ini merupakan salah satu gunung berapi paling aktif di dunia.',
                    'kategori' => 'alam'
                ]
            ]
        ];

        // Filter berdasarkan kategori jika ada parameter
        $kategori = $this->request->getGet('kategori');
        if ($kategori && in_array($kategori, ['alam', 'pantai', 'budaya'])) {
            $data['galeri'] = array_filter($data['galeri'], function ($item) use ($kategori) {
                return $item['kategori'] === $kategori;
            });
            $data['kategori_aktif'] = $kategori;
        }

        return view('galeri/index', $data);
    }
}
