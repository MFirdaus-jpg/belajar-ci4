<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<div class='bg-primary text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-images'></i> Galeri Wisata Indonesia
    </h1>
    <p class='fs-5'>Koleksi gambar keindahan alam dan budaya Indonesia</p>
</div>

<!-- Filter Kategori -->
<div class='mb-4'>
    <h5 class='mb-3'>Filter Kategori:</h5>
    <div class='d-flex flex-wrap gap-2'>
        <a href='<?= base_url('galeri') ?>'
            class='btn btn-outline-primary <?= !isset($kategori_aktif) ? 'active' : '' ?>'>
            <i class='bi bi-grid'></i> Semua
        </a>
        <a href='<?= base_url('galeri?kategori=alam') ?>'
            class='btn btn-outline-success <?= ($kategori_aktif ?? '') === 'alam' ? 'active' : '' ?>'>
            <i class='bi bi-tree'></i> Alam
        </a>
        <a href='<?= base_url('galeri?kategori=pantai') ?>'
            class='btn btn-outline-info <?= ($kategori_aktif ?? '') === 'pantai' ? 'active' : '' ?>'>
            <i class='bi bi-water'></i> Pantai
        </a>
        <a href='<?= base_url('galeri?kategori=budaya') ?>'
            class='btn btn-outline-warning <?= ($kategori_aktif ?? '') === 'budaya' ? 'active' : '' ?>'>
            <i class='bi bi-building'></i> Budaya
        </a>
    </div>
</div>

<!-- Galeri Grid -->
<div class='row g-4'>
    <?php if (empty($galeri)): ?>
        <div class='col-12'>
            <div class='alert alert-info text-center'>
                <i class='bi bi-info-circle fs-1 mb-3'></i>
                <h5>Tidak ada gambar ditemukan</h5>
                <p class='mb-0'>Coba pilih kategori lain atau lihat semua gambar.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($galeri as $gambar): ?>
            <div class='col-lg-4 col-md-6'>
                <div class='card h-100 shadow-sm'>
                    <!-- Gambar -->
                    <div class='position-relative'>
                        <img src='<?= esc($gambar['url_gambar']) ?>'
                            class='card-img-top'
                            alt='<?= esc($gambar['judul']) ?>'
                            style='height: 250px; object-fit: cover;'>
                        <!-- Badge Kategori -->
                        <span class='badge position-absolute top-0 end-0 m-2
                            <?php
                            switch ($gambar['kategori']) {
                                case 'alam':
                                    echo 'bg-success';
                                    break;
                                case 'pantai':
                                    echo 'bg-info';
                                    break;
                                case 'budaya':
                                    echo 'bg-warning text-dark';
                                    break;
                                default:
                                    echo 'bg-secondary';
                            }
                            ?>'>
                            <i class='bi <?php
                                            switch ($gambar['kategori']) {
                                                case 'alam':
                                                    echo 'bi-tree';
                                                    break;
                                                case 'pantai':
                                                    echo 'bi-water';
                                                    break;
                                                case 'budaya':
                                                    echo 'bi-building';
                                                    break;
                                                default:
                                                    echo 'bi-tag';
                                            }
                                            ?>'></i>
                            <?= ucfirst(esc($gambar['kategori'])) ?>
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'><?= esc($gambar['judul']) ?></h5>
                        <p class='card-text flex-grow-1'>
                            <?= esc(truncate_text($gambar['deskripsi'], 120)) ?>
                        </p>
                        <div class='mt-auto'>
                            <button type='button'
                                class='btn btn-primary btn-sm'
                                data-bs-toggle='modal'
                                data-bs-target='#modal<?= md5($gambar['judul']) ?>'>
                                <i class='bi bi-eye'></i> Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail -->
            <div class='modal fade' id='modal<?= md5($gambar['judul']) ?>' tabindex='-1'>
                <div class='modal-dialog modal-lg'>
                    <div class='modal-content'>
                        <div class='modal-header'>
                            <h5 class='modal-title'><?= esc($gambar['judul']) ?></h5>
                            <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                        </div>
                        <div class='modal-body'>
                            <img src='<?= esc($gambar['url_gambar']) ?>'
                                class='img-fluid rounded mb-3'
                                alt='<?= esc($gambar['judul']) ?>'>
                            <p class='mb-2'>
                                <strong>Kategori:</strong>
                                <span class='badge
                                    <?php
                                    switch ($gambar['kategori']) {
                                        case 'alam':
                                            echo 'bg-success';
                                            break;
                                        case 'pantai':
                                            echo 'bg-info';
                                            break;
                                        case 'budaya':
                                            echo 'bg-warning text-dark';
                                            break;
                                        default:
                                            echo 'bg-secondary';
                                    }
                                    ?>'>
                                    <i class='bi <?php
                                                    switch ($gambar['kategori']) {
                                                        case 'alam':
                                                            echo 'bi-tree';
                                                            break;
                                                        case 'pantai':
                                                            echo 'bi-water';
                                                            break;
                                                        case 'budaya':
                                                            echo 'bi-building';
                                                            break;
                                                        default:
                                                            echo 'bi-tag';
                                                    }
                                                    ?>'></i>
                                    <?= ucfirst(esc($gambar['kategori'])) ?>
                                </span>
                            </p>
                            <p class='mb-0'><?= esc($gambar['deskripsi']) ?></p>
                        </div>
                        <div class='modal-footer'>
                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Info Statistik -->
<?php if (!isset($kategori_aktif)): ?>
    <div class='mt-5 p-4 bg-light rounded'>
        <h5 class='mb-3'><i class='bi bi-bar-chart'></i> Statistik Galeri</h5>
        <div class='row text-center'>
            <div class='col-md-3'>
                <div class='p-3'>
                    <h3 class='text-success'><?= count(array_filter($galeri, fn($g) => $g['kategori'] === 'alam')) ?></h3>
                    <p class='mb-0 text-muted'>Gambar Alam</p>
                </div>
            </div>
            <div class='col-md-3'>
                <div class='p-3'>
                    <h3 class='text-info'><?= count(array_filter($galeri, fn($g) => $g['kategori'] === 'pantai')) ?></h3>
                    <p class='mb-0 text-muted'>Gambar Pantai</p>
                </div>
            </div>
            <div class='col-md-3'>
                <div class='p-3'>
                    <h3 class='text-warning'><?= count(array_filter($galeri, fn($g) => $g['kategori'] === 'budaya')) ?></h3>
                    <p class='mb-0 text-muted'>Gambar Budaya</p>
                </div>
            </div>
            <div class='col-md-3'>
                <div class='p-3'>
                    <h3 class='text-primary'><?= count($galeri) ?></h3>
                    <p class='mb-0 text-muted'>Total Gambar</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>