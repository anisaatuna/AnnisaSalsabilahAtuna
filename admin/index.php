<?php
// Mulai session
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['id'])) {
    // Jika tidak, arahkan pengguna ke halaman login
    header("Location: ./");
    exit(); // Menghentikan eksekusi skrip setelah pengalihan header
}


$user_id = $_SESSION['id'];

include 'conf/conf.php';
?>


<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <?php
    $page = isset($_GET['q']) ? $_GET['q'] : 'dashboard';

    $title = match ($page) {
        'surat_tugas' => 'Surat Tugas',
        'profile' => 'Profil Admin',
        'user_account' => 'Manajemen User',
        default => 'Dashboard'
    };
    ?>
    <title><?= $title ?> | Si-Mantap</title>


    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/fav.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/css/baru.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>

    <script src="assets/js/config.js"></script>

    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="./" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <img src="assets/logo/logodpn.png" alt="Logo Nisa" width="60" height="60" />
                        </span>
                        <span class="app-brand-text demo menu-text fw-bolder ms-2">SI-MANTAP</span>
                    </a>
                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <?php $active = $_GET['q'] ?? ''; ?>
                <?php $active = $_GET['q'] ?? ''; ?>
                <?php $role = $_SESSION['role'] ?? ''; ?>

                <ul class="menu-inner py-1 mt-2">

                    <!-- Dashboard (Untuk Semua Role) -->
                    <li class="menu-item <?= $active === '' ? 'active' : '' ?>">
                        <a href="./" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div data-i18n="Analytics">Dashboard</div>
                        </a>
                    </li>

                    <?php if ($role === 'admin'): ?>
                        <!-- Admin Only Menu -->

                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Buat Surat Tugas</span>
                        </li>
                        <li class="menu-item <?= $active === 'surat_tugas' ? 'active' : '' ?>">
                            <a href="?q=surat_tugas" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-envelope"></i>
                                <div data-i18n="Analytics">Pembuatan Surat</div>
                            </a>
                        </li>

                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Monitoring</span>
                        </li>
                        <li class="menu-item <?= $active === 'monitoring' ? 'active' : '' ?>">
                            <a href="?q=monitoring" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-edit"></i>
                                <div data-i18n="Monitoring">Daftar Surat Tugas</div>
                            </a>
                        </li>

                        <li class="menu-item <?= $active === 'kehadiran' ? 'active' : '' ?>">
                            <a href="?q=kehadiran" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-check-circle"></i>
                                <div data-i18n="Kehadiran">Kehadiran</div>
                            </a>
                        </li>

                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Data Petugas</span>
                        </li>
                        <li class="menu-item <?= $active === 'data_petugas' ? 'active' : '' ?>">
                            <a href="?q=data_petugas" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-group"></i>
                                <div data-i18n="Datapetugas">Data Petugas</div>
                            </a>
                        </li>

                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Pages</span>
                        </li>
                        <li class="menu-item <?= in_array($active, ['profile', 'user_account']) ? 'active open' : '' ?>">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                                <div data-i18n="Account Settings">Account Settings</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item <?= $active === 'profile' ? 'active' : '' ?>">
                                    <a href="?q=profile" class="menu-link">
                                        <div data-i18n="Account">Admin Account</div>
                                    </a>
                                </li>
                                <li class="menu-item <?= $active === 'user_account' ? 'active' : '' ?>">
                                    <a href="?q=user_account" class="menu-link">
                                        <div data-i18n="user_account">User Management</div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                    <?php elseif ($role === 'pegawai'): ?>
                        <!-- Pegawai Only Menu -->

                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Tugas</span>
                        </li>
                        <li class="menu-item <?= $active === 'tugas_pegawai' ? 'active' : '' ?>">
                            <a href="?q=tugas_pegawai" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-envelope"></i>
                                <div data-i18n="Tugaspegawai">Tugas Saya</div>
                            </a>
                        </li>

                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Pages</span>
                        </li>
                        <li class="menu-item <?= $active === 'profile' ? 'active' : '' ?>">
                            <a href="?q=profile" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Account">My Profile</div>
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>


            </aside>
            <!-- / Menu -->
            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Waktu -->
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <i class="bx bx-time fs-4 lh-0 me-2"></i>
                                <span id="clock" class="fw-semibold"></span>
                            </div>
                        </div>
                        <!-- /Waktu -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="<?= $_SESSION['path_photo'] ?? 'assets/img/avatars/1.png' ?>"
                                            alt="Foto Profil" class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="<?= $_SESSION['path_photo'] ?? 'assets/img/avatars/1.png' ?>"
                                                            alt="Foto Profil" class="w-px-40 h-auto rounded-circle" />
                                                    </div>
                                                </div>

                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">
                                                        <?= isset($_SESSION['name']) ? $_SESSION['name'] : 'Tamu' ?>
                                                    </span>
                                                    <small class="text-muted">
                                                        <?= isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : '-' ?>
                                                    </small>
                                                </div>

                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="?q=profile">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">My Profile</span>
                                        </a>
                                    </li>

                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="logout">
                                            <i class="bx bx-power-off me-2"></i>
                                            <span class="align-middle">Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">

                    <?php include 'link.php' ?>

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div
                            class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                ©
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                                , made with ❤️ by
                                <span class="footer-link fw-bolder"
                                    style="user-select: none; pointer-events: none;">Nisa</span>
                            </div>
                            <div>
                                <span class="footer-link me-4" style="user-select: none; pointer-events: none;">Anisa
                                    Atuna</span>
                            </div>
                        </div>
                    </footer>

                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>


    <script>
        function updateClock() {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const now = new Date();
            const day = days[now.getDay()];
            const date = now.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const time = now.toLocaleTimeString('id-ID');

            document.getElementById('clock').innerHTML = `${day}, ${date} | ${time}`;
        }

        setInterval(updateClock, 1000); // update tiap detik
        updateClock(); // jalankan sekali saat load
    </script>




</body>

</html>