<?php

$query = "
    SELECT 
        st.*, 
        u.name AS pembuat,
        sp.user_id AS petugas_id,
        up.name AS petugas_nama,
        pd.pangkat,
        pd.jabatan
    FROM surat_tugas st
    JOIN users u ON st.created_by = u.id
    LEFT JOIN surat_petugas sp ON st.id = sp.surat_id
    LEFT JOIN users up ON sp.user_id = up.id
    LEFT JOIN pegawai_detail pd ON sp.user_id = pd.user_id
    ORDER BY st.created_at DESC
";

$result = $conn->query($query);

$suratData = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['id'];

    if (!isset($suratData[$id])) {
        $suratData[$id] = [
            'id' => $id,
            'nomor_surat' => $row['nomor_surat'],
            'lokasi' => $row['lokasi'],
            'volume' => $row['volume'],
            'tgl_dikeluarkan' => $row['tgl_dikeluarkan'],
            'pembuat' => $row['pembuat'],
            'created_at' => $row['created_at'],
            'petugas' => []
        ];
    }

    if ($row['petugas_nama']) {
        $suratData[$id]['petugas'][] = [
            'nama_nip' => $row['petugas_nama'],
            'pangkat' => $row['pangkat'] ?? '-',
            'jabatan' => $row['jabatan'] ?? '-'
        ];
    }
}

?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Monitoring Surat Tugas</h4>

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Daftar Surat Tugas</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="exportSelected()">Export
                            Terpilih</button>
                        <button class="btn btn-outline-success btn-sm" onclick="exportAll()">Export Semua</button>
                    </div>
                </div>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive text-nowrap p-3">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Lokasi</th>
                                <th>Volume</th>
                                <th>Tanggal</th>
                                <th>Pembuat</th>
                                <th>Daftar Petugas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($suratData as $s): ?>
                                <tr>
                                    <td><input type="checkbox" class="surat-checkbox" value="<?= $s['id'] ?>"></td>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($s['nomor_surat']) ?></td>
                                    <td><?= htmlspecialchars($s['lokasi']) ?></td>
                                    <td><?= htmlspecialchars($s['volume']) ?></td>
                                    <td><?= htmlspecialchars($s['tgl_dikeluarkan']) ?></td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($s['pembuat']) ?></span></td>
                                    <td>
                                        <?php if (count($s['petugas']) > 0): ?>
                                            <table class="table table-sm mb-0 table-bordered">
                                                <thead class="table-light">
                                                    <tr style="text-align: center;">
                                                        <th style="padding: 4px;">Nama / NIP</th>
                                                        <th style="padding: 4px;">Pangkat</th>
                                                        <th style="padding: 4px;">Jabatan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($s['petugas'] as $p): ?>
                                                        <tr>
                                                            <td style="padding: 4px;"><?= htmlspecialchars($p['nama_nip']) ?></td>
                                                            <td style="padding: 4px;"><?= htmlspecialchars($p['pangkat']) ?></td>
                                                            <td style="padding: 4px;"><?= htmlspecialchars($p['jabatan']) ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <em class="text-muted">Tidak ada petugas</em>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $s['id'] ?>">Edit</button>
                                        <a href="?q=delete_monitoring&id=<?= $s['id'] ?>"
                                            onclick="return confirm('Yakin ingin menghapus surat ini?')"
                                            class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $s['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="?q=edit_monitoring" method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Surat Tugas</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                                    <div class="mb-3">
                                                        <label>Nomor Surat</label>
                                                        <input type="text" name="nomor_surat"
                                                            value="<?= htmlspecialchars($s['nomor_surat']) ?>"
                                                            class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Lokasi</label>
                                                        <input type="text" name="lokasi"
                                                            value="<?= htmlspecialchars($s['lokasi']) ?>"
                                                            class="form-control">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Volume</label>
                                                        <input type="text" name="volume"
                                                            value="<?= htmlspecialchars($s['volume']) ?>"
                                                            class="form-control">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Tanggal Dikeluarkan</label>
                                                        <input type="text" name="tgl_dikeluarkan"
                                                            value="<?= htmlspecialchars($s['tgl_dikeluarkan']) ?>"
                                                            class="form-control">
                                                    </div>
                                                    <hr>
                                                    <h6 class="mb-2">Petugas Ukur</h6>
                                                    <div id="edit-petugas-wrapper<?= $s['id'] ?>">
                                                        <?php if (count($s['petugas']) > 0): ?>
                                                            <?php foreach ($s['petugas'] as $p): ?>
                                                                <div class="row g-2 mb-2">
                                                                    <div class="col-6">
                                                                        <input type="text" name="nama_nip[]" class="form-control"
                                                                            placeholder="Nama / NIP"
                                                                            value="<?= htmlspecialchars($p['nama_nip']) ?>">
                                                                    </div>
                                                                    <div class="col-3">
                                                                        <input type="text" name="pangkat[]" class="form-control"
                                                                            placeholder="Pangkat"
                                                                            value="<?= htmlspecialchars($p['pangkat']) ?>">
                                                                    </div>
                                                                    <div class="col-3">
                                                                        <input type="text" name="jabatan[]" class="form-control"
                                                                            placeholder="Jabatan"
                                                                            value="<?= htmlspecialchars($p['jabatan']) ?>">
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <div class="text-muted">Tidak ada petugas</div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-secondary"
                                                        onclick="addEditPetugas('<?= $s['id'] ?>')">+ Tambah
                                                        Petugas</button>

                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if (empty($suratData)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada data surat tugas</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


<script>
    function addEditPetugas(id) {
        const wrapper = document.getElementById("edit-petugas-wrapper" + id);
        const div = document.createElement("div");
        div.className = "row g-2 mb-2";
        div.innerHTML = `
        <div class="col-6">
            <input type="text" name="nama_nip[]" class="form-control" placeholder="Nama / NIP">
        </div>
        <div class="col-3">
            <input type="text" name="pangkat[]" class="form-control" placeholder="Pangkat">
        </div>
        <div class="col-3">
            <input type="text" name="jabatan[]" class="form-control" placeholder="Jabatan">
        </div>
    `;
        wrapper.appendChild(div);
    }
</script>

<script>
    // Checkbox Select All
    document.getElementById("select-all").addEventListener("change", function() {
        document.querySelectorAll(".surat-checkbox").forEach(cb => cb.checked = this.checked);
    });

    function exportSelected() {
        const selectedIds = Array.from(document.querySelectorAll(".surat-checkbox:checked"))
            .map(cb => cb.value);

        if (selectedIds.length === 0) {
            alert("Pilih setidaknya satu surat terlebih dahulu.");
            return;
        }

        const form = document.createElement("form");
        form.method = "POST";
        form.action = "export_monitoring.php";
        form.target = "_blank";

        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "selected_ids";
        input.value = selectedIds.join(",");
        form.appendChild(input);

        document.body.appendChild(form);
        form.submit();
        form.remove();
    }

    function exportAll() {
        window.open("export_monitoring.php?all=true", "_blank");
    }
</script>