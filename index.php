<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Dashboard Si-Mantap</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/fav1.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos1.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
    .header .logo img {
        max-height: 66px;
        margin-right: 8px
    }
    </style>

</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="./" class="logo d-flex align-items-center me-auto">
                <img src="assets/logodpn.png" alt="Logo BPN Tomohon" style="height: 100px;">
            </a>


            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Home<br></a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="#about">Get Started</a>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <img src="assets/img/hero-bg-abstract.jpg" alt="" data-aos="fade-in">
            <div class="container">
                <div class="row justify-content-center" data-aos="zoom-out">
                    <div class="col-xl-7 col-lg-9 text-center">
                        <h1>Kantor Pertanahan Kota Tomohon</h1>
                        <p>Melayani urusan pertanahan dan pengelolaan data tanah di wilayah Kota Tomohon</p>
                    </div>
                </div>
                <div class="text-center" data-aos="zoom-out" data-aos-delay="100">
                    <a href="#about" class="btn-get-started">Pelajari Lebih Lanjut</a>
                </div>

                <div class="row gy-4 mt-5">
                    <!-- Profil Kantor -->
                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="100">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-building"></i></div>
                            <h4 class="title"><a href="#">Profil Kantor</a></h4>
                            <p class="description">
                                Kantor Pertanahan Kota Tomohon (BPN Tomohon) merupakan instansi vertikal Kementerian
                                ATR/BPN yang bertugas menyelenggarakan pelayanan pertanahan di wilayah Kota Tomohon.
                            </p>
                        </div>
                    </div>
                    <!--End Icon Box-->
                    <!-- Box 2: Kontak & Lokasi -->
                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="200">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-telephone"></i></div>
                            <h4 class="title"><a href="#">Kontak & Lokasi</a></h4>
                            <p class="description">
                                Jl. Raya Tomohon No.123<br>
                                Senin–Jumat, 08.00–16.00 WITA<br>
                                Telp: (0431) 123456<br>
                                Email: bpn.tomohon@atrbpn.go.id
                            </p>
                        </div>
                    </div>
                    <!--End Icon Box-->

                    <!-- Box 3: Peran & Layanan -->
                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="300">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-briefcase"></i></div>
                            <h4 class="title"><a href="#">Peran & Layanan</a></h4>
                            <p class="description">
                                Mengelola data pertanahan, menerbitkan sertifikat, menyelesaikan konflik agraria, serta
                                mengembangkan layanan digital.
                            </p>
                        </div>
                    </div>
                    <!--End Icon Box-->

                    <!-- Box 4: Inovasi Digital -->
                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="400">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-cpu"></i></div>
                            <h4 class="title"><a href="#">Inovasi Digital</a></h4>
                            <p class="description">
                                Adopsi layanan elektronik seperti PTSL Online, aplikasi Sentuh Tanahku, dan sistem
                                informasi berbasis web.
                            </p>
                        </div>
                    </div>
                    <!--End Icon Box-->

                </div>
            </div>
        </section>
        <!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">
            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Visi & Misi</h2>
                <p>Kantor Pertanahan Kota Tomohon berkomitmen memberikan pelayanan pertanahan yang berkualitas,
                    transparan, dan adil bagi masyarakat.</p>
            </div>
            <!-- End Section Title -->
            <div class="container">
                <div class="row gy-4">

                    <!-- Visi -->
                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
                        <h5><strong>Visi</strong></h5>
                        <p>
                            Mewujudkan kepastian hukum dan keadilan dalam penyelenggaraan pertanahan di wilayah Kota
                            Tomohon.
                        </p>

                        <h5 class="mt-4"><strong>Misi</strong></h5>
                        <ul>
                            <li><i class="bi bi-check2-circle"></i> <span>Menyelenggarakan pelayanan pertanahan yang
                                    cepat, tepat, dan transparan.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Mendorong digitalisasi dan inovasi layanan
                                    berbasis teknologi informasi.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Menjamin hak atas tanah masyarakat melalui
                                    penerbitan sertifikat yang akuntabel.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Menjaga integritas dan profesionalisme dalam
                                    penyelesaian masalah pertanahan.</span></li>
                        </ul>
                    </div>

                    <!-- Penjelasan Tambahan -->
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <p>
                            Melalui visi dan misi tersebut, BPN Tomohon berupaya membangun sistem pelayanan publik yang
                            ramah masyarakat,
                            bebas dari pungutan liar, dan berbasis keadilan. Seluruh kegiatan dilaksanakan sejalan
                            dengan prinsip good governance
                            dan peraturan yang berlaku, demi tercapainya tata kelola pertanahan yang lebih baik dan
                            berkelanjutan.
                        </p>
                        <a href="#" class="read-more"><span>Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
                    </div>

                </div>
            </div>
        </section>
        <!-- /About Section -->


        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Kontak Kami</h2>
                <p>Hubungi Kantor Pertanahan Kota Tomohon untuk informasi layanan, pengaduan, atau konsultasi
                    pertanahan.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
                    <iframe style="border:0; width: 100%; height: 500px;"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3985.4071614776385!2d124.8173791!3d1.3122167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32876b7fdf2e4947%3A0x94b4052f2a4cf7c1!2sKantor%20Pertanahan%20Kota%20Tomohon!5e0!3m2!1sid!2sid!4v1718532622123!5m2!1sid!2sid"
                        frameborder="0" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div><!-- End Google Maps -->


            </div>

        </section><!-- /Contact Section -->


    </main>

    <footer id="footer" class="footer light-background">

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">SI-Mantap</strong> <span>All Rights
                    Reserved</span>
            </p>
            <div class="credits">
                Designed by <a href="#">ANNISA SALSABILA ATUNA</a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main1.js"></script>

</body>

</html>