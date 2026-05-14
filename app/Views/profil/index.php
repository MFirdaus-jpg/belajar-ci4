<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<div class='bg-primary text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-person-circle'></i> Profil Mahasiswa
    </h1>
    <p class='fs-5'>Data Profil Akademik Saya</p>
</div>

<!-- Profile Card -->
<div class='row'>
    <div class='col-lg-8 mx-auto'>
        <div class='card shadow-lg'>
            <!-- Card Header -->
            <div class='card-header bg-primary text-white'>
                <h5 class='mb-0'>
                    <i class='bi bi-person-badge'></i> Informasi Profil
                </h5>
            </div>

            <!-- Avatar Section -->
            <div class='text-center py-4 bg-light'>
                <img src='<?= avatar_url($nama_lengkap) ?>' 
                     alt='Avatar <?= esc($nama_lengkap) ?>' 
                     class='rounded-circle mb-3' 
                     style='width: 100px; height: 100px; object-fit: cover;'>
                <h4 class='text-primary mb-1'><?= esc($nama_lengkap) ?></h4>
                <p class='text-muted mb-0'>
                    <strong>Inisial:</strong> <span class='badge bg-secondary'><?= inisial_nama($nama_lengkap) ?></span>
                </p>
            </div>

            <!-- Card Body -->
            <div class='card-body'>
                <!-- NPM -->
                <div class='row mb-3'>
                    <div class='col-md-3'>
                        <strong>NPM:</strong>
                    </div>
                    <div class='col-md-9'>
                        <p class='text-muted mb-0'><?= esc($npm) ?></p>
                    </div>
                </div>
                <hr>

                <!-- Nama Lengkap -->
                <div class='row mb-3'>
                    <div class='col-md-3'>
                        <strong>Nama Lengkap:</strong>
                    </div>
                    <div class='col-md-9'>
                        <p class='text-muted mb-0'><?= esc($nama_lengkap) ?></p>
                    </div>
                </div>
                <hr>

                <!-- Program Studi -->
                <div class='row mb-3'>
                    <div class='col-md-3'>
                        <strong>Program Studi:</strong>
                    </div>
                    <div class='col-md-9'>
                        <p class='text-muted mb-0'><?= esc($program_studi) ?></p>
                    </div>
                </div>
                <hr>

                <!-- Angkatan -->
                <div class='row mb-3'>
                    <div class='col-md-3'>
                        <strong>Angkatan:</strong>
                    </div>
                    <div class='col-md-9'>
                        <p class='text-muted mb-0'><?= esc($angkatan) ?></p>
                    </div>
                </div>
                <hr>

                <!-- IPK dengan Badge -->
                <div class='row mb-3'>
                    <div class='col-md-3'>
                        <strong>IPK:</strong>
                    </div>
                    <div class='col-md-9'>
                        <?php if ($ipk >= 3.5): ?>
                            <span class='badge bg-success fs-6'>
                                <i class='bi bi-star-fill'></i> <?= esc($ipk) ?>
                            </span>
                        <?php elseif ($ipk >= 3.0): ?>
                            <span class='badge bg-warning fs-6'>
                                <i class='bi bi-star-fill'></i> <?= esc($ipk) ?>
                            </span>
                        <?php else: ?>
                            <span class='badge bg-danger fs-6'>
                                <i class='bi bi-star-fill'></i> <?= esc($ipk) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <hr>

                <!-- Mata Kuliah -->
                <div class='row'>
                    <div class='col-md-3'>
                        <strong>Mata Kuliah:</strong>
                    </div>
                    <div class='col-md-9'>
                        <ul class='list-group list-group-flush'>
                            <?php foreach ($mata_kuliah as $mk): ?>
                                <li class='list-group-item'>
                                    <i class='bi bi-book'></i> <?= esc($mk) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Card Footer with Actions -->
            <div class='card-footer d-flex justify-content-between align-items-center'>
                <small class='text-muted'>Last Updated: <?= date('d M Y H:i:s') ?></small>
                <div class='btn-group' role='group'>
                    <button type='button' class='btn btn-sm btn-primary' data-bs-toggle='modal' data-bs-target='#editModal'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button type='button' class='btn btn-sm btn-success' onclick='window.print()'>
                        <i class='bi bi-printer'></i> Cetak
                    </button>
                    <button type='button' class='btn btn-sm btn-info' data-bs-toggle='modal' data-bs-target='#shareModal'>
                        <i class='bi bi-share'></i> Bagikan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->
<div class='modal fade' id='editModal' tabindex='-1' aria-labelledby='editModalLabel' aria-hidden='true'>
    <div class='modal-dialog'>
        <div class='modal-content'>
            <div class='modal-header bg-primary text-white'>
                <h5 class='modal-title' id='editModalLabel'>
                    <i class='bi bi-pencil-square'></i> Edit Profil
                </h5>
                <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal' aria-label='Close'></button>
            </div>
            <div class='modal-body'>
                <p class='text-muted'>
                    <i class='bi bi-info-circle'></i> Fitur edit profil akan segera tersedia dalam pengembangan selanjutnya.
                </p>
            </div>
            <div class='modal-footer'>
                <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bagikan Profil -->
<div class='modal fade' id='shareModal' tabindex='-1' aria-labelledby='shareModalLabel' aria-hidden='true'>
    <div class='modal-dialog'>
        <div class='modal-content'>
            <div class='modal-header bg-info text-white'>
                <h5 class='modal-title' id='shareModalLabel'>
                    <i class='bi bi-share'></i> Bagikan Profil
                </h5>
                <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal' aria-label='Close'></button>
            </div>
            <div class='modal-body'>
                <p class='mb-3'><strong>Bagikan profil Anda melalui:</strong></p>
                <div class='d-grid gap-2'>
                    <button type='button' class='btn btn-light border' onclick='shareToSocial("facebook")'>
                        <i class='bi bi-facebook'></i> Facebook
                    </button>
                    <button type='button' class='btn btn-light border' onclick='shareToSocial("twitter")'>
                        <i class='bi bi-twitter'></i> Twitter
                    </button>
                    <button type='button' class='btn btn-light border' onclick='shareToSocial("whatsapp")'>
                        <i class='bi bi-whatsapp'></i> WhatsApp
                    </button>
                    <button type='button' class='btn btn-light border' onclick='copyProfileLink()'>
                        <i class='bi bi-link-45deg'></i> Copy Link
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function shareToSocial(platform) {
        const profileUrl = window.location.href;
        const message = 'Lihat profil saya: ' + profileUrl;

        let shareUrl = '';
        switch (platform) {
            case 'facebook':
                shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(profileUrl);
                break;
            case 'twitter':
                shareUrl = 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(profileUrl) + '&text=' + encodeURIComponent(message);
                break;
            case 'whatsapp':
                shareUrl = 'https://wa.me/?text=' + encodeURIComponent(message);
                break;
        }

        if (shareUrl) {
            window.open(shareUrl, '_blank');
        }
    }

    function copyProfileLink() {
        const profileUrl = window.location.href;
        navigator.clipboard.writeText(profileUrl).then(() => {
            alert('Link profil telah disalin ke clipboard!');
        }).catch(() => {
            alert('Gagal menyalin link');
        });
    }
</script>

<?= $this->endSection() ?>