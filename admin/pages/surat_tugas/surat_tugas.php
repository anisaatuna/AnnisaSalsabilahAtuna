<?php
$pegawai = $conn->query("
    SELECT u.id, u.name, d.pangkat, d.jabatan 
    FROM users u 
    LEFT JOIN pegawai_detail d ON u.id = d.user_id 
    WHERE u.role = 'pegawai'
");

$petugas_options = "";
while ($p = $pegawai->fetch_assoc()) {
    $id = $p['id'];
    $name = htmlspecialchars($p['name']);
    $pangkat = htmlspecialchars($p['pangkat'] ?? '-');
    $jabatan = htmlspecialchars($p['jabatan'] ?? '-');

    $petugas_options .= "<option value='$id' data-pangkat='$pangkat' data-jabatan='$jabatan'>$name</option>";
}
?>


<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Pembuatan Surat Tugas</h4>
            <button class="btn btn-success btn-sm" onclick="exportSurat()">Export Surat</button>
        </div>


        <div class="row">
            <!-- KIRI: FORM -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <h5 class="card-header">Form Data Surat</h5>
                    <div class="card-body">
                        <form id="formSurat">
                            <div class="mb-3">
                                <label class="form-label">Nomor Surat</label>
                                <input type="text" name="nomor" class="form-control" required />
                            </div>
                            <div class="mb-3">
                                <div id="petugas-wrapper">
                                    <div class="row g-2 mb-2 petugas-item">
                                        <div class="col-12">
                                            <select name="petugas_ids[]" class="form-select" required
                                                onchange="updatePreview()">
                                                <option value="">Pilih Petugas</option>
                                                <?= $petugas_options ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-sm btn-secondary" onclick="addPetugasDropdown()">+
                                    Tambah Petugas</button>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Isi Tugas</label>
                                <textarea name="isi" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Volume</label>
                                <input type="text" name="volume" class="form-control" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Waktu Pelaksanaan</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="date" name="mulai" class="form-control" placeholder="Mulai" />
                                    </div>
                                    <div class="col-6">
                                        <input type="date" name="selesai" class="form-control" placeholder="Selesai" />
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">DI I (Biaya)</label>
                                <input type="text" name="di1" class="form-control" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">DI II (Biaya)</label>
                                <input type="text" name="di2" class="form-control" />
                            </div>
                            <!-- Tambahan Akhir Surat -->
                            <div class="mb-3">
                                <label class="form-label">Dikeluarkan di</label>
                                <input type="text" name="dikeluarkan" class="form-control"
                                    placeholder="Contoh: TOMOHON">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Dikeluarkan</label>
                                <input type="text" name="tgl_dikeluarkan" class="form-control"
                                    placeholder="Contoh: 17 Desember 2024">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Pemohon</label>
                                <input type="text" name="pemohon" class="form-control"
                                    placeholder="Contoh: JAN BENEDICTUS KAWATAK">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Pejabat</label>
                                <input type="text" name="pejabat" class="form-control"
                                    placeholder="Contoh: Wasib Susanto, S.ST., M.H.">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NIP Pejabat</label>
                                <input type="text" name="nip_pejabat" class="form-control"
                                    placeholder="Contoh: 197506241999031002">
                            </div>

                            <!-- KOORDINAT & RADIUS (untuk geo-fence) -->
                            <div class="mb-3">
                                <label class="form-label">Koordinat Lokasi (Lat, Lng) & Radius (meter)</label>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <input type="text" name="lokasi_lat" class="form-control"
                                            placeholder="Latitude" />
                                    </div>
                                    <div class="col-4">
                                        <input type="text" name="lokasi_lng" class="form-control"
                                            placeholder="Longitude" />
                                    </div>
                                    <div class="col-4">
                                        <input type="number" name="radius_m" class="form-control"
                                            placeholder="Radius (m)" value="150" />
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btn-open-map">Pilih
                                        di Peta</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                        id="btn-use-my-location">Gunakan Lokasi Saya</button>
                                </div>
                            </div>

                            <!-- MAP PICKER (disembunyikan dulu) -->
                            <div id="mapPicker"
                                style="height:320px; display:none; border:1px solid #ddd; border-radius:6px;"></div>
                            <small class="text-muted d-block mt-1">Klik pada peta untuk menetapkan koordinat. Lingkaran
                                menunjukkan radius validasi check-in.</small>


                        </form>
                    </div>
                </div>
            </div>

            <!-- KANAN: PREVIEW -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body" style="background: #fff; min-height: 500px">
                        <div id="previewSurat" style="font-family: 'Times New Roman'; color: #000">
                            <div
                                style="display: flex; align-items: center; gap: 1px; border-bottom: 3px double #000; padding-bottom: 5px; margin-bottom: 15px;">
                                <img src="./assets/surat/logo_bpn.png" alt="Logo ATR/BPN" style="height: 90px;" />

                                <span style="text-align: center; width: 100%; display: inline-block; line-height: 1.1;">
                                    <span style="font-weight: bold; font-size: 19px; color: black;">
                                        KEMENTERIAN AGRARIA DAN TATA RUANG/
                                    </span><br />
                                    <span style="font-weight: bold; font-size: 19px; color: black;">
                                        BADAN PERTANAHAN NASIONAL
                                    </span><br />
                                    <span style="font-weight: bold; font-size: 13px; color: black;">
                                        KANTOR PERTANAHAN KOTA TOMOHON<br />
                                        PROVINSI SULAWESI UTARA
                                    </span><br />
                                    <span style="font-size: 12px;">
                                        Jl. Polres Pinaras Tomohon - 95431 <span style="font-style:italic;">email:
                                            kot-tomohon@atrbpn.go.id,
                                            website:
                                            https://kot-tomohon.atrbpn.go.id/</span>
                                    </span>
                                </span>
                            </div>

                            <h4 style="text-align: center; font-size: 16px; color:black">
                                SURAT TUGAS PENGUKURAN
                            </h4>
                            <p style="text-align: center">
                                Nomor: <span id="p_nomor">-</span>
                            </p>
                            <p>Dengan ini Kepala Kantor menugaskan kepada :</p>

                            <ol style="padding-left: 15px">
                                <li>
                                    Petugas Ukur <span style="margin-left: 100px">:</span>
                                    <ol type="a" style="padding-left: 15px">
                                        <li>
                                            <table
                                                style="width: 95%; border-collapse: collapse; border: 1px solid #000;">
                                                <thead>
                                                    <tr style="text-align: center">
                                                        <th style="border: 1px solid #000; padding: 4px">
                                                            No.
                                                        </th>
                                                        <th style="border: 1px solid #000; padding: 4px">
                                                            Nama / NIP
                                                        </th>
                                                        <th style="border: 1px solid #000; padding: 4px">
                                                            Pangkat / Golongan
                                                        </th>
                                                        <th style="border: 1px solid #000; padding: 4px">
                                                            Jabatan
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="preview_petugas">
                                                    <tr>
                                                        <td colspan="4" style="text-align: center; padding: 4px">
                                                            Belum ada data
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </li>
                                        <li>
                                            Dengan tugas<span style="margin-left: 90px">:</span>
                                            <span id="p_isi">-</span>
                                        </li>
                                    </ol>
                                </li>

                                <li>
                                    Lokasi dan Volume Kegiatan :
                                    <ol type="a" style="padding-left: 15px">
                                        <li>
                                            Lokasi <span style="margin-left: 128px">:</span>
                                            <span id="p_lokasi">-</span>
                                        </li>
                                        <li>
                                            Volume <span style="margin-left: 122px">:</span>
                                            <span id="p_volume">-</span>
                                        </li>
                                    </ol>
                                </li>

                                <li>
                                    Waktu :
                                    <ol type="a" style="padding-left: 15px">
                                        <li>
                                            Mulai Tanggal <span style="margin-left: 82px">:</span>
                                            <span id="p_mulai">-</span>
                                        </li>
                                        <li>
                                            Sampai Tanggal <span style="margin-left: 73px">:</span>
                                            <span id="p_selesai">-</span>
                                        </li>
                                    </ol>
                                </li>

                                <li>
                                    Biaya dibebankan pada :
                                    <ol type="a" style="padding-left: 15px">
                                        <li>
                                            DI <span style="margin-left: 153px">:</span>
                                            <span id="DI">-</span>
                                        </li>
                                        <li>
                                            DI <span style="margin-left: 153px">:</span>
                                            <span id="DII">-</span>
                                        </li>
                                    </ol>
                                </li>

                                <li>Hasil Pelaksanaan Tugas supaya dilaporkan.</li>
                            </ol>

                            <p>
                                Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan penuh
                                tanggung jawab dan dipergunakan sebagaimana mestinya.
                            </p>

                            <!-- Tambahan Akhir Surat (Setelah Kalimat Penutup) -->
                            <div
                                style="margin-top: 50px; display: flex; justify-content: space-between; font-size: 13px;">
                                <!-- KIRI -->
                                <div style="width: 45%;">
                                    <div style="margin-top: 65px;">
                                        <p style="margin: 0;">Bahwa benar Petugas Ukur telah datang<br>ke lokasi<br>Pada
                                            Tanggal</p>
                                    </div>
                                    <div style="margin-top: 85px;">
                                        <p style="margin: 0;">Mengetahui</p>
                                        <p style="margin: 0;">Nama Pemohon: <strong><span
                                                    id="p_pemohon">-</span></strong></p>
                                    </div>
                                </div>
                                <!-- KANAN -->
                                <div style="width: 50%; text-align: left;">
                                    <table style="width: 100%; font-size: 13px;">
                                        <tr>
                                            <td style="width: 40%;">Dikeluarkan di</td>
                                            <td>: <span id="p_dikeluarkan">-</span></td>
                                        </tr>
                                        <tr>
                                            <td>Pada Tanggal</td>
                                            <td>: <span id="p_tgl_dikeluarkan">-</span></td>
                                        </tr>
                                    </table>

                                    <hr style="border: 1px solid #000; margin: 10px 0;">

                                    <div style="text-align: center;">
                                        <p style="margin: 0;">Atas Nama Kepala Kantor Pertanahan</p>
                                        <p style="margin: 0;">Kota Tomohon</p>
                                        <p style="margin: 0;">Kepala Seksi Survei dan Pemetaan</p>

                                        <div style="margin-top: 111px;">
                                            <hr
                                                style="border: 1px solid #000; margin: 10px auto 4px auto; width: 100%;">
                                            <p style="margin: 0;"><strong><span id="p_pejabat">-</span></strong></p>
                                            <p style="margin: 0;">NIP : <span id="p_nip_pejabat">-</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                style="margin-top: 20px; text-align: center; font-weight: bold; font-size: 12px; color:blue;">
                                <em>Melayani, Profesional, Terpercaya</em>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
    function addPetugas() {
        const wrapper = document.getElementById("petugas-wrapper");
        const item = document.createElement("div");
        item.className = "row g-2 mb-2 petugas-item";
        item.innerHTML = `
        <div class="col-6">
            <input type="text" name="nama_nip[]" class="form-control" placeholder="Nama / NIP">
        </div>
        <div class="col-3">
            <input type="text" name="pangkat[]" class="form-control" placeholder="Pangkat / Gol">
        </div>
        <div class="col-3">
            <input type="text" name="jabatan[]" class="form-control" placeholder="Jabatan">
        </div>
    `;
        wrapper.appendChild(item);
        item.querySelectorAll("input").forEach((input) => {
            input.addEventListener("input", updatePreview);
        });
        updatePreview(); // ✅ pastikan preview langsung diperbarui
    }


    function bindLiveUpdate() {
        document.querySelectorAll('#formSurat input, #formSurat textarea').forEach(el => {
            el.addEventListener("input", updatePreview);
        });
    }


    function safeSet(id, value) {
        const el = document.getElementById(id);
        if (el) el.innerText = value || "-";
    }

    function updatePreview() {
        const f = document.forms["formSurat"];
        safeSet("p_nomor", f.nomor?.value);
        safeSet("p_isi", f.isi?.value);
        safeSet("p_lokasi", f.lokasi?.value);
        safeSet("p_volume", f.volume?.value);
        safeSet("p_mulai", f.mulai?.value);
        safeSet("p_selesai", f.selesai?.value);
        safeSet("DI", f.di1?.value);
        safeSet("DII", f.di2?.value);
        safeSet("p_dikeluarkan", f.dikeluarkan?.value);
        safeSet("p_tgl_dikeluarkan", f.tgl_dikeluarkan?.value);
        safeSet("p_pemohon", f.pemohon?.value);
        safeSet("p_pejabat", f.pejabat?.value);
        safeSet("p_nip_pejabat", f.nip_pejabat?.value);

        // Update petugas
        const tbody = document.getElementById("preview_petugas");
        const selects = document.querySelectorAll('select[name="petugas_ids[]"]');
        tbody.innerHTML = "";

        let found = false;

        selects.forEach((sel, index) => {
            const selected = sel.options[sel.selectedIndex];
            if (sel.value !== "") {
                found = true;

                const nama = selected.text;
                const pangkat = selected.getAttribute("data-pangkat") || "-";
                const jabatan = selected.getAttribute("data-jabatan") || "-";

                const tr = document.createElement("tr");
                tr.innerHTML = `
            <td style="border: 1px solid #000; text-align:center; padding: 4px;">${index + 1}</td>
            <td style="border: 1px solid #000; padding: 4px;">${nama}</td>
            <td style="border: 1px solid #000; padding: 4px;">${pangkat}</td>
            <td style="border: 1px solid #000; padding: 4px;">${jabatan}</td>
        `;
                tbody.appendChild(tr);
            }
        });

        if (!found) {
            tbody.innerHTML = `
        <tr>
            <td colspan="4" style="text-align: center; padding: 4px;">Belum ada data</td>
        </tr>
    `;
        }

    }


    document.addEventListener("DOMContentLoaded", () => {
        bindLiveUpdate();
        updatePreview();
    });
</script>

<script>
    function exportSurat() {
        const form = document.getElementById("formSurat");
        const formData = new FormData(form);

        // Ambil nilai petugas dari semua select (dropdown)
        const petugas_ids = Array.from(document.querySelectorAll('select[name="petugas_ids[]"]'))
            .map(select => select.value)
            .filter(val => val !== ""); // Hanya yang dipilih

        // Konversi FormData ke objek biasa
        const formObj = {};
        formData.forEach((value, key) => {
            formObj[key] = value;
        });

        // Kirim data ke server
        fetch('simpan_surat.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    data: formObj,
                    petugas_ids: petugas_ids
                })
            })
            .then(res => res.text()) // dulu res.json()
            .then(text => {
                try {
                    const res = JSON.parse(text);
                    if (res.success) {
                        const content = document.getElementById("previewSurat").innerHTML;
                        const win = window.open('', '', 'height=800,width=800');
                        win.document.write('<html><head><title>Surat Tugas</title>');
                        win.document.write('<style>body{font-family:"Times New Roman"; color:#000;}</style>');
                        win.document.write('</head><body>');
                        win.document.write(content);
                        win.document.write('</body></html>');
                        win.document.close();
                        win.print();
                    } else {
                        alert("Gagal menyimpan surat: " + res.message);
                    }
                } catch (e) {
                    console.error("Gagal parse JSON:", e, text);
                    alert("Terjadi kesalahan saat menyimpan surat.");
                }
            })
            .catch(err => {
                console.error("Fetch error:", err);
                alert("Gagal menghubungi server.");
            });
    }
