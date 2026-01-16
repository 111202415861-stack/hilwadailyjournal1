<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> My Daily Journal Cywa</title>
    <link rel="icon" href="img/logo2.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .accordion-button:not(.collapsed) {
            color: white;
            background-color: #dc3545;
            box-shadow: inset 0 -1px 0 rgba(0, 0, 0, .125);
        }

        .accordion-button:not(.collapsed)::after {
            background-image: var(--bs-accordion-btn-icon-active);
            filter: brightness(0) invert(1);
        }


        .dark-theme {
            background-color: #1a1a1a;
            color: #f8f8f8;
        }

        .dark-theme .navbar {
            background-color: #212529 !important;
            color: white !important;
        }

        .dark-theme .navbar-brand,
        .dark-theme .nav-link {
            color: #f8f8f8 !important;
        }

        .dark-theme .card {
            background-color: #2c2c2c;
            color: #f8f8f8;
            border: 1px solid #444;
        }

        .dark-theme .text-muted {
            color: #bbb !important;
        }

        .dark-theme .bg-danger-subtle {
            background-color: #3b1f1f !important;
        }

        .dark-theme .bg-light {
            background-color: #2c2c2c !important;
        }

        .dark-theme #currentDateTime {
            color: #ccc !important;
        }


        .theme-icon-btn {
            background: none;
            border: 1px solid black;
            border-radius: 5px;
            padding: 0.2rem 0.6rem;
            margin: 0 0.2rem;
            font-size: 1.2rem;
            cursor: pointer;
            color: black;
            opacity: 0.8;
            transition: color 0.3s, border-color 0.3s;
        }


        .dark-theme .theme-icon-btn {
            color: white;
            border-color: white;
        }


        .dark-theme #darkThemeBtn {
            border-color: #dc3545;
            color: #dc3545;
        }


        #scrollToTopBtn {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 30px;
            z-index: 1000;
            border: none;
            outline: none;
            background-color: #dc3545;
            color: white;
            cursor: pointer;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 1.5em;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: opacity 0.3s;
        }

        #scrollToTopBtn:hover {
            opacity: 0.8;
        }


        .dark-theme #scrollToTopBtn {
            background-color: #8c0000;
        }
    </style>
</head>

<body id="themeToggle">
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#aboutme">About Me</a>
                    </li>
                    <li class="nav-item">
  <a class="nav-link" href="login.php" target="_blank">Login</a>
</li>
                </ul>
                <div class="ms-3 d-flex align-items-center">
                    <button class="theme-icon-btn" id="darkThemeBtn" aria-label="Toggle Dark Theme">
                        <i class="bi bi-moon-fill"></i>
                    </button>
                    <button class="theme-icon-btn" id="lightThemeBtn" aria-label="Toggle Light Theme">
                        <i class="bi bi-sun-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                <img src="img/banner.jpg" class="img-fluid" width="300">
                <div>
                    <h1 class="fw-bold display-4">
                        Create Memories, Save Memories, Everyday
                    </h1>
                    <h4 class="lead display-6">
                        Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
                    </h4>
                    <p class="mt-3 fs-5" id="currentDateTime"></p>
                </div>
            </div>
        </div>
    </section>
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){
 
        ?>
                <!-- col begin -->
                <div class="col">
                    <div class="card h-100">
                        <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..."/>
                        <div class="card-body">
                            <h5 class="card-title"><?= $row["judul"]?></h5>
                            <p class="card-text">
                            <?= $row["isi"]?>
                            </p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">
                            <?= $row["tanggal"]?>
                </small>
                </div>
                </div>
                </div>
                    <!-- col end -->
            <?php
            }   
            ?>
                </div>
    </section>
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">gallery</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/foto1.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto2.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto3.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto4.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto5.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto6.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto7.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                    <div class="carousel-item">
                        <img src="img/foto8.jpeg.jpg" class="d-block w-100" alt="deskripsi.jpeg">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
</section>
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Schedule</h1>
            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100">
                        <div class="text-center">
                            <i class="bi bi-book h1 text-danger"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Membaca</h5>
                            <p class="card-text"><small class="text-muted">Menambah wawasan setiap pagi sebelum
                                    beraktivitas.</small></p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="text-center">
                            <i class="bi bi-journal-text h1 text-danger"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Menulis</h5>
                            <p class="card-text"><small class="text-muted">Mencatat setiap pengalaman harian di jurnal
                                    pribadi.</small></p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="text-center">
                            <i class="bi bi-chat-dots h1 text-danger"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Diskusi</h5>
                            <p class="card-text"><small class="text-muted">Bertukar ide dengan teman dalam kelompok
                                    belajar.</small></p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="text-center">
                            <i class="bi bi-lungs h1 text-danger"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Olahraga</h5>
                            <p class="card-text"><small class="text-muted">Menjaga kesehatan dengan melakukan
                                    olahraga.</small></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100">
                        <div class="text-center">
                            <i class="bi bi-film h1 text-danger"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Movie</h5>
                            <p class="card-text"><small class="text-muted">Menonton film di bioskop.</small></p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="text-center">
                            <i class="bi bi-bag h1 text-danger"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Belanja</h5>
                            <p class="card-text"><small class="text-muted">Membeli kebutuhan bulanan di
                                    supermarket/online shoop.</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <section id="aboutme" class="text-center p-5 bg-light">
        <div class="container">
            <h2 class="fw-bold display-4 pb-3">About Me</h2>

            <div class="accordion" id="aboutMeAccordion">

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseBiodata" aria-expanded="true" aria-controls="collapseBiodata">
                            Universitas Dian Nuswantoro Semarang (2024-Now)
                        </button>
                    </h2>
                    <div id="collapseBiodata" class="accordion-collapse collapse show"
                        data-bs-parent="#aboutMeAccordion">
                        <div class="accordion-body text-start">
                            My Name Is Hilwa Amalia Rizqillah <br>
                            Semarang, 25-Desember-2005 <br>
                            19th
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSekolah" aria-expanded="false" aria-controls="collapseSekolah">
                            Riwayat Sekolah
                        </button>
                    </h2>
                    <div id="collapseSekolah" class="accordion-collapse collapse" data-bs-parent="#aboutMeAccordion">
                        <div class="accordion-body text-start">
                            SDN 3 Ngraho(2012-2018) <br>
                            SMP Negeri 1 Kedungtuban (2018-2021) <br>
                            SMA Negeri 2 Cepu (2021-2024)
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseMotivasi" aria-expanded="false" aria-controls="collapseMotivasi">
                            Kampus dan Motivasi
                        </button>
                    </h2>
                    <div id="collapseMotivasi" class="accordion-collapse collapse" data-bs-parent="#aboutMeAccordion">
                        <div class="accordion-body text-start">
                            Kehidupan kampus memberi saya banyak pengalaman baru yang membentuk pola pikir dan karakter.
                            Setiap hari saya berusaha menjadikan hidup sebagai ruang pembelajaran. Saya percaya bahwa
                            ilmu bisa datang dari mana saja.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <button onclick="scrollToTopFunction()" id="scrollToTopBtn" title="Go to top">
        <i class="bi bi-arrow-up-circle-fill"></i>
    </button>

    <footer class="text-center p-5">
        <div>
            <a href="https://www.instagram.com/hiilwaaaa_?igsh=OGlkMTJsbWdtYmRn"><i
                    class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://www.tiktok.com/@adaajaa__?_t=ZS-90ruMWgNYo9&_r=1"><i
                    class="bi bi-tiktok h2 p-2 text-dark"></i></a>
            <a href="https://wa.me/+6288229889766"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
        </div>
        <div>
            Hilwa Amalia Rizqillah &copy;2024
        </div>
    </footer>

    <script>

        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            const formattedDate = now.toLocaleString('id-ID', options);
            document.getElementById('currentDateTime').innerHTML = formattedDate;
        }
        function scrollToTopFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }


        window.onscroll = function () {
            scrollFunction();
        };

        function scrollFunction() {
            const btn = document.getElementById('scrollToTopBtn');
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                btn.style.display = 'block';
            } else {
                btn.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {

            updateDateTime();
            setInterval(updateDateTime, 1000);


            const body = document.getElementById('themeToggle');
            const darkBtn = document.getElementById('darkThemeBtn');
            const lightBtn = document.getElementById('lightThemeBtn');

            const setAndSaveTheme = (theme) => {
                if (theme === 'dark') {
                    body.classList.add('dark-theme');
                    localStorage.setItem('theme', 'dark');
                } else {
                    body.classList.remove('dark-theme');
                    localStorage.setItem('theme', 'light');
                }
            };

            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                body.classList.add('dark-theme');
            }

            if (darkBtn) {
                darkBtn.addEventListener('click', () => {
                    setAndSaveTheme('dark');
                });
            }

            if (lightBtn) {
                lightBtn.addEventListener('click', () => {
                    setAndSaveTheme('light');
                });
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>