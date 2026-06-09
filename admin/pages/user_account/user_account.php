<?php
// Ambil semua data user
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Manajemen User</h4>

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Daftar Pengguna</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah User</button>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <tr>
                                <td><img src="<?= $u['path_photo'] ?: 'assets/img/avatars/default.png' ?>" width="40"
                                        class="rounded-circle"></td>
                                <td><?= $u['name'] ?></td>
                                <td><?= $u['username'] ?></td>
                                <td><?= $u['email'] ?></td>
                                <td><?= ucfirst($u['role']) ?></td>
                                <td>
                                    <?php if ($u['id'] != $_SESSION['id']): ?>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $u['id'] ?>">Edit</button>
                                        <a href="?q=delete_user_account&id=<?= $u['id'] ?>"
                                            onclick="return confirm('Yakin ingin menghapus?')"
                                            class="btn btn-sm btn-danger">Delete</a>
                                    <?php else: ?>
                                        <span class="badge bg-label-secondary">Akun Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <?php if ($u['id'] != $_SESSION['id']): ?>
                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $u['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="?q=edit_user_account" method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit User</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                                    <div class="mb-3">
                                                        <label>Nama</label>
                                                        <input type="text" name="name" value="<?= $u['name'] ?>"
                                                            class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Username</label>
                                                        <input type="text" name="username" value="<?= $u['username'] ?>"
                                                            class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Email</label>
                                                        <input type="email" name="email" value="<?= $u['email'] ?>"
                                                            class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Role</label>
                                                        <select name="role" class="form-control">
                                                            <option value="admin"
                                                                <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                            <option value="pegawai"
                                                                <?= $u['role'] == 'pegawai' ? 'selected' : '' ?>>Pegawai
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary" type="submit">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalAdd" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="?q=add_user_account" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="pegawai">Pegawai</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>