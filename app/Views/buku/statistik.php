<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class='d-flex justify-content-between align-items-center mb-4'>
    <div>
        <h2><i class='bi bi-bar-chart'></i> Statistik Buku</h2>
        <p class='text-muted mb-0'>Ringkasan stok dan distribusi buku per kategori.</p>
    </div>
    <a href='<?= base_url('buku') ?>' class='btn btn-secondary'>
        <i class='bi bi-arrow-left'></i> Kembali ke Daftar Buku
    </a>
</div>

<div class='row g-3 mb-4'>
    <div class='col-md-4'>
        <div class='card border-info'>
            <div class='card-body'>
                <h5 class='card-title'>Total Buku</h5>
                <p class='display-6 mb-0'><?= esc($statistik['total']) ?></p>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card border-success'>
            <div class='card-body'>
                <h5 class='card-title'>Total Stok</h5>
                <p class='display-6 mb-0'><?= esc($statistik['total_stok']) ?></p>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card border-warning'>
            <div class='card-body'>
                <h5 class='card-title'>Rata-rata Stok per Buku</h5>
                <p class='display-6 mb-0'><?= esc($statistik['avg_stok']) ?></p>
            </div>
        </div>
    </div>
</div>

<div class='card mb-4'>
    <div class='card-header bg-primary text-white'>
        <h5 class='mb-0'>Distribusi Buku per Kategori</h5>
    </div>
    <div class='card-body table-responsive'>
        <table class='table table-bordered table-hover align-middle mb-0'>
            <thead class='table-secondary'>
                <tr>
                    <th>No.</th>
                    <th>Kategori</th>
                    <th>Jumlah Buku</th>
                    <th>Jumlah Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($statistik['per_kategori'])): ?>
                    <tr>
                        <td colspan='4' class='text-center text-muted'>Tidak ada data kategori.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($statistik['per_kategori'] as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($row['nama'] ?? 'Tidak Diketahui') ?></td>
                            <td><?= esc($row['jumlah']) ?></td>
                            <td><?= esc($row['stok_total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class='row gy-4'>
    <div class='col-lg-6'>
        <div class='card'>
            <div class='card-header bg-success text-white'>
                <h5 class='mb-0'>5 Buku dengan Stok Terbanyak</h5>
            </div>
            <div class='card-body table-responsive'>
                <table class='table table-bordered table-hover align-middle mb-0'>
                    <thead class='table-light'>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topStok)): ?>
                            <tr>
                                <td colspan='4' class='text-center text-muted'>Tidak ada data buku.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($topStok as $i => $b): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($b['judul']) ?></td>
                                    <td><?= esc($b['penulis']) ?></td>
                                    <td class='text-center'><?= esc($b['stok']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class='col-lg-6'>
        <div class='card'>
            <div class='card-header bg-danger text-white'>
                <h5 class='mb-0'>Buku Perlu Restock (Stok 0)</h5>
            </div>
            <div class='card-body table-responsive'>
                <table class='table table-bordered table-hover align-middle mb-0'>
                    <thead class='table-light'>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stokKosong)): ?>
                            <tr>
                                <td colspan='4' class='text-center text-muted'>Tidak ada buku dengan stok 0.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($stokKosong as $i => $b): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($b['judul']) ?></td>
                                    <td><?= esc($b['penulis']) ?></td>
                                    <td><?= esc($b['nama_kategori'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
