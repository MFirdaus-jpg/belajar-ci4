<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class='d-flex justify-content-between align-items-center mb-4'>
    <div>
        <h2><i class='bi bi-people'></i> Manajemen Pengguna</h2>
        <p class='text-muted mb-0'>Kelola daftar akun pengguna. Admin tidak dapat menonaktifkan atau mengubah role akun miliknya sendiri.</p>
    </div>
</div>

<div class='card'>
    <div class='card-header'>
        <strong>Daftar Pengguna</strong>
    </div>
    <div class='card-body p-0'>
        <div class='table-responsive'>
            <table class='table table-hover mb-0'>
                <thead class='table-light'>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th class='text-end'>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan='8' class='text-center text-muted py-4'>Tidak ada pengguna ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $index => $user): ?>
                            <?php $isSelf = ((int) $user['id'] === $currentUserId); ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($user['nama_lengkap']) ?></td>
                                <td><?= esc($user['username']) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td>
                                    <span class='badge bg-<?= $user['role'] === 'admin' ? 'primary' : ($user['role'] === 'petugas' ? 'info' : 'secondary') ?>'>
                                        <?= esc($user['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class='badge bg-<?= $user['aktif'] ? 'success' : 'secondary' ?>'>
                                        <?= $user['aktif'] ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td><?= format_tanggal($user['created_at']) ?></td>
                                <td class='text-end'>
                                    <?php if ($isSelf): ?>
                                        <div class='text-muted small'>Aksi dibatasi untuk akun Anda sendiri.</div>
                                    <?php else: ?>
                                        <div class='d-flex flex-column align-items-end gap-2'>
                                            <form method='post' action='<?= base_url("admin/pengguna/aktifkan/{$user['id']}") ?>'>
                                                <?= csrf_field() ?>
                                                <button type='submit' class='btn btn-sm <?= $user['aktif'] ? 'btn-outline-danger' : 'btn-outline-success' ?>'>
                                                    <?= $user['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                </button>
                                            </form>
                                            <form method='post' action='<?= base_url("admin/pengguna/ubah-role/{$user['id']}") ?>' class='d-flex gap-2'>
                                                <?= csrf_field() ?>
                                                <select name='role' class='form-select form-select-sm'>
                                                    <?php foreach ($roles as $role): ?>
                                                        <option value='<?= esc($role) ?>' <?= $role === $user['role'] ? 'selected' : '' ?>><?= esc($role) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type='submit' class='btn btn-sm btn-outline-primary'>Ubah</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>