</script>



<script>
    const petugasOptions = `<?= addslashes($petugas_options) ?>`;

    function addPetugasDropdown() {
        const wrapper = document.getElementById("petugas-wrapper");
        const div = document.createElement("div");
        div.className = "row g-2 mb-2 petugas-item";
        div.innerHTML = `
        <div class="col-12">
            <select name="petugas_ids[]" class="form-select" required onchange="updatePreview()">
                <option value="">Pilih Petugas</option>
                ${petugasOptions}
            </select>
        </div>
    `;
        wrapper.appendChild(div);
        updatePreview();
    }
</script>


<script>
    // Pastikan Leaflet sudah di-include global (CSS/JS). Kalau sudah dipakai di halaman pegawai, lewati langkah include.
    // Inisialisasi Map Picker saat tombol ditekan
    (function() {
        const btnOpen = document.getElementById('btn-open-map');
        const btnUseMyLoc = document.getElementById('btn-use-my-location');
        const mapDiv = document.getElementById('mapPicker');

        if (!btnOpen || !mapDiv) return;

        let map, marker, circle;

        function getInputs() {
            const f = document.forms['formSurat'];
            return {
                latInput: f.querySelector('input[name="lokasi_lat"]'),
                lngInput: f.querySelector('input[name="lokasi_lng"]'),
                radInput: f.querySelector('input[name="radius_m"]')
            };
        }

        function ensureMap() {
            if (map) return;
            map = L.map('mapPicker');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(map);

            // Posisi awal: Indonesia
            map.setView([-2.5, 118], 5);

            map.on('click', (e) => {
                const {
                    lat,
                    lng
                } = e.latlng;
                const {
                    latInput,
                    lngInput,
                    radInput
                } = getInputs();
                const radius = parseInt(radInput.value || '150', 10);

                // Set form
                latInput.value = lat.toFixed(6);
                lngInput.value = lng.toFixed(6);

                // Tampilkan marker & radius
                if (marker) {
                    map.removeLayer(marker);
                }
                if (circle) {
                    map.removeLayer(circle);
                }
                marker = L.marker([lat, lng]).addTo(map).bindPopup('Lokasi Tugas').openPopup();
                circle = L.circle([lat, lng], {
                    radius: radius
                }).addTo(map);
            });
        }

        // Buka/Tutup map
        btnOpen.addEventListener('click', () => {
            if (mapDiv.style.display === 'none') {
                mapDiv.style.display = 'block';
                setTimeout(() => {
                    ensureMap();
                    map.invalidateSize();
                }, 50);
            } else {
                mapDiv.style.display = 'none';
            }
        });

        // Gunakan lokasi admin (untuk bantu set titik)
        if (btnUseMyLoc) {
            btnUseMyLoc.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    alert('Browser tidak mendukung geolocation.');
                    return;
                }
                btnUseMyLoc.disabled = true;
                btnUseMyLoc.innerText = 'Mengambil lokasi...';

                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const {
                            latitude: lat,
                            longitude: lng
                        } = pos.coords;
                        const {
                            latInput,
                            lngInput,
                            radInput
                        } = getInputs();
                        const radius = parseInt(radInput.value || '150', 10);

                        mapDiv.style.display = 'block';
                        ensureMap();
                        map.setView([lat, lng], 17);

                        // Set form + marker
                        latInput.value = lat.toFixed(6);
                        lngInput.value = lng.toFixed(6);
                        if (marker) map.removeLayer(marker);
                        if (circle) map.removeLayer(circle);
                        marker = L.marker([lat, lng]).addTo(map).bindPopup('Lokasi Tugas').openPopup();
                        circle = L.circle([lat, lng], {
                            radius: radius
                        }).addTo(map);

                        btnUseMyLoc.disabled = false;
                        btnUseMyLoc.innerText = 'Gunakan Lokasi Saya';
                    },
                    (err) => {
                        alert('Gagal mengambil lokasi: ' + err.message);
                        btnUseMyLoc.disabled = false;
                        btnUseMyLoc.innerText = 'Gunakan Lokasi Saya';
                    }, {
                        enableHighAccuracy: true,
                        timeout: 20000,
                        maximumAge: 0
                    }
                );
            });
        }

        // Update radius saat diubah
        document.addEventListener('input', (e) => {
            if (e.target && e.target.name === 'radius_m' && circle) {
                const r = parseInt(e.target.value || '150', 10);
                circle.setRadius(r);
            }
        });
    })();
</script>