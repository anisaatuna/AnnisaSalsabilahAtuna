<?php
$query = "
    SELECT 
        st.id AS surat_id, st.nomor_surat, st.lokasi, st.volume, st.tgl_dikeluarkan,
        u.name AS pembuat, st.created_at,
        up.id AS petugas_id, up.name AS petugas_nama, pd.pangkat, pd.jabatan,
        kp.lat, kp.lng, kp.waktu
    FROM surat_tugas st
    JOIN users u ON st.created_by = u.id
    LEFT JOIN surat_petugas sp ON st.id = sp.surat_id
    LEFT JOIN users up ON sp.user_id = up.id
    LEFT JOIN pegawai_detail pd ON sp.user_id = pd.user_id
    LEFT JOIN kehadiran_petugas kp ON kp.surat_id = st.id AND kp.user_id = sp.user_id
    ORDER BY st.created_at DESC, st.id DESC
";

$result = $conn->query($query);

$suratData = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['surat_id'];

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

    if ($row['petugas_id']) {
        $suratData[$id]['petugas'][] = [
            'nama' => $row['petugas_nama'],
            'pangkat' => $row['pangkat'] ?? '-',
            'jabatan' => $row['jabatan'] ?? '-',
            'lat' => $row['lat'],
            'lng' => $row['lng'],
            'waktu' => $row['waktu']
        ];
    }
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Monitoring Kehadiran Petugas</h4>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Surat Tugas & Kehadiran</h5>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive text-nowrap p-3">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Pembuat</th>
                                <th>Daftar Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($suratData as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($s['nomor_surat']) ?></td>
                                    <td><?= htmlspecialchars($s['lokasi']) ?></td>
                                    <td><?= htmlspecialchars($s['tgl_dikeluarkan']) ?></td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($s['pembuat']) ?></span></td>
                                    <td>
                                        <?php if (count($s['petugas']) > 0): ?>
                                            <table class="table table-sm mb-0 table-bordered">
                                                <thead class="table-light">
                                                    <tr style="text-align: center;">
                                                        <th style="padding: 4px;">Nama</th>
                                                        <th style="padding: 4px;">Pangkat</th>
                                                        <th style="padding: 4px;">Jabatan</th>
                                                        <th style="padding: 4px;">Kehadiran</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($s['petugas'] as $p): ?>
                                                        <tr>
                                                            <td style="padding: 4px;"><?= htmlspecialchars($p['nama']) ?></td>
                                                            <td style="padding: 4px;"><?= htmlspecialchars($p['pangkat']) ?></td>
                                                            <td style="padding: 4px;"><?= htmlspecialchars($p['jabatan']) ?></td>
                                                            <td style="padding: 4px;">
                                                                <?php if ($p['lat'] && $p['lng']): ?>
                                                                    <span class="badge bg-success">Hadir</span><br>
                                                                    <small><?= date('d M Y H:i', strtotime($p['waktu'])) ?></small><br>
                                                                    <a href="https://www.google.com/maps?q=<?= $p['lat'] ?>,<?= $p['lng'] ?>"
                                                                        target="_blank">
                                                                        📍 Lihat Lokasi
                                                                    </a>
                                                                <?php else: ?>
                                                                    <span class="badge bg-secondary">Belum Hadir</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <em class="text-muted">Tidak ada petugas</em>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($suratData)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data surat tugas</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>