<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>

    <link rel="icon" href="img/logo.png" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous"
    />

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 70px;
        }

        #jadwal .card {
            transition: transform .2s, box-shadow .2s;
        }
        #jadwal .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
        }

        #Profile .foto-Profile {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border: 5px solid #fff;
            transition: transform .3s;
        }
        #Profile .foto-Profile:hover {
            transform: scale(1.05);
        }
        #Profile .table td {
            padding: .3rem .25rem;
        }

        @media (max-width: 370px) {
            #Profile .table {
            font-size: .75rem;
            }
        }

    </style>
</head>
<body>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
      ></script>

      
    <!-- nav begin -->
<nav id="navbar" class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a class="nav-link" href="#jadwal">Jadwal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#Profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php" target="_blank">Login</a>
                    </li>
                </ul>

                <!-- tombol theme switcher -->
                <div class="d-flex gap-2 ms-lg-3">
                    <button id="darkBtn" class="btn btn-dark btn-sm" title="Dark">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                    <button id="lightBtn" class="btn btn-danger btn-sm" title="Light">
                        <i class="bi bi-brightness-high-fill"></i>
                    </button>
                </div>
            </div>
    </div>
</nav>

<!-- nav end -->



<!-- hero begin -->
<section id="hero" class="text-center p-5 bg-info-subtle text-sm-start tema-info" >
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
                <span id="tanggal"></span>
                <span id="jam"></span>
            </div>
        </div>
    </div>
    
</section>
<!-- hero end -->

<!-- article begin -->
<section id="article" class="text-center p-5">
    <div class="container text-center">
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
                    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
                    <div class="card-body">
                        <h5 class="card-title"><?= $row['judul']?></h5>
                        <p class="card-text">
                            <?= $row['isi']?>
                        </p>
                    </div>
                    <div class="card-footer">
                        <small class="text-body-secondary"><?= $row['tanggal']?></small>
                    </div>
                </div>
            </div>
            <!-- col end -->
             <?php
                }
            ?>
        </div>
    </div> 
</section>
<!-- article end -->


<!-- gallery begin -->
<section id="gallery" class="text-center p-5 bg-info-subtle tema-info" >
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/udinuss.jpeg" class="d-block w-100" alt="Gedung kampus Udinus">
                </div>
                <div class="carousel-item">
                    <img src="img/semarang.jpg" class="d-block w-100" alt="Tugu Muda Semarang" >
                </div>
                <div class="carousel-item">
                    <img src="img/kotalama.jpeg" class="d-block w-100" alt="Kota lama Semarang" >
                </div>
                <div class="carousel-item">
                    <img src="img/lawangsewu.jpeg" class="d-block w-100" alt="Lawang Sewu Semarang" >
                </div>
                <div class="carousel-item">
                    <img src="img/sampookong.jpeg" class="d-block w-100" alt="Kelenteng Sam poo kong" >
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>
<!-- gallery end -->

<!--jadwal--> 
<section id="jadwal" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-5 pb-3"> Jadwal Kuliah & Kegiatan Mahasiswa </h1>
       
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-start">
           
            <div class="col">
                <div class="card h-100 border-primary">
                    <div class="card-header bg-primary text-white">Senin</div>
                    <div class="card-body small">
                        <!--1-->
                        <p class="fw-bold mb-0">10.20 - 12:00</p>
                        <p class="mb-0">Basis Data</p>
                        <p>Ruang H.3.2</p>
                        <!--2-->
                        <p class="fw-bold mb-0">18:30 - 20.10</p>
                        <p class="mb-0">Pendidikan Kewarganegaraan</p>
                        <p class="mb-0">Kulino</p>
                    </div>       
                </div>
            </div>
          
            <div class="col">
                <div class="card h-100 border-success">
                    <div class="card-header bg-success text-white">Selasa</div>
                    <div class="card-body">
                        <!--1-->
                        <p class="fw-bold mb-0">08:40 - 10:20</p>
                        <p class="mb-0">Basis Data</p>
                        <p>Ruang D.2.M</p>
                        <!--2-->
                        <p class="fw-bold mb-0">12:30 - 15:00</p>
                        <p class="mb-0">Probalitas Dan Statistik</p>
                        <p class="mb-0">Ruang H.4.3</p>
                    </div>       
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-danger">
                    <div class="card-header bg-danger text-white">Rabu</div>
                    <div class="card-body">
                        <!--1-->
                        <p class="fw-bold mb-0">07:00 - 09:30</p>
                        <p class="mb-0">Rekayasa Perangkat Lunak</p>
                        <p>Ruang H.3.1</p>
                        <!--2-->
                        <p class="fw-bold mb-0">14:10 - 15:50</p>
                        <p class="mb-0">Pemrograman Berbasis WEB</p>
                        <p class="mb-0">Ruang D.2.K</p>
                    </div>       
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-info">
                    <div class="card-header bg-info text-white">Kamis</div>
                    <div class="card-body">
                        <!--1-->
                        <p class="fw-bold mb-0">12:30 - 14:10</p>
                        <p class="mb-0">Technopreneurship</p>
                        <p>Ruang H.4.10</p>
                    </div>       
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-warning">
                    <div class="card-header bg-warning text-white">Jumat</div>
                    <div class="card-body">
                        <!--1-->
                        <p class="fw-bold mb-0">09:30 - 12.00</p>
                        <p class="mb-0">Logika Informatika</p>
                        <p>Ruang H.3.11</p>
                        <!--2-->
                        <p class="fw-bold mb-0">12:30 - 15:00</p>
                        <p class="mb-0">Sistem Operasi</p>
                        <p class="mb-0">Ruang H.3.2</p>
                    </div>       
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-secondary">
                    <div class="card-header bg-secondary text-white">Sabtu</div>
                    <div class="card-body">
                        <!--1-->
                        <p class="fw-semibold mb-0">Tidak Ada Jadwal</p>
                    </div>       
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-primary-subtle">
                    <div class="card-header bg-primary-subtle text-white">Minggu</div>
                    <div class="card-body">
                        <!--1-->
                        <p class=" fw-semibold mb-0">Tidak Ada jadwal</p>
                    </div>       
                </div>
            </div>
        </div>
    </div>

</section>
<!--jadwal-->


<!--Profile-->
<section id="Profile" class="text-center py-5 px-2 px-md-5 bg-light tema-light">
    <div class="container">
        <h1 class="fw-bold display-4 pb-4">Profil Mahasiswa</h1>

        <div class="row justify-content-center align-items-center g-4">
           
            <div class="col-md-4 col-lg-3">
                <img src="img/profile.jpg" alt="Foto Profile"
                class="rounded-circle shadow foto-Profile">
            </div>
           
            <div class="col-md-8 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body py-4 px-2 px-md-4">
                        <h4 class="mb-1">Nanda Vidya</h4>
                        <p class="text-muted small mb-3">Mahasiswa Teknik Informatika</p>
                        <table id="tabelProfile" class="table table-borderless table-sm w-auto mx-auto mb-0 small">
                            <tr>
                                <td class="text-end fw-bold">NIM</td>
                                <td>:</td>
                                <td class="text-start fw-semibold">A11.2025.16518</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold">Program Studi</td>
                                <td>:</td>
                                <td class="text-start fw-semibold">Teknik Informatika</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold">Email</td>
                                <td>:</td>
                                <td class="text-start fw-semibold">111202516518@mhs.dinus.ac.id</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold">Telepon</td>
                                <td>:</td>
                                <td class="text-start fw-semibold">+62 813 9587 1324</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold">Alamat</td>
                                <td>:</td>
                                <td class="text-start fw-semibold">Jl. Surtikanti Utara No.24, Semarang</td>
                            </tr>    
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>



<!-- footer begin -->
<footer class="text-center p-5 bg-info-subtle tema-info">
    <div>
        <a href="https://www.instagram.com/nndavdy/"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
    </div>
    
    <div>
        Nanda Vidya &copy; 2026
    </div>
</footer>
<!-- footer end -->


    <script type="text/javascript">
    function tampilwaktu(){
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = ["1","2","3","4","5","6","7","8","9","10","11","12"]

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full
        document.getElementById("jam").innerHTML = jam_full
    }
    setInterval(tampilwaktu, 1000);


    document.getElementById("darkBtn").onclick = function () {

        document.body.classList.add("bg-dark", "text-white");

        const navbar = document.getElementById("navbar");
        navbar.classList.remove("bg-body-tertiary");
        navbar.classList.add("bg-dark");
        navbar.setAttribute("data-bs-theme", "dark");

        const info = document.getElementsByClassName("tema-info");
        for (let i = 0; i < info.length; i++) {
            info[i].classList.remove("bg-info-subtle");
            info[i].classList.add("bg-black");
        }

        const light = document.getElementsByClassName("tema-light");
        for (let i = 0; i < light.length; i++) {
            light[i].classList.remove("bg-light");
            light[i].classList.add("bg-black");
        }

        const card = document.getElementsByClassName("card");
        for (let i = 0; i < card.length; i++) {
            card[i].classList.add("bg-dark", "text-white");
        }

        document.getElementById("tabelProfile").classList.add("table-dark");

        const icon = document.getElementsByClassName("bi");
        for (let i = 0; i < icon.length; i++) {
            if (icon[i].classList.contains("text-dark")) {
                icon[i].classList.remove("text-dark");
                icon[i].classList.add("text-light");
            }
        }
    };

    document.getElementById("lightBtn").onclick = function () {

        document.body.classList.remove("bg-dark", "text-white");

        const navbar = document.getElementById("navbar");
        navbar.classList.remove("bg-dark");
        navbar.classList.add("bg-body-tertiary");
        navbar.setAttribute("data-bs-theme", "light");

        const info = document.getElementsByClassName("tema-info");
        for (let i = 0; i < info.length; i++) {
            info[i].classList.remove("bg-black");
            info[i].classList.add("bg-info-subtle");
        }

        const light = document.getElementsByClassName("tema-light");
        for (let i = 0; i < light.length; i++) {
            light[i].classList.remove("bg-black");
            light[i].classList.add("bg-light");
        }

        const card = document.getElementsByClassName("card");
        for (let i = 0; i < card.length; i++) {
            card[i].classList.remove("bg-dark", "text-white");
        }

        document.getElementById("tabelProfile").classList.remove("table-dark");

        const icon = document.getElementsByClassName("bi");
        for (let i = 0; i < icon.length; i++) {
            if (icon[i].classList.contains("text-light")) {
                icon[i].classList.remove("text-light");
                icon[i].classList.add("text-dark");
            }
        }
    };
    </script>
    

</body>

</html>