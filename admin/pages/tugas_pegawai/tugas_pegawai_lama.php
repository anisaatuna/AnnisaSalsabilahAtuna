<?php

if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['pegawai', 'admin'])) {
    header("Location: ./");
    exit();
}


// Tampilkan daftar tugas
$query = "
    SELECT 
        st.id AS surat_id,
        st.nomor_surat, 
        st.lokasi, 
        st.mulai AS tanggal_pelaksanaan,
        kp.status
    FROM surat_tugas st
    JOIN surat_petugas sp ON st.id = sp.surat_id
    LEFT JOIN kehadiran_petugas kp ON sp.surat_id = kp.surat_id AND sp.user_id = kp.user_id
    WHERE sp.user_id = ?
    ORDER BY st.mulai DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Tugas Saya</h4>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Surat Tugas</h5>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive text-nowrap p-3">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Lokasi</th>
                                <th>Tanggal Pelaksanaan</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['nomor_surat']) ?></td>
                                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_pelaksanaan'])) ?></td>
                                        <td>
                                            <?php if ($row['status'] === 'hadir'): ?>
                                                <span class="badge bg-success">Sudah Hadir</span>
                                            <?php else: ?>
                                                <form method="POST" action="?q=proses_kehadiran_pegawai"
                                                    id="form-kehadiran-<?= $row['surat_id'] ?>">
                                                    <input type="hidden" name="surat_id" value="<?= $row['surat_id'] ?>">
                                                    <input type="hidden" name="lat" id="lat-<?= $row['surat_id'] ?>">
                                                    <input type="hidden" name="lng" id="lng-<?= $row['surat_id'] ?>">
                                                    <button type="button" class="btn btn-sm btn-success mb-2"
                                                        onclick="konfirmasiHadir(<?= $row['surat_id'] ?>)"
                                                        id="btn-<?= $row['surat_id'] ?>">
                                                        Konfirmasi Hadir
                                                    </button>
                                                    <div id="map-<?= $row['surat_id'] ?>"
                                                        style="height: 200px; display: none; border: 1px solid #ccc;"></div>
                                                </form>
                                            <?php endif; ?>
                                        </td>

                                    </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada tugas</td>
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
    function konfirmasiHadir(suratId) {
        if (!navigator.geolocation) {
            alert("Browser tidak mendukung geolocation.");
            return;
        }

        const allow = confirm("Izinkan akses lokasi Anda?");
        if (!allow) return;

        const btn = document.getElementById(`btn-${suratId}`);
        btn.disabled = true;
        btn.innerText = "Mengambil lokasi...";

        // navigator.geolocation.getCurrentPosition(
        //     function(position) {
        //         const lat = position.coords.latitude;
        //         const lng = position.coords.longitude;

        //         document.getElementById(`lat-${suratId}`).value = lat;
        //         document.getElementById(`lng-${suratId}`).value = lng;

        //         // Tampilkan peta
        //         const mapContainer = document.getElementById(`map-${suratId}`);
        //         mapContainer.style.display = 'block';
        //         mapContainer.innerHTML = ""; // reset map sebelumnya

        //         const map = L.map(`map-${suratId}`).setView([lat, lng], 17);
        //         L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //             maxZoom: 19
        //         }).addTo(map);
        //         L.marker([lat, lng]).addTo(map)
        //             .bindPopup("Lokasi Anda")
        //             .openPopup();

        //         btn.innerText = "Konfirmasi Hadir Sekarang?";
        //         btn.disabled = false;

        //         // Optional: klik ulang submit form
        //         btn.onclick = () => document.getElementById(`form-kehadiran-${suratId}`).submit();
        //     },
        //     function(error) {
        //         alert("Gagal mengambil lokasi: " + error.message);
        //         btn.disabled = false;
        //         btn.innerText = "Konfirmasi Hadir";
        //     }, {
        //         enableHighAccuracy: true,
        //         timeout: 20000,
        //         maximumAge: 0
        //     }
        // );


        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                document.getElementById(`lat-${suratId}`).value = lat;
                document.getElementById(`lng-${suratId}`).value = lng;

                // Tampilkan peta
                const mapContainer = document.getElementById(`map-${suratId}`);
                mapContainer.style.display = 'block';
                mapContainer.innerHTML = ""; // reset map sebelumnya

                const map = L.map(`map-${suratId}`).setView([lat, lng], 17);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(map);
                L.marker([lat, lng]).addTo(map)
                    .bindPopup("Lokasi Anda")
                    .openPopup();

                // Tambahkan div untuk alamat jika belum ada
                let addressContainer = document.getElementById(`alamat-${suratId}`);
                if (!addressContainer) {
                    addressContainer = document.createElement('div');
                    addressContainer.id = `alamat-${suratId}`;
                    addressContainer.style.marginTop = '8px';
                    addressContainer.style.fontSize = '8px';
                    addressContainer.innerHTML = '<em>Mengambil nama jalan...</em>';
                    mapContainer.parentNode.appendChild(addressContainer);
                }

                // Reverse Geocoding via Nominatim
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.display_name) {
                            addressContainer.innerHTML = `<strong>Lokasi Anda:</strong> ${data.display_name}`;
                        } else {
                            addressContainer.innerHTML = "<em>Alamat tidak ditemukan.</em>";
                        }
                    })
                    .catch(() => {
                        addressContainer.innerHTML = "<em>Gagal mengambil alamat.</em>";
                    });

                btn.innerText = "Konfirmasi Hadir Sekarang?";
                btn.disabled = false;

                // Klik kedua submit form
                btn.onclick = () => document.getElementById(`form-kehadiran-${suratId}`).submit();
            },
        );
    }
</script>