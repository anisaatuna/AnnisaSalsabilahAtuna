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
        st.lokasi_lat,
        st.lokasi_lng,
        st.radius_m,
        kp.status
    FROM surat_tugas st
    JOIN surat_petugas sp ON st.id = sp.surat_id
    LEFT JOIN kehadiran_petugas kp 
        ON sp.surat_id = kp.surat_id 
       AND sp.user_id = kp.user_id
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
                                                    <input type="hidden" name="accuracy" id="acc-<?= $row['surat_id'] ?>">

                                                    <button type="button" class="btn btn-sm btn-success mb-2"
                                                        onclick="konfirmasiHadir(<?= $row['surat_id'] ?>)"
                                                        id="btn-<?= $row['surat_id'] ?>"
                                                        data-tlat="<?= htmlspecialchars($row['lokasi_lat'] ?? '') ?>"
                                                        data-tlng="<?= htmlspecialchars($row['lokasi_lng'] ?? '') ?>"
                                                        data-radius="<?= (int)($row['radius_m'] ?? 150) ?>">
                                                        Konfirmasi Hadir
                                                    </button>

                                                    <div id="map-<?= $row['surat_id'] ?>"
                                                        style="height: 200px; display:none; border:1px solid #ccc;"></div>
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
    // Haversine (meter)
    function haversine(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const toRad = d => d * Math.PI / 180;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
            Math.sin(dLon / 2) ** 2;
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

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

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const acc = Math.round(position.coords.accuracy || 0);

                // Set hidden fields
                document.getElementById(`lat-${suratId}`).value = lat;
                document.getElementById(`lng-${suratId}`).value = lng;
                const accInput = document.getElementById(`acc-${suratId}`);
                if (accInput) accInput.value = acc;

                // Ambil target lokasi tugas dari atribut data di tombol (kita isi di PHP)
                const targetLat = parseFloat(btn.getAttribute('data-tlat'));
                const targetLng = parseFloat(btn.getAttribute('data-tlng'));
                const radiusM = parseInt(btn.getAttribute('data-radius'), 10) || 150;

                // Siapkan Map
                const mapContainer = document.getElementById(`map-${suratId}`);
                mapContainer.style.display = 'block';
                mapContainer.innerHTML = "";

                const map = L.map(`map-${suratId}`).setView([lat, lng], 17);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(map);

                // Marker posisi user
                L.marker([lat, lng]).addTo(map).bindPopup("Lokasi Anda").openPopup();

                // Jika koordinat tugas tersedia, tampilkan target + radius & hitung jarak
                let distanceText = '';
                if (!isNaN(targetLat) && !isNaN(targetLng)) {
                    // Marker lokasi tugas
                    L.marker([targetLat, targetLng]).addTo(map).bindPopup("Lokasi Tugas");

                    // Lingkaran radius
                    L.circle([targetLat, targetLng], {
                        radius: radiusM
                    }).addTo(map);

                    // Hitung jarak
                    const d = Math.round(haversine(lat, lng, targetLat, targetLng));
                    distanceText = `Jarak ke lokasi tugas: ${d} m (radius: ${radiusM} m)`;
                } else {
                    distanceText = 'Koordinat tugas belum diatur (hubungi admin).';
                }

                // Info alamat + jarak + akurasi
                let info = document.getElementById(`alamat-${suratId}`);
                if (!info) {
                    info = document.createElement('div');
                    info.id = `alamat-${suratId}`;
                    info.style.marginTop = '8px';
                    info.style.fontSize = '12px';
                    mapContainer.parentNode.appendChild(info);
                }
                info.innerHTML = `<em>Mengambil nama jalan...</em><br>${distanceText}<br>Akurasi perangkat: ${acc} m`;

                // Ambil alamat (reverse geocode) — non-kritis
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(r => r.json())
                    .then(d => {
                        if (d.display_name) {
                            info.innerHTML =
                                `<strong>Lokasi Anda:</strong> ${d.display_name}<br>${distanceText}<br>Akurasi perangkat: ${acc} m`;
                        } else {
                            info.innerHTML =
                                `<em>Alamat tidak ditemukan.</em><br>${distanceText}<br>Akurasi perangkat: ${acc} m`;
                        }
                    })
                    .catch(() => {
                        info.innerHTML =
                            `<em>Gagal mengambil alamat.</em><br>${distanceText}<br>Akurasi perangkat: ${acc} m`;
                    });

                // Enable tombol submit
                btn.innerText = "Konfirmasi Hadir Sekarang?";
                btn.disabled = false;
                btn.onclick = () => document.getElementById(`form-kehadiran-${suratId}`).submit();
            },
            function(error) {
                alert("Gagal mengambil lokasi: " + error.message);
                const btn = document.getElementById(`btn-${suratId}`);
                btn.disabled = false;
                btn.innerText = "Konfirmasi Hadir";
            }, {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            }
        );
    }
</script>