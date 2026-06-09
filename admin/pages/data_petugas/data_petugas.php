<?php
$pegawai = $conn->query("
    SELECT u.id, u.name, u.username, u.email, pd.pangkat, pd.jabatan
    FROM users u
    LEFT JOIN pegawai_detail pd ON u.id = pd.user_id
    WHERE u.role = 'pegawai'
    ORDER BY u.name ASC
");
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Data Pangkat & Jabatan Petugas</h4>

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Daftar Pegawai</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdd">+ Tambah
                    Detail</button>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive text-nowrap p-3">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Pangkat / Golongan</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($row = $pegawai->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['pangkat'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['jabatan'] ?? '-') ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $row['id'] ?>">Edit</button>
                                        <a href="?q=delete_data_petugas&id=<?= $row['id'] ?>"
                                            onclick="return confirm('Hapus data pegawai ini?')"
                                            class="btn btn-sm btn-danger">Hapus</a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="?q=edit_data_petugas" method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Detail Pegawai</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                                    <div class="mb-3">
                                                        <label>Pangkat / Golongan</label>
                                                        <input type="text" name="pangkat" class="form-control"
                                                            value="<?= htmlspecialchars($row['pangkat'] ?? '') ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Jabatan</label>
                                                        <input type="text" name="jabatan" class="form-control"
                                                            value="<?= htmlspecialchars($row['jabatan'] ?? '') ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary" type="submit">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>

                            <?php if ($pegawai->num_rows === 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada data pegawai</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?q=add_data_petugas" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Detail Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih Pegawai</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Pilih Pegawai --</option>
                            <?php
                            $belumAda = $conn->query("
                                SELECT id, name FROM users
                                WHERE role = 'pegawai' AND id NOT IN (SELECT user_id FROM pegawai_detail)
                            ");
                            while ($u = $belumAda->fetch_assoc()) {
                                echo "<option value='{$u['id']}'>{$u['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Pangkat / Golongan</label>
                        <input type="text" name="pangkat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>