<?php
$role = $_SESSION['role'] ?? '';

if ($role === 'admin') {
    // Query total surat
    $resultSurat = mysqli_query($conn, "SELECT COUNT(*) AS total_surat FROM surat_tugas");
    $dataSurat = mysqli_fetch_assoc($resultSurat);
    $totalSurat = $dataSurat['total_surat'] ?? 0;

    // Query total pegawai
    $resultPegawai = mysqli_query($conn, "SELECT COUNT(*) AS total_pegawai FROM users WHERE role = 'pegawai'");
    $dataPegawai = mysqli_fetch_assoc($resultPegawai);
    $totalPegawai = $dataPegawai['total_pegawai'] ?? 0;
}
?>

<?php if ($role === 'admin'): ?>
    <!-- TAMPILAN ADMIN -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-8 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Welcome, Admin 🎉</h5>
                                <p class="mb-4">Pantau dan kelola data surat tugas, petugas, dan kehadiran.</p>
                                <a href="?q=monitoring" class="btn btn-sm btn-outline-primary">Lihat Monitoring</a>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="assets/img/illustrations/man-with-laptop-light.png" height="140"
                                    alt="Admin Dashboard" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                    data-app-light-img="illustrations/man-with-laptop-light.png" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="assets/img/icons/unicons/chart-success.png" alt="chart success"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Total Surat</span>
                                <h3 class="card-title mb-2"><?= $totalSurat ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="assets/img/icons/unicons/wallet-info.png" alt="wallet" class="rounded" />
                                    </div>
                                </div>
                                <span>Petugas Terdaftar</span>
                                <h3 class="card-title text-nowrap mb-1"><?= $totalPegawai ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <div class="row">
            <!-- Card 1: Profil -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-primary">
                    <div class="card-body">
                        <h6 class="card-title text-primary">Profil Kantor</h6>
                        <p class="card-text small">
                            Kantor Pertanahan Kota Tomohon (BPN Tomohon) adalah instansi vertikal dari Kementerian ATR/BPN
                            yang melayani urusan pertanahan di wilayah Kota Tomohon.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Kontak -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-success">
                    <div class="card-body">
                        <h6 class="card-title text-success">Kontak & Lokasi</h6>
                        <ul class="list-unstyled small">
                            <li><strong>Alamat:</strong> Jl. Raya Tomohon No.123</li>
                            <li><strong>Jam:</strong> Senin - Jumat, 08.00 - 16.00 WITA</li>
                            <li><strong>Telepon:</strong> (0431) 123456</li>
                            <li><strong>Email:</strong> bpn.tomohon@atrbpn.go.id</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Card 3: Peran & Layanan -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-info">
                    <div class="card-body">
                        <h6 class="card-title text-info">Peran & Layanan</h6>
                        <p class="card-text small">
                            Mengelola data pertanahan, menerbitkan sertifikat, menangani konflik agraria, serta mendorong
                            digitalisasi layanan berbasis sistem informasi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 4: Inovasi Digital -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-warning">
                    <div class="card-body">
                        <h6 class="card-title text-warning">Inovasi Digital</h6>
                        <p class="card-text small">
                            BPN Tomohon mengadopsi layanan elektronik seperti PTSL Online, Sentuh Tanahku, dan sistem
                            informasi pertanahan berbasis web untuk memudahkan masyarakat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 5: Pelayanan Prioritas -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-danger">
                    <div class="card-body">
                        <h6 class="card-title text-danger">Pelayanan Prioritas</h6>
                        <ul class="list-unstyled small">
                            <li>✔ Sertifikasi Hak Milik</li>
                            <li>✔ Pemecahan & Penggabungan Sertifikat</li>
                            <li>✔ Roya & Balik Nama</li>
                            <li>✔ Informasi Zona Nilai Tanah</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Card 6: Visi & Misi -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-dark">
                    <div class="card-body">
                        <h6 class="card-title text-dark">Visi & Misi</h6>
                        <p class="card-text small">
                            <strong>Visi:</strong> Terwujudnya kepastian hukum dan keadilan dalam bidang pertanahan.<br>
                            <strong>Misi:</strong> Memberikan pelayanan prima, transparan, dan bebas pungli bagi seluruh
                            masyarakat.
                        </p>
                    </div>
                </div>
            </div>

        </div>


    </div>

<?php elseif ($role === 'pegawai'): ?>
    <!-- TAMPILAN PEGAWAI -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="alert alert-info" role="alert">
            👋 Halo, <strong><?= $_SESSION['name'] ?></strong>! Silakan cek tugas Anda di halaman <a
                href="?q=tugas_pegawai">"Tugas Saya"</a> dan konfirmasi kehadiran di lokasi yang ditentukan.
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Status Tugas Terbaru</h5>
                <p class="card-text">Belum ada tugas yang harus dikonfirmasi.</p>
            </div>
        </div>
    </div>
<?php endif; ?